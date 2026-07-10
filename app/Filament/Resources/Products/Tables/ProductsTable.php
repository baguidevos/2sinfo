<?php

namespace App\Filament\Resources\Products\Tables;

use App\Enum\ProductType;
use App\Models\Product;
use Daljo25\FilamentTablerIcons\Enums\TablerIcon;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\QueryBuilder\Constraints\BooleanConstraint;
use Filament\QueryBuilder\Constraints\DateConstraint;
use Filament\QueryBuilder\Constraints\SelectConstraint;
use Filament\QueryBuilder\Constraints\TextConstraint;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\QueryBuilder;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('thumbnail')
                    ->collection(config('media.storage.thumbnail_collection'))
                    ->label(__('forms.label.thumbnail'))
                    ->circular(),
                TextColumn::make('name')
                    ->label(__('forms.label.name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->label(__('forms.label.type'))
                    ->icon(fn (Product $record): string => $record->type->getIcon())
                    ->color(fn (Product $record): string => $record->type->getColor())
                    ->formatStateUsing(fn (ProductType $state): string => $state->getLabel())
                    ->badge(),
                TextColumn::make('sku')
                    ->label(__('layout.tables.sku'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('brand.name')
                    ->label(__('forms.label.brand'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                // ViewColumn::make('stock')
                //     ->label(__('layout.tables.stock'))
                //     ->view('livewire.tables.cells.products.stock')
                //     ->toggleable(),
                IconColumn::make('is_visible')
                    ->label(__('forms.label.visibility'))
                    ->toggleable(),
                TextColumn::make('published_at')
                    ->label(__('forms.label.published_at'))
                    ->dateTime()
                    ->toggleable()
                    ->sortable(),
            ])
            ->filters([
                QueryBuilder::make()
                    ->constraints([
                        TextConstraint::make('name'),
                        SelectConstraint::make('type')
                            ->options(ProductType::options())
                            ->multiple(),
                        BooleanConstraint::make('is_visible')
                            ->label(__('forms.label.availability')),
                        DateConstraint::make('published_at'),
                    ])
                    ->constraintPickerColumns(),
            ])
            ->deferFilters()
            ->filtersFormWidth(Width::Large)
            // ->emptyState(view('filament.tables.emptystates.products'))
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),

                ActionGroup::make([
                    EditAction::make()
                        ->label(__('forms.actions.edit'))
                        ->icon(TablerIcon::Eyeglass)
                        ->color('primary')
                        // ->action(fn (Product $record) => $this->redirectRoute(
                        //     name: 'shopper.products.edit',
                        //     parameters: ['product' => $record],
                        //     navigate: true
                        // ))
                        ,
                        // ->authorize('edit_products')
                        // ->visible(shopper()->auth()->user()->can('edit_products')),
                    DeleteAction::make()
                        ->label(__('forms.actions.delete'))
                        ->icon(TablerIcon::Trash)
                        ->modalIcon(TablerIcon::Trash)
                        ->color('danger')
                        ->requiresConfirmation()
                        // ->action(function (Product $record): void {
                        //     event(new ProductDeleted($record));

                        //     $record->delete();
                        // // })
                        // ->authorize('delete_products')
                        // ->visible(shopper()->auth()->user()->can('delete_products')),
                ])
                    ->tooltip('Actions'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ]);
    }
}
