<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Category;
use Daljo25\FilamentTablerIcons\Enums\TablerIcon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

// use Illuminate\Support\Facades\View;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')
                    ->collection(config('media.storage.thumbnail_collection'))
                    ->circular()
                    ->grow(false),
                TextColumn::make('name')
                    ->label(__('forms.label.name'))
                    ->formatStateUsing(
                        fn (Category $record) => view('filament.tables.categories.name', [
                            'category' => $record,
                        ])
                    )
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->label(__('forms.label.slug'))
                    ->badge()
                    ->color('gray'),
                IconColumn::make('is_enabled')
                    ->label(__('forms.label.visibility'))
                    ->boolean(),
                TextColumn::make('updated_at')
                    ->label(__('forms.label.updated_at'))
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_enabled'),

            ])
            ->recordActions([
                ViewAction::make()
                    ->label(__('forms.actions.view'))
                    ->icon(TablerIcon::Eyeglass)
                    ->button()
                    ->slideOver(),
                EditAction::make()
                    ->label(__('forms.actions.edit'))
                    ->icon(TablerIcon::EditCircle)
                    ->button()
                    ->slideOver(),

                DeleteAction::make()
                    ->label(__('forms.actions.delete'))
                    ->icon(TablerIcon::Trash)
                    ->iconButton()
                    ->modalIcon(TablerIcon::Trash)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(fn (Category $record) => $record->delete()),
                // ->authorize('delete_categories')
                // ->visible($this->getUser()->can('delete_categories')),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
