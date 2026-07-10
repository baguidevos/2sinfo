<?php

declare(strict_types=1);

namespace App\Enum;

use App\Traits\ArrayableEnum;
use App\Traits\HasEnumStaticMethods;
use Daljo25\FilamentTablerIcons\Enums\TablerIcon;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

/**
 * @method static string New()
 * @method static string Processing()
 * @method static string Completed()
 * @method static string Cancelled()
 * @method static string Archived()
 */
enum ProductType: string implements HasColor, HasIcon, HasLabel
{
    use ArrayableEnum;
    use HasEnumStaticMethods;

    case Standard = 'Standard';

    case Variant = 'Variant';

    public function getColor(): string
    {
        return match ($this) {
            self::Standard => 'info',
            self::Variant => 'primary',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Standard => 'heroicon-o-tag',
            self::Variant => 'heroicon-o-swatch',
        };
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::Standard => __('Standard'),
            self::Variant => __('Variant'),
        };
    }
}
