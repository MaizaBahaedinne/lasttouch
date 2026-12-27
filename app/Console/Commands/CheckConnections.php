<?php

namespace App\Console\Commands;

use App\Support\Calendar;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

#[Signature('lasttouch:check')]
#[Description('Envoie un e-mail de test a la boite de l\'entreprise et lit son agenda')]
class CheckConnections extends Command
{
    public function handle(Calendar $calendar): int
    {
        $ok = $this->attempt('E-mail', config('mail.default') === 'log' ? 'MAIL_MAILER=log : rien ne part' : null, function () {
            Mail::raw('Last Touch: the website can send e-mail.', fn ($mail) => $mail->to(config('company.email'))->subject('Last Touch: test'));

            return 'envoye a '.config('company.email');
        });

        $ok = $this->attempt('Agenda', $calendar->enabled() ? null : 'CALDAV_URL ou mot de passe manquant',
            fn () => count($calendar->external(now()->startOfWeek(), now()->endOfWeek())).' rendez-vous externe(s) cette semaine'.($calendar->unreadable ? ", $calendar->unreadable illisible(s)" : '')) && $ok;

        return $ok ? self::SUCCESS : self::FAILURE;
    }

    private function attempt(string $label, ?string $problem, callable $try): bool
    {
        try {
            $problem ? $this->error("$label : $problem") : $this->info("$label : OK, ".$try());

            return ! $problem;
        } catch (Throwable $e) {
            $this->error("$label : {$e->getMessage()}");

            return false;
        }
    }
}
