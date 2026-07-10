<?php

namespace App\Filament\Resources\ProductVariants\Schemas;

use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductVariantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Basic Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('product_id')
                                    ->relationship('product', 'name')
                                    ->required(),
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255),
                            ]),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('sku')
                                    ->unique(ignoreRecord: true)
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('barcode')
                                    ->maxLength(255),
                            ]),
                    ]),
                Section::make('Pricing & Stock')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('price_amount')
                                    ->numeric()
                                    ->nullable()
                                    ->prefix('€'),
                                TextInput::make('cost_amount')
                                    ->numeric()
                                    ->nullable()
                                    ->prefix('€'),
                                TextInput::make('quantity')
                                    ->numeric()
                                    ->default(0),
                            ]),
                    ]),
                Section::make('Dimensions')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                TextInput::make('weight_value')
                                    ->numeric()
                                    ->nullable(),
                                Select::make('weight_unit')
                                    ->options([
                                        'kg' => 'kg',
                                        'g' => 'g',
                                        'lb' => 'lb',
                                        'oz' => 'oz',
                                    ])
                                    ->default('kg'),
                                TextInput::make('height_value')
                                    ->numeric()
                                    ->nullable(),
                                Select::make('height_unit')
                                    ->options([
                                        'cm' => 'cm',
                                        'm' => 'm',
                                        'in' => 'in',
                                        'ft' => 'ft',
                                    ])
                                    ->default('cm'),
                            ]),
                        Grid::make(4)
                            ->schema([
                                TextInput::make('width_value')
                                    ->numeric()
                                    ->nullable(),
                                Select::make('width_unit')
                                    ->options([
                                        'cm' => 'cm',
                                        'm' => 'm',
                                        'in' => 'in',
                                        'ft' => 'ft',
                                    ])
                                    ->default('cm'),
                                TextInput::make('depth_value')
                                    ->numeric()
                                    ->nullable(),
                                Select::make('depth_unit')
                                    ->options([
                                        'cm' => 'cm',
                                        'm' => 'm',
                                        'in' => 'in',
                                        'ft' => 'ft',
                                    ])
                                    ->default('cm'),
                            ]),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('volume_value')
                                    ->numeric()
                                    ->nullable(),
                                Select::make('volume_unit')
                                    ->options([
                                        'l' => 'L',
                                        'ml' => 'mL',
                                        'm3' => 'm³',
                                        'gal' => 'gal',
                                    ])
                                    ->default('l'),
                            ]),
                    ]),
                Section::make('Settings')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Toggle::make('is_visible')
                                    ->default(true),
                                Toggle::make('allow_backorder')
                                    ->default(false),
                                Toggle::make('requires_shipping')
                                    ->default(true),
                            ]),
                    ]),
            ]);
    }
}
