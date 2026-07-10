<?php

namespace App\Filament\Resources\Collections\Schemas;

use App\Components\Form\SeoField;
use App\Enum\CollectionType;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CollectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('words.general'))
                    ->collapsible()
                    ->compact()
                    ->schema([
                        TextInput::make('name')
                            ->label(__('forms.label.name'))
                            ->placeholder('Summers Collections, Christmas promotions...')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, ?string $state, Set $set): void {
                                if ($state) {
                                    $set('slug', Str::slug($state));
                                }
                            }),
                        Hidden::make('slug')
                            ->label(__('forms.label.slug')),
                        DateTimePicker::make('published_at')
                            ->label(__('forms.label.availability'))
                            ->native(false)
                            ->required()
                            ->default(now())
                            ->minDate(now()->subHour())
                            ->helperText(__('pages/collections.availability_description')),
                        Radio::make('type')
                            ->label(__('pages/collections.filter_type'))
                            ->required()
                            ->options(CollectionType::options()),

                        RichEditor::make('description')
                            ->label(__('forms.label.description'))
                            ->toolbarButtons([
                                ['bold', 'italic', 'link', 'strike', 'underline'],
                                ['bulletList', 'orderedList', 'table', 'attachFiles'],
                                ['undo', 'redo'],
                            ]),
                    ]),
                Section::make(__('words.media'))
                    ->collapsible()
                    ->compact()
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('file')
                            ->label(__('forms.label.image_preview'))
                            ->collection(config('media.storage.thumbnail_collection'))
                            ->image()
                            ->maxSize(config('media.max_size.thumbnail')),
                    ]),
                Section::make(__('words.seo.slug'))
                    ->collapsible()
                    ->compact()
                    ->schema(SeoField::make()),

            ]);
    }
}
