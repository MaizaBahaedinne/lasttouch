<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use App\Support\Social;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/** Liens des reseaux sociaux affiches en bas du site. */
class SocialLinks extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShare;

    protected static ?int $navigationSort = 3;

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->managesOffice();
    }

    public static function getNavigationGroup(): string
    {
        return __('crm.groups.website');
    }

    public static function getNavigationLabel(): string
    {
        return __('crm.social');
    }

    public function getTitle(): string
    {
        return __('crm.social');
    }

    public function getSubheading(): string
    {
        return __('crm.social_hint');
    }

    public function mount(): void
    {
        $this->form->fill(Setting::all());
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components(array_map(
            fn (string $network) => TextInput::make("social_$network")->label(Social::NETWORKS[$network][0])
                ->type('url')->trim()->maxLength(500)->placeholder('https://')->regex(Social::pattern($network))
                ->validationMessages(['regex' => __('crm.social_error', ['name' => Social::NETWORKS[$network][0]])]),
            array_keys(Social::NETWORKS),
        ));
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])->id('form')->livewireSubmitHandler('save')
                ->footer([Actions::make([Action::make('save')->label(__('crm.save'))->submit('save')])]),
        ]);
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);
        Setting::put($this->form->getState());
        Notification::make()->success()->title(__('crm.saved'))->send();
    }
}
