<?php

namespace App\Filament\Resources\Collections\Tables;

use App\Enum\CollectionType;
use App\Models\Collection;
use Daljo25\FilamentTablerIcons\Enums\TablerIcon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CollectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')
                    ->collection(config('media.storage.thumbnail_collection'))
                    ->circular()
                    // ->defaultImageUrl(shopper_fallback_url())
                    ->grow(false),
                TextColumn::make('name')
                    ->label(__('forms.label.name'))
                    ->searchable(),
                TextColumn::make('type')
                    ->label(__('forms.label.type'))
                    ->formatStateUsing(fn (Collection $record): string => $record->isAutomatic() ? __('pages/collections.automatic') : __('pages/collections.manual'))
                    ->badge()
                    ->searchable(),
                // TextColumn::make('id')
                //     ->label(__('pages/collections.product_conditions'))
                //     ->formatStateUsing(
                //         fn (Collection $record): string => $record->rules->isNotEmpty() ? ucfirst($record->firstRule()) : 'N/A'
                //     ),
                // TextColumn::make('zones.name')
                //     ->label(__('pages/settings/zones.title'))
                //     ->badge()
                //     ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('forms.label.updated_at'))
                    ->date(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label(__('pages/collections.filter_type'))
                    ->options(CollectionType::options()),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->label(__('forms.actions.edit'))
                    ->icon(TablerIcon::EditCircle)
                    ->button()
                    ->url(
                        fn (Collection $record): string => route(
                            name: 'filament.cpanel.resources.collections.edit',
                            parameters: ['record' => $record]
                        ),
                    )
                    ->extraAttributes(['wire:navigate' => true]),
                // ->authorize('edit_collections')
                // ->visible(Shopper::auth()->user()->can('edit_collections')),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
