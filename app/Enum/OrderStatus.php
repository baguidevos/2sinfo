<?php

declare(strict_types=1);

namespace App\Enum;

use App\Traits\ArrayableEnum;
use App\Traits\HasEnumStaticMethods;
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
enum OrderStatus: string implements HasColor, HasIcon, HasLabel
{
    use ArrayableEnum;
    use HasEnumStaticMethods;

    case New = 'new';

    case Processing = 'processing';

    case Completed = 'completed';

    case Cancelled = 'cancelled';

    case Archived = 'archived';

    public function getColor(): string
    {
        return match ($this) {
            self::New => 'info',
            self::Processing => 'primary',
            self::Completed => 'teal',
            self::Cancelled => 'danger',
            self::Archived => 'gray',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::New => 'untitledui-star',
            self::Processing => 'untitledui-loading-02',
            self::Completed => 'heroicon-o-check-badge',
            self::Cancelled => 'heroicon-o-minus-circle',
            self::Archived => 'untitledui-archive',
        };
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::New => __('New'),
            self::Processing => __('Processing'),
            self::Completed => __('Completed'),
            self::Cancelled => __('Cancelled'),
            self::Archived => __('Archived'),
        };
    }
}
