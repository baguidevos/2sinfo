<?php

namespace App\Models;

use App\Enum\CollectionType;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Collection extends Model implements HasMedia
{
    //
    use InteractsWithMedia;

    public function isAutomatic(): bool
    {
        return $this->type === CollectionType::Auto;
    }

    public function isManual(): bool
    {
        return ! $this->isAutomatic();
    }

    // public function firstRule(): ?string
    // {
    //     /** @var CollectionRule|null $rule */
    //     $rule = $this->rules()->first();

    //     return $rule?->asString();
    // }

    // /**
    //  * @return EloquentCollection<int, Product>
    //  */
    // public function getProducts(): EloquentCollection
    // {
    //     return $this->products()->get();
    // }

    // /**
    //  * @return Builder<Product>
    //  */
    // public function productsQuery(): Builder
    // {
    //     return $this->products();
    // }

    // public function products(): MorphToMany
    // {
    //     return $this->morphToMany(
    //         Product::class,
    //         'collection',
    //         config('shopper.core.database.tables.collection_product')
    //     );
    // }

    // public function rules(): HasMany
    // {
    //     return $this->hasMany(CollectionRule::class);
    // }

    // public function zones(): MorphToMany
    // {
    //     return $this->morphToMany(
    //         Zone::class,
    //         'collection',
    //         config('shopper.core.database.tables.collection_zone')
    //     );
    // }
}
