<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Price extends Model
{
    public function priceable(): MorphTo
    {
        return $this->morphTo();
    }
}
