<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use App\Filament\Resources\Categories\Schemas\CategoryForm;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Schema;

class ListCategories extends ListRecords
{
    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        $schema = new Schema;
        CategoryForm::configure($schema);

        return [
            CreateAction::make()
                ->label(__('admin.category.create'))
                ->slideOver(true)
                ->form(function () {
                    $schema = new Schema;
                    CategoryForm::configure($schema);

                    return $schema->getComponents();
                }),
        ];
    }
}
