<?php

namespace App\Filament\Widgets;

use App\Enums\LeadStatus;
use App\Enums\QuoteStatus;
use App\Filament\Resources\Invoices\InvoiceResource;
use App\Filament\Resources\Leads\LeadResource;
use App\Filament\Resources\Payments\PaymentResource;
use App\Filament\Resources\Quotes\QuoteResource;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\Quote;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BusinessOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    public static function canView(): bool
    {
        return auth()->user()->managesOffice();
    }

    protected function getStats(): array
    {
        $money = fn (mixed $amount) => 'AED '.number_format((float) $amount, 0);
        $quotes = Quote::where('status', QuoteStatus::Sent);
        $due = fn ($query) => (float) $query->sum('total') - (float) $query->sum('paid');
        $late = Invoice::overdue()->count();

        return [
            Stat::make(__('crm.stat_leads'), Lead::where('status', LeadStatus::New)->count())->url(LeadResource::getUrl()),
            Stat::make(__('crm.stat_quotes'), $quotes->count())->description($money($quotes->sum('total')))->url(QuoteResource::getUrl()),
            Stat::make(__('crm.stat_unpaid'), $money($due(Invoice::unpaid())))->url(InvoiceResource::getUrl())
                ->description($late ? __('crm.stat_overdue', ['count' => $late, 'amount' => $money($due(Invoice::overdue()))]) : null)
                ->descriptionColor('danger'),
            Stat::make(__('crm.stat_received'), $money(Payment::where('paid_on', '>=', today()->startOfMonth())->sum('amount')))->url(PaymentResource::getUrl()),
        ];
    }
}
