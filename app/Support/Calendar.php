<?php

namespace App\Support;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Sabre\VObject\Component\VCalendar;
use Sabre\VObject\Reader;
use Throwable;

/** Agenda CalDAV de la boite mail (cPanel). Le site y ecrit ses rendez-vous et lit les autres. */
class Calendar
{
    public function enabled(): bool
    {
        return filled(config('services.caldav.url')) && filled(config('services.caldav.password'));
    }

    public function sync(Appointment $appointment): void
    {
        if (! $this->enabled() || ! ($appointment = $appointment->fresh(['client', 'user']))) {
            return;
        }
        try {
            $appointment->status === AppointmentStatus::Cancelled ? $this->delete($appointment->uid) : $this->put($appointment);
            $state = ['synced_at' => now(), 'sync_error' => null];
        } catch (Throwable $e) {
            report($e);
            $state = ['synced_at' => null, 'sync_error' => mb_substr($e->getMessage(), 0, 300)];
        }
        $appointment->forceFill($state)->saveQuietly();
    }

    public function delete(string $uid): void
    {
        if ($this->enabled()) {
            $response = $this->http()->delete($this->url($uid));
            $response->status() === 404 || $this->check($response->status());
        }
    }

    private function put(Appointment $a): void
    {
        $calendar = new VCalendar(['PRODID' => '-//Last Touch//Planning//EN']);
        $event = $calendar->add('VEVENT', [
            'UID' => $a->uid,
            'SUMMARY' => $a->title.($a->client ? ' - '.$a->client->name : ''),
            'DTSTART' => $a->starts_at->toImmutable()->utc(),
            'DTEND' => $a->ends_at->toImmutable()->utc(),
            'DESCRIPTION' => implode("\n", array_filter([$a->type->getLabel(), $a->user?->name, $a->client?->phone, $a->note])),
        ]);
        if ($a->address) {
            $event->add('LOCATION', $a->address);
        }
        if ($a->status === AppointmentStatus::Planned) {
            $event->add('VALARM', ['ACTION' => 'DISPLAY', 'DESCRIPTION' => $a->title, 'TRIGGER' => '-PT1H']);
        }
        $this->check($this->http()->withBody($calendar->serialize(), 'text/calendar; charset=utf-8')->put($this->url($a->uid))->status());
    }

    /**
     * Rendez-vous notes directement dans l'agenda (telephone, Outlook...), hors ceux du site.
     *
     * @return list<array{title: string, starts_at: CarbonImmutable, ends_at: CarbonImmutable, all_day: bool, address: ?string}>
     */
    public function external(CarbonInterface $from, CarbonInterface $to): array
    {
        if (! $this->enabled()) {
            return [];
        }
        [$start, $end] = [$from->copy()->utc()->format('Ymd\THis\Z'), $to->copy()->utc()->format('Ymd\THis\Z')];
        $response = $this->http()->withHeaders(['Depth' => '1'])->withBody(<<<XML
            <?xml version="1.0" encoding="utf-8"?>
            <c:calendar-query xmlns:d="DAV:" xmlns:c="urn:ietf:params:xml:ns:caldav">
              <d:prop><c:calendar-data><c:expand start="$start" end="$end"/></c:calendar-data></d:prop>
              <c:filter><c:comp-filter name="VCALENDAR"><c:comp-filter name="VEVENT"><c:time-range start="$start" end="$end"/></c:comp-filter></c:comp-filter></c:filter>
            </c:calendar-query>
            XML, 'application/xml; charset=utf-8')->send('REPORT', $this->url());
        $this->check($response->status());

        $xml = simplexml_load_string($response->body(), options: LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        if ($xml === false) {
            throw new RuntimeException('CalDAV: unreadable answer');
        }
        $xml->registerXPathNamespace('c', 'urn:ietf:params:xml:ns:caldav');
        $events = [];
        foreach ($xml->xpath('//c:calendar-data') ?: [] as $data) {
            foreach (Reader::read((string) $data, Reader::OPTION_FORGIVING)->select('VEVENT') as $event) {
                if (! isset($event->DTSTART) || (string) $event->STATUS === 'CANCELLED') {
                    continue;
                }
                $zone = new \DateTimeZone(config('app.timezone'));
                $begin = CarbonImmutable::instance($event->DTSTART->getDateTime($zone))->setTimezone($zone);
                $allDay = ! $event->DTSTART->hasTime();
                $finish = match (true) {
                    isset($event->DTEND) => CarbonImmutable::instance($event->DTEND->getDateTime($zone))->setTimezone($zone),
                    isset($event->DURATION) => $begin->add($event->DURATION->getDateInterval()),
                    default => $allDay ? $begin->addDay() : $begin,
                };
                $events[] = ['uid' => (string) $event->UID, 'title' => (string) $event->SUMMARY, 'starts_at' => $begin,
                    'ends_at' => $finish, 'all_day' => $allDay, 'address' => ((string) $event->LOCATION) ?: null];
            }
        }
        $ours = Appointment::whereIn('uid', array_column($events, 'uid'))->pluck('uid')->all();

        return array_values(array_filter($events, fn (array $event) => ! in_array($event['uid'], $ours, true)));
    }

    private function http(): PendingRequest
    {
        return Http::withBasicAuth(config('services.caldav.username'), config('services.caldav.password'))->connectTimeout(5)->timeout(10);
    }

    private function url(?string $uid = null): string
    {
        return rtrim(config('services.caldav.url'), '/').'/'.($uid ? "$uid.ics" : '');
    }

    private function check(int $status): void
    {
        if ($status < 200 || $status >= 300) {
            throw new RuntimeException("CalDAV: HTTP $status");
        }
    }
}
