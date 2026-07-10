<?php

declare(strict_types=1);

namespace App\Components\Form;

use Filament\Forms\Components;

final class ProductSeoField
{
    /**
     * @return array<int, Components\Field>
     */
    public static function make(): array
    {
        return [
            Components\TextInput::make('seo_title')
                ->label(__('forms.label.title')),
            Components\Textarea::make('seo_description')
                ->label(__('forms.label.description'))
                ->hint(__('words.seo.characters'))
                ->maxLength(160),
        ];
    }
}
