<?php

declare(strict_types=1);

namespace App\Enum;

use App\Traits\ArrayableEnum;
use App\Traits\HasEnumStaticMethods;
use Filament\Support\Contracts\HasDescription;
use Filament\Support\Contracts\HasLabel;

/**
 * @method static string Manual()
 * @method static string Auto()
 */
enum CollectionType: string implements HasDescription, HasLabel
{
    use ArrayableEnum;
    use HasEnumStaticMethods;

    case Manual = 'manual';

    case Auto = 'auto';

    public function getLabel(): string
    {
        return match ($this) {
            self::Manual => __('enum/collection.manual'),
            self::Auto => __('enum/collection.automatic'),
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::Manual => __('enum/collection.manual_description'),
            self::Auto => __('enum/collection.automatic_description'),
        };
    }
}
