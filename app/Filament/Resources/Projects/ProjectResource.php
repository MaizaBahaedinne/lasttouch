<?php

namespace App\Filament\Resources\Projects;

use App\Filament\Resources\Leads\LeadResource;
use App\Filament\Resources\Projects\Pages\ManageProjects;
use App\Models\Project;
use App\Support\SitePhoto;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): string
    {
        return __('crm.groups.website');
    }

    public static function getModelLabel(): string
    {
        return __('admin.project');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.projects');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('photo')->label(__('admin.photo'))->image()
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->required()->maxSize(8192)->disk('public')->visibility('public')
                ->automaticallyResizeImagesMode('contain')->automaticallyResizeImagesToWidth('1920')
                ->automaticallyResizeImagesToHeight('1920')->automaticallyUpscaleImagesWhenResizing(false)
                ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => SitePhoto::store($file->get()))
                ->columnSpanFull(),
            ...collect(config('company.locales'))->map(fn (string $label, string $code) => TextInput::make("title.$code")
                ->label(__('admin.title')." ($label)")->maxLength(120)->required($code === 'en')
                ->helperText($code === 'en' ? __('admin.title_hint') : null))->values(),
            Select::make('service')->label(__('admin.service'))->options(LeadResource::services()),
            Toggle::make('in_progress')->label(__('admin.in_progress')),
            Toggle::make('is_published')->label(__('admin.published')),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                ImageColumn::make('photo')->label(__('admin.photo'))->disk('public')->visibility('public')->imageHeight(72),
                TextColumn::make('title')->label(__('admin.title'))
                    ->state(fn (Project $record): string => $record->localTitle())->wrap(),
                TextColumn::make('service')->label(__('admin.service'))
                    ->formatStateUsing(fn (string $state): string => __("site.services.$state"))->wrap(),
                ToggleColumn::make('is_published')->label(__('admin.published')),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageProjects::route('/')];
    }
}
