<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Models\Category;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('')
                    ->label(__('forms.label.general'))
                    ->schema([
                        TextInput::make('name')
                            ->label(__('forms.label.name'))
                            ->live()
                            ->afterStateUpdated(function ($state, Set $set, $get) {
                                $set('slug', Str::slug($state));
                            })

                            ->required(),
                        TextInput::make('slug')
                            ->label(__('forms.label.slug'))
                            ->readOnly(),

                        Toggle::make('is_enabled')
                            ->label(__('forms.label.visibility'))
                            ->helperText(__('words.set_visibility', ['name' => __('pages/categories.single')])),

                        Select::make('parent_id')
                            ->label(__('forms.label.parent'))
                            ->relationship(
                                name: 'parent',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query) => $query->where('is_enabled', true)
                            )
                            ->getOptionLabelFromRecordUsing(fn (Category $record) => $record->load('parent')->getLabelOptionName())
                            ->preload()
                            ->searchable()
                            ->optionsLimit(20),
                        // ->placeholder(__('shopper::pages/categories.empty_parent')),
                        RichEditor::make('description')
                            ->label(__('forms.label.description')),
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

                Section::make('')
                    ->label(__('forms.label.seo'))
                    ->schema([
                        TextInput::make('meta_title')
                            ->label(__('forms.label.meta_title')),
                        Textarea::make('meta_description')
                            ->label(__('forms.label.meta_description')),
                    ]),
            ]);
    }
}
