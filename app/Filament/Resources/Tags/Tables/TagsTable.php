<?php

namespace App\Filament\Resources\Tags\Tables;

use App\Filament\Resources\Tags\Schemas\TagForm;
use App\Models\Tag;
use Daljo25\FilamentTablerIcons\Enums\TablerIcon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class TagsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('forms.label.name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->badge()
                    ->color('info')
                    ->label(__('forms.label.slug'))
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label(__('forms.label.created_at'))
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                // ViewAction::make(),

                EditAction::make()
                    ->label(__('forms.actions.edit'))
                    ->icon(TablerIcon::Eyeglass)
                    ->button()
                    ->fillForm(fn (Tag $record): array => $record->toArray())
                    ->schema(function () {
                        return TagForm::configure(...);
                    })
                    ->modalWidth(Width::Medium)
                    ->action(function (Tag $record, array $data): void {
                        $record->update($data);

                        Notification::make()
                            ->title(__('notifications.update', ['item' => __('pages/tags.single')]))
                            ->success()
                            ->send();
                    })
                    ->modalSubmitActionLabel(__('forms.actions.update')),
                // ->authorize('edit_tags')
                // ->visible(shopper()->auth()->user()->can('edit_tags')),
                DeleteAction::make()
                    ->label(__('forms.actions.delete'))
                    ->icon(TablerIcon::Trash)
                    ->button()
                    ->modalIcon(TablerIcon::Trash)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function (Tag $record): void {
                        $record->delete();

                        Notification::make()
                            ->title(__('notifications.delete', ['item' => __('pages/tags.single')]))
                            ->success()
                            ->send();
                    }),
                // ->authorize('delete_tags')
                // ->visible(shopper()->auth()->user()->can('delete_tags')),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label(__('forms.actions.delete'))
                        ->requiresConfirmation()
                        ->action(function (Collection $records): void {
                            $records->each->delete();

                            Notification::make()
                                ->title(__('notifications.delete', ['item' => __('pages/tags.single')]))
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }
}
