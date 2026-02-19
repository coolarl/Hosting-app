<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'price_monthly',
        'price_yearly',
        'description',
        'image',
    ];

    public function features(): HasMany
    {
        return $this->hasMany(ProductFeature::class);
    }
}
