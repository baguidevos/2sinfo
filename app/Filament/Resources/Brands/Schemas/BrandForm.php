<?php

namespace App\Filament\Resources\Brands\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Brand Details')
                    ->label(__('forms.label.brand_details'))
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->placeholder('Apple, Nike, Samsung...')
                                    ->live(onBlur: true)
                                    ->required()
                                    ->label(__('forms.label.name'))
                                    ->afterStateUpdated(function ($state, Set $set) {
                                        $set('slug', Str::slug($state));
                                    }),
                                TextInput::make('slug')
                                    ->label(__('forms.label.slug'))
                                    ->readOnly(),
                                TextInput::make('website')
                                    ->url()
                                    ->label(__('forms.label.website'))
                                    ->placeholder('https://example.com')
                                    ->url(),
                                Toggle::make('is_enabled')
                                    ->label(__('forms.label.is_enabled'))
                                    ->helperText(__('words.set_visibility', ['name' => __('pages/brands.single')])),
                            ]),
                        Grid::make()
                            ->schema([
                                RichEditor::make('description')
                                    ->label(__('forms.label.description'))
                                    ->toolbarButtons([
                                        ['bold', 'italic', 'link', 'strike', 'underline'],
                                        ['bulletList', 'orderedList', 'table', 'attachFiles'],
                                        ['undo', 'redo'],
                                    ])->columnSpanFull(),
                            ]),
                    ]),
                Grid::make(1)
                    ->schema([
                        Section::make('Settings')
                            ->label(__('forms.label.settings'))
                            ->schema([
                                TextInput::make('position')
                                    ->numeric()
                                    ->default(0)
                                    ->label(__('forms.label.position')),

                            ]),
                        Section::make(__('words.media'))
                            ->collapsible()
                            ->compact()
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('file')
                                    ->label(__('forms.label.image_preview'))
                                    ->collection(config('media.storage.thumbnail_collection'))
                                    ->image(),
                                // ->maxSize(config('media.max_size.thumbnail')),
                            ]),
                    ]
                    ),

                Section::make('Seo')
                    ->schema([

                        Grid::make(1)
                            ->schema([
                                TextInput::make('meta_title')
                                    ->label(__('forms.label.meta_title')),

                                Textarea::make('meta_description')
                                    ->label(__('forms.label.meta_description')),
                            ]),
                    ]),
            ]);
    }
}
