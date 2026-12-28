<?php

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Enums\InvoiceStatus;
use App\Enums\LeadStatus;
use App\Enums\QuoteStatus;
use App\Enums\UserRole;
use App\Filament\Pages\Planning;
use App\Filament\Resources\Clients\Pages\EditClient;
use App\Filament\Resources\Clients\Pages\ListClients;
use App\Filament\Resources\Clients\RelationManagers\QuotesRelationManager;
use App\Filament\Resources\Invoices\Pages\ManageInvoices;
use App\Filament\Resources\Leads\Pages\ManageLeads;
use App\Filament\Resources\Payments\Pages\ManagePayments;
use App\Filament\Resources\Quotes\Pages\ManageQuotes;
use App\Mail\DocumentMail;
use App\Mail\NewLead;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\Quote;
use App\Models\Setting;
use App\Models\User;
use App\Support\Calendar;
use Filament\Actions\Testing\TestAction;
use Filament\Auth\Notifications\ResetPassword;
use Filament\Auth\Pages\PasswordReset\RequestPasswordReset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CrmTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->withoutDefer();
        Http::preventStrayRequests();
        config(['services.caldav.url' => null]);
    }

    private function login(UserRole $role = UserRole::Admin, string $locale = 'en'): User
    {
        $this->actingAs($user = User::factory()->create(['role' => $role, 'locale' => $locale]));

        return $user;
    }

    private function client(array $data = []): Client
    {
        return Client::create(['name' => 'Villa Owner', 'phone' => '0501234567', 'email' => 'client@example.com', ...$data]);
    }

    private function quote(array $data = []): Quote
    {
        return Quote::create(['client_id' => ($data['client_id'] ?? $this->client()->id), 'title' => 'Bathroom', 'items' => [
            ['description' => 'Tiles', 'quantity' => 3, 'price' => 33.35], ['description' => 'Work', 'quantity' => 1.5, 'price' => 600],
        ], 'discount' => 0.05, ...$data])->refresh();
    }

    public static function locales(): array
    {
        return [['en'], ['ar'], ['fr'], ['de']];
    }

    #[DataProvider('locales')]
    public function test_every_screen_and_pdf_opens_in_each_language(string $locale): void
    {
        $this->login(locale: $locale);
        $quote = $this->quote(['client_id' => $this->client(['locale' => $locale])->id]);
        $quote->accept();
        $invoice = $quote->makeInvoice(40);
        $invoice->issue();
        $invoice->addPayment(['amount' => 10, 'paid_on' => today(), 'method' => 'cash']);
        Appointment::create(['title' => 'Visit', 'client_id' => $quote->client_id, 'starts_at' => now(), 'ends_at' => now()->addHour()]);

        foreach (['', '/clients', "/clients/$quote->client_id", '/quotes', '/invoices', '/payments', '/planning', '/appointments', '/leads'] as $url) {
            $html = $this->get("/admin$url")->assertOk()->getContent();
            $this->assertDoesNotMatchRegularExpression('/\b(crm|document|admin)\.[a-z_]+/', strip_tags(preg_replace('~<(script|style).*?</\1>~s', '', $html)), $url);
        }
        foreach ([$quote, $invoice] as $document) {
            $this->get($document->pdfUrl())->assertOk()->assertHeader('Content-Type', 'application/pdf');
        }
    }

    public function test_totals_are_exact_and_vat_needs_a_tax_number(): void
    {
        $quote = $this->quote();
        $this->assertSame(['1000.05', '0.05', '0.00', '1000.00'], [$quote->subtotal, $quote->discount, $quote->vat, $quote->total]);

        Setting::put(['trn' => '100000000000003']);
        $quote->update(['title' => 'Bathroom 2']);
        $this->assertSame(['50.00', '1050.00'], [$quote->refresh()->vat, $quote->total]);
        $this->assertEquals([100, 0], [Quote::totals([['quantity' => 1, 'price' => 100]], 500, 5)['discount'], Quote::totals([['quantity' => 1, 'price' => 100]], 500, 5)['total']]);
    }

    public function test_numbers_follow_each_other_and_drafts_have_none(): void
    {
        $year = now()->year;
        $this->assertSame("QUO-$year-0001", $this->quote()->number);
        $this->assertSame("QUO-$year-0002", $this->quote()->number);

        $quote = $this->quote();
        [$a, $b] = [$quote->makeInvoice(50), $quote->makeInvoice(50)];
        $this->assertNull($a->number);
        $b->issue();
        $a->delete();
        $quote->makeInvoice()->issue();
        $b->issue();
        $this->assertSame(["INV-$year-0001", "INV-$year-0002"], Invoice::orderBy('number')->pluck('number')->all());
    }

    public function test_issued_invoice_is_frozen(): void
    {
        Setting::put(['trn' => '100000000000003', 'bank' => 'Bank A']);
        $invoice = $this->quote()->makeInvoice();
        $invoice->issue();
        Setting::put(['trn' => null, 'bank' => 'Bank B']);
        $invoice->client->update(['name' => 'Other']);

        $invoice = $invoice->fresh();
        $this->assertSame(['1050.00', 'Bank A', 'Villa Owner'], [$invoice->total, $invoice->snapshot['bank'], $invoice->snapshot['client']['name']]);
        $this->assertTrue($invoice->due_on->isSameDay(today()->addDays(14)));
        foreach ([fn () => $invoice->update(['title' => 'x']), fn () => $invoice->fresh()->delete()] as $forbidden) {
            try {
                $forbidden();
                $this->fail('An issued invoice was changed.');
            } catch (LogicException) {
                $this->assertSame('Bathroom', $invoice->fresh()->title);
            }
        }
    }

    public function test_deposit_then_balance_never_exceed_the_quote(): void
    {
        $quote = $this->quote();
        $deposit = $quote->makeInvoice(30);
        $this->assertSame('300.00', $deposit->refresh()->total);
        $this->assertSame('700.00', $quote->makeInvoice()->refresh()->total);
        $this->assertSame(0, $quote->leftToInvoice());

        $this->expectException(ValidationException::class);
        $quote->makeInvoice(1);
    }

    public function test_payments_update_the_invoice(): void
    {
        $this->login();
        $invoice = $this->quote()->makeInvoice();
        $invoice->issue();

        Livewire::test(ManageInvoices::class)
            ->callAction(TestAction::make('pay')->table($invoice), ['amount' => 1500, 'paid_on' => today(), 'method' => 'cash'])->assertHasFormErrors(['amount'])
            ->unmountAction()
            ->callAction(TestAction::make('pay')->table($invoice), ['amount' => 400, 'paid_on' => today(), 'method' => 'cash'])->assertHasNoFormErrors();
        $this->assertSame([InvoiceStatus::Partial, 600.0], [$invoice->refresh()->status, $invoice->balance()]);

        $invoice->addPayment(['amount' => 600, 'paid_on' => today(), 'method' => 'transfer']);
        $this->assertSame(InvoiceStatus::Paid, $invoice->refresh()->status);

        Livewire::test(ManagePayments::class)->callAction(TestAction::make('delete')->table(Payment::first()));
        $this->assertSame(InvoiceStatus::Partial, $invoice->refresh()->status);
        $this->assertFalse($invoice->isOverdue());
        $this->travel(20)->days();
        $this->assertTrue($invoice->isOverdue());
        $this->assertSame(1, Invoice::overdue()->count());
    }

    public function test_from_request_to_invoice_in_the_admin(): void
    {
        $this->login(UserRole::Office);
        $lead = Lead::create(['name' => 'Sara', 'phone' => '+971 50 123 4567', 'locale' => 'ar']);
        $known = $this->client();

        Livewire::test(ManageLeads::class)->callAction(TestAction::make('client')->table($lead))->assertRedirect();
        $this->assertSame([$known->id, LeadStatus::Contacted], [$lead->refresh()->client_id, $lead->status]);

        Livewire::withQueryParams(['action' => 'create', 'actionArguments' => ['client' => $known->id, 'lead' => $lead->id]])
            ->test(ManageQuotes::class)
            ->mountAction('create', ['client' => $known->id, 'lead' => $lead->id])
            ->assertSchemaStateSet(['client_id' => $known->id, 'lead_id' => $lead->id])
            ->fillForm(['title' => 'AC service', 'items' => [['description' => 'Service', 'quantity' => 2, 'price' => 150]]])
            ->callMountedAction()->assertHasNoFormErrors();
        $quote = Quote::sole();
        $this->assertSame(['300.00', $lead->id], [$quote->total, $quote->lead_id]);

        Livewire::test(ManageQuotes::class)
            ->callAction(TestAction::make('accept')->table($quote))
            ->assertActionHidden(TestAction::make('edit')->table($quote))
            ->assertActionHidden(TestAction::make('delete')->table($quote))
            ->callAction(TestAction::make('invoice')->table($quote), ['kind' => 'percent', 'percent' => 50])->assertHasNoFormErrors();
        $this->assertSame([QuoteStatus::Accepted, LeadStatus::Won], [$quote->refresh()->status, $lead->refresh()->status]);

        Livewire::test(ManageInvoices::class)->assertActionHidden('settings')->callAction(TestAction::make('issue')->table(Invoice::sole()));
        $this->assertSame('150.00', Invoice::sole()->total);
        $this->assertNotNull(Invoice::sole()->number);

        Livewire::test(QuotesRelationManager::class, ['ownerRecord' => $known, 'pageClass' => EditClient::class])->assertCanSeeTableRecords([$quote]);
        Livewire::test(ListClients::class)->assertActionHidden(TestAction::make('delete')->table($known));
    }

    public function test_arabic_item_is_not_cut_inside_a_letter(): void
    {
        // La lettre meem contient l'octet 0x85, pris pour un retour a la ligne sans le mode unicode.
        $client = Client::create(['name' => 'Villa', 'phone' => '0500000001', 'locale' => 'ar']);
        $quote = Quote::create(['client_id' => $client->id, 'title' => 'Majlis', 'items' => [['description' => "سقف معلق\nمع إضاءة", 'quantity' => 1, 'price' => 10]]])->fresh();
        $this->view('documents.pdf', ['document' => $quote, 'invoice' => false])->assertSee('سقف معلق</span><br>مع إضاءة', false);
    }

    public function test_quote_is_sent_by_email_with_its_pdf_in_the_client_language(): void
    {
        $this->login();
        $quote = $this->quote(['client_id' => $this->client(['locale' => 'fr'])->id]);
        $mail = new DocumentMail($quote);
        $this->assertStringContainsString('voici votre devis '.$quote->number, $mail->render());
        $this->assertStringStartsWith('%PDF', $mail->attachments()[0]->attachWith(fn () => null, fn ($data) => $data()));

        Mail::fake();
        Livewire::test(ManageQuotes::class)->callAction(TestAction::make('email')->table($quote), ['email' => 'client@example.com']);
        Mail::assertSent(DocumentMail::class, fn ($mail) => $mail->hasTo('client@example.com') && $mail->locale === 'fr');
        $this->assertSame(QuoteStatus::Sent, $quote->refresh()->status);

        config(['mail.default' => 'log']);
        Livewire::test(ManageQuotes::class)->callAction(TestAction::make('email')->table($quote), ['email' => 'b@example.com'])->assertNotified(__('crm.mail_off'));
        Mail::assertSentCount(1);
    }

    public function test_documents_need_a_signed_link(): void
    {
        $quote = $this->quote();
        $this->get("/documents/quote/$quote->id")->assertForbidden();
        $url = $quote->pdfUrl(60);
        $this->get(str_replace("/$quote->id?", '/99?', $url))->assertForbidden();
        $this->travel(61)->days();
        $this->get($url)->assertForbidden();
    }

    public function test_website_request_alerts_the_company_even_if_mail_fails(): void
    {
        $this->login(locale: 'fr');
        Mail::fake();
        $data = ['name' => 'Sara', 'phone' => '0501234567', 'message' => 'Leak', 'service' => 'plumbing'];
        $this->post('/ar/contact', $data)->assertSessionHas('sent');
        Mail::assertSent(NewLead::class, fn ($mail) => $mail->hasTo(config('company.email')) && $mail->locale === 'fr');
        $this->assertStringContainsString('Leak', (new NewLead(Lead::first()))->render());

        Mail::swap(\Mockery::mock(['to' => null])->shouldReceive('to')->andThrow(new \RuntimeException('down'))->getMock());
        $this->post('/ar/contact', $data)->assertSessionHas('sent');
        $this->assertSame(2, Lead::count());
    }

    public function test_forgotten_password_sends_a_link(): void
    {
        Notification::fake();
        $user = User::factory()->create(['locale' => 'fr']);
        $this->get('/admin/password-reset/request')->assertOk();
        Livewire::test(RequestPasswordReset::class)->fillForm(['email' => $user->email])->call('request');
        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_appointments_are_written_to_the_calendar(): void
    {
        config(['services.caldav' => ['url' => 'https://cal.test/me/calendar', 'username' => 'me', 'password' => 'secret']]);
        Http::fake(['cal.test/*' => Http::sequence()->push('', 201)->push('', 500)->push('', 204)->push('', 404)]);
        $start = now()->setTime(10, 0);
        $a = Appointment::create(['title' => 'Visit', 'client_id' => $this->client()->id, 'address' => 'Marina, Dubai', 'starts_at' => $start, 'ends_at' => $start->copy()->addHour()]);

        Http::assertSent(fn ($r) => $r->method() === 'PUT' && $r->url() === "https://cal.test/me/calendar/$a->uid.ics"
            && $r->hasHeader('Authorization', 'Basic '.base64_encode('me:secret'))
            && str_contains($r->body(), 'DTSTART:'.$start->copy()->utc()->format('Ymd\THis\Z')) && str_contains($r->body(), 'SUMMARY:Visit - Villa Owner'));
        $this->assertNotNull($a->refresh()->synced_at);

        $a->update(['title' => 'Visit 2']);
        $this->assertSame([null, 'CalDAV: HTTP 500'], [$a->refresh()->synced_at, $a->sync_error]);
        $a->update(['status' => AppointmentStatus::Cancelled]);
        Http::assertSent(fn ($r) => $r->method() === 'DELETE');
        $a->delete();
        $this->assertSame(0, Appointment::count());
    }

    public function test_planning_shows_outside_events_and_survives_a_calendar_failure(): void
    {
        config(['services.caldav' => ['url' => 'https://cal.test/me/calendar', 'username' => 'me', 'password' => 'secret']]);
        $day = now()->startOfWeek()->addDay();
        $event = fn ($uid, $title, $lines) => "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nBEGIN:VEVENT\r\nUID:$uid\r\nSUMMARY:$title\r\n$lines\r\nEND:VEVENT\r\nEND:VCALENDAR";
        $xml = '<?xml version="1.0"?><d:multistatus xmlns:d="DAV:" xmlns:c="urn:ietf:params:xml:ns:caldav">'
            .collect([$event('x1', 'Dentist', 'DTSTART:'.$day->format('Ymd').'T060000Z'."\r\nDURATION:PT30M"), $event('x2', 'Holiday', 'DTSTART;VALUE=DATE:'.$day->format('Ymd'))])
                ->map(fn ($ics) => "<d:response><d:propstat><d:prop><c:calendar-data>$ics</c:calendar-data></d:prop></d:propstat></d:response>")->implode('').'</d:multistatus>';
        Http::fakeSequence()->push($xml, 207)->push($xml, 207)->push('', 503);

        $events = app(Calendar::class)->external(now()->startOfWeek(), now()->endOfWeek());
        $this->assertSame(['10:00', '10:30', true], [$events[0]['starts_at']->format('H:i'), $events[0]['ends_at']->format('H:i'), $events[1]['all_day']]);

        $this->login();
        Livewire::test(Planning::class)->assertSee('Dentist')->assertSee('10:00 - 10:30')->assertSee('Holiday')
            ->call('move', 1)->assertSee(__('crm.calendar_down'))->assertDontSee('Dentist');
    }

    public function test_calendar_reads_repeats_and_incomplete_answers(): void
    {
        config(['services.caldav' => ['url' => 'https://cal.test/me/calendar', 'username' => 'me', 'password' => 'secret']]);
        $monday = now()->startOfWeek();
        $ics = fn ($uid, $title, $extra = '') => "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nBEGIN:VEVENT\r\nUID:$uid\r\nSUMMARY:$title\r\nDTSTART;TZID=Asia/Dubai:"
            .$monday->copy()->subWeeks(3)->format('Ymd')."T090000\r\nDURATION:PT1H\r\n{$extra}END:VEVENT\r\nEND:VCALENDAR";
        $item = fn ($href, $data) => "<d:response><d:href>$href</d:href><d:propstat><d:prop><c:calendar-data>$data</c:calendar-data></d:prop></d:propstat></d:response>";
        $weekly = "RRULE:FREQ=WEEKLY\r\n";
        Http::fake([
            'cal.test/me/calendar/' => Http::response('<?xml version="1.0"?><d:multistatus xmlns:d="DAV:" xmlns:c="urn:ietf:params:xml:ns:caldav">'
                .$item('/me/calendar/', '').$item('/me/calendar/a.ics', $ics('a', 'Weekly', $weekly)).$item('/me/calendar/b.ics', '')
                .$item('/me/calendar/c.ics', 'BEGIN:VCALENDAR').$item('/me/calendar/d.ics', $ics('d', 'Old')).'</d:multistatus>', 207),
            'cal.test/me/calendar/b.ics' => Http::response($ics('b', 'Read alone', $weekly)),
            'cal.test/me/calendar/c.ics' => Http::response('', 404),
        ]);

        $calendar = app(Calendar::class);
        $events = $calendar->external($monday, $monday->copy()->addWeek());
        $this->assertSame(['Weekly', 'Read alone'], array_column($events, 'title'));
        $this->assertSame($monday->format('Y-m-d').' 09:00', $events[0]['starts_at']->format('Y-m-d H:i'));
        $this->assertSame(1, $calendar->unreadable);
    }

    public function test_office_plans_and_is_warned_about_a_conflict(): void
    {
        $this->login(UserRole::Office);
        $tech = User::factory()->create(['name' => 'Omar']);
        $client = $this->client(['address' => 'Villa 5', 'area' => 'Sharjah']);
        $data = ['title' => 'Repair', 'user_id' => $tech->id, 'type' => 'work', 'starts_at' => now()->startOfDay()->addHours(9)->format('Y-m-d H:i'), 'ends_at' => now()->startOfDay()->addHours(11)->format('Y-m-d H:i')];

        $page = Livewire::test(Planning::class)
            ->mountAction('create', ['client' => $client->id])->assertSchemaStateSet(['client_id' => $client->id, 'address' => 'Villa 5, Sharjah'])
            ->fillForm($data)->callMountedAction()->assertHasNoFormErrors()->assertSee('Repair');
        $page->callAction('create', [...$data, 'title' => 'Other'])->assertNotified();
        $this->assertSame(2, Appointment::count());

        $page->callAction(TestAction::make('open')->arguments(['id' => 1]), ['title' => 'Repair 2'])->assertHasNoFormErrors();
        $this->assertSame('Repair 2', Appointment::find(1)->title);
    }

    public function test_technician_sees_only_own_appointments_and_no_amounts(): void
    {
        $tech = $this->login(UserRole::Technician);
        $slot = ['starts_at' => now(), 'ends_at' => now()->addHour()];
        $own = Appointment::create([...$slot, 'title' => 'Own job', 'user_id' => $tech->id]);
        $other = Appointment::create([...$slot, 'title' => 'Secret job']);

        foreach (['/clients', '/quotes', '/invoices', '/payments', '/leads'] as $url) {
            $this->get("/admin$url")->assertForbidden();
        }
        foreach (['', '/planning', '/appointments'] as $url) {
            $this->get("/admin$url")->assertOk()->assertDontSee('Secret job')->assertDontSee(__('crm.stat_unpaid'));
        }
        $page = Livewire::test(Planning::class)->assertSee('Own job')->assertActionHidden('create')
            ->assertActionHidden([TestAction::make('open')->arguments(['id' => $own->id]), TestAction::make('remove')]);
        $page->mountAction(TestAction::make('open')->arguments(['id' => $own->id]))->assertSee('Own job');
        $page->callMountedAction();
        $this->assertSame('Own job', $own->refresh()->title);

        Livewire::test(Planning::class)->callAction([TestAction::make('open')->arguments(['id' => $own->id]), TestAction::make('done')]);
        $this->assertSame(AppointmentStatus::Done, $own->refresh()->status);
        $this->assertSame(AppointmentStatus::Planned, $other->refresh()->status);
    }
}
