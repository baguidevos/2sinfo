<?php

declare(strict_types=1);

namespace App\Components\Form;

use Filament\Forms\Components;

final class SeoField
{
    /**
     * @return array<int, Components\Field>
     */
    public static function make(): array
    {
        return [
            Components\TextInput::make('meta_title')
                ->label(__('forms.label.title')),
            Components\Textarea::make('meta_description')
                ->label(__('forms.label.description'))
                ->hint(__('words.seo.characters'))
                ->maxLength(160),
        ];
    }
}
