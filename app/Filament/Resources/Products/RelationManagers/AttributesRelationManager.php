<?php

namespace App\Filament\Resources\Products\RelationManagers;

use Filament\Actions\AttachAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AttributesRelationManager extends RelationManager
{
    protected static string $relationship = 'attributes';

    protected static ?string $title = 'Attributes';

    protected static ?string $modelLabel = 'Attribute';

    protected static ?string $pluralModelLabel = 'Attributes';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Select::make('attribute_id')
                    ->relationship('attributes', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('pivot.value')
                    ->label('Value')
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type'),
                TextColumn::make('pivot.value')
                    ->label('Value'),
                IconColumn::make('filterable')
                    ->boolean(),
                IconColumn::make('searchable')
                    ->boolean(),
            ])
            ->headerActions([
                AttachAction::make(),
            ])
            ->actions([
                EditAction::make()
                    ->form([
                        Select::make('attribute_id')
                            ->relationship('attributes', 'name')
                            ->searchable()
                            ->preload()
                            ->disabled(),
                        TextInput::make('pivot.value')
                            ->label('Value')
                            ->maxLength(255),
                    ]),
                DetachAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DetachBulkAction::make(),
                ]),
            ]);
    }
}
