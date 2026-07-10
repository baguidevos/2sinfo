<?php

namespace App\Filament\Resources\Attributes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Guava\IconPicker\Forms\Components\IconPicker;

class AttributeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Attribute Details')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->required(),
                                TextInput::make('slug'),
                                TextInput::make('type'),
                                IconPicker::make('icon')
                                    ->listSearchResults(),
                                \App\Components\Form\IconPicker::make('test_icon')
                                    ->sets(['tabler', ''])
                                    ->preload(),
                            ]),
                        Grid::make()
                            ->schema([
                                TextInput::make('description')
                                    ->columnSpanFull(),
                            ]),
                    ]),
                Section::make('Settings')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Toggle::make('filterable'),
                                Toggle::make('searchable'),
                                Toggle::make('is_enabled'),
                            ]),
                        Grid::make()
                            ->schema([
                                TextInput::make('position')
                                    ->numeric()
                                    ->default(0),
                            ]),
                    ]),
            ]);
    }
}
