<?php

namespace App\Filament\Resources\Brands\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BrandsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('Logo')
                    ->collection(config('media.storage.thumbnail_collection'))
                    ->circular()
                    ->grow(false),
                TextColumn::make('name')
                    ->label(__('forms.label.name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('website')
                    ->label(__('forms.label.website'))
                    ->placeholder('-')
                    ->formatStateUsing(fn (?string $state) => view(
                        'filament.tables.brands.site',
                        ['state' => $state],
                    )),
                IconColumn::make('is_enabled')
                    ->label(__('forms.label.visibility'))
                    ->boolean(),
                TextColumn::make('updated_at')
                    ->label(__('forms.label.updated_at'))
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
