<?php

namespace App\Filament\Resources\Users;

use App\Enums\UserRole;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Models\User;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?int $navigationSort = 9;

    public static function getNavigationGroup(): string
    {
        return __('crm.groups.website');
    }

    public static function getModelLabel(): string
    {
        return __('admin.user');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.users');
    }

    public static function form(Schema $schema): Schema
    {
        // Un administrateur ne peut pas se retirer ses propres droits.
        $isSelf = fn (?User $record): bool => $record !== null && $record->is(auth()->user());

        return $schema->components([
            TextInput::make('name')->label(__('admin.name'))->required()->maxLength(255),
            TextInput::make('email')->label(__('admin.email'))->email()->required()
                ->maxLength(255)->unique(ignoreRecord: true),
            TextInput::make('password')->label(__('admin.password'))->password()->revealable()
                ->minLength(10)
                ->required(fn (string $operation): bool => $operation === 'create')
                ->dehydrated(fn (?string $state): bool => filled($state))
                ->helperText(fn (string $operation): ?string => $operation === 'edit' ? __('admin.password_hint') : null),
            Select::make('role')->label(__('admin.role'))->options(UserRole::class)
                ->default(UserRole::Technician)->required()->disabled($isSelf),
            Select::make('locale')->label(__('admin.language'))->options(config('company.locales'))
                ->default('en')->required(),
            Toggle::make('is_active')->label(__('admin.active'))->default(true)->disabled($isSelf),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label(__('admin.name'))->searchable()->sortable(),
                TextColumn::make('email')->label(__('admin.email'))->searchable(),
                TextColumn::make('role')->label(__('admin.role'))->badge(),
                IconColumn::make('is_active')->label(__('admin.active'))->boolean(),
            ])
            ->filters([
                SelectFilter::make('role')->label(__('admin.role'))->options(UserRole::class),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageUsers::route('/')];
    }
}
