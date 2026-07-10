<?php

namespace App\Filament\Resources\AttributeValues\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AttributeValueForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('value')
                    ->required()
                    ->maxLength(255),
                TextInput::make('key')
                    ->maxLength(255),
                TextInput::make('position')
                    ->numeric()
                    ->default(0),
                Select::make('attribute_id')
                    ->relationship('attribute', 'name')
                    ->required(),
            ]);
    }
}
