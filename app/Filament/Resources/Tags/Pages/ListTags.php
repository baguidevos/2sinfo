<?php

namespace App\Filament\Resources\Tags\Pages;

use App\Filament\Resources\Tags\Schemas\TagForm;
use App\Filament\Resources\Tags\TagResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Schema;

class ListTags extends ListRecords
{
    protected static string $resource = TagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->modal(true)
                ->form(function () {
                    $schema = new Schema;
                    TagForm::configure($schema);

                    return $schema->getComponents();
                }),
        ];
    }
}
