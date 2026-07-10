<?php

namespace App\Filament\Resources\Collections\Pages;

use App\Filament\Resources\Collections\CollectionResource;
use App\Filament\Resources\Collections\Schemas\CollectionForm;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Schema;

class ListCollections extends ListRecords
{
    protected static string $resource = CollectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label(__('admin.collection.create'))
                ->slideOver()
                ->form(function () {
                    $schema = new Schema;
                    CollectionForm::configure($schema);

                    return $schema->getComponents();
                }),
        ];
    }
}
