<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'sku',
        'description',
        'price',
        'stock',
        'active'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'active' => 'boolean',
    ];

    
    protected function formattedPrice(): Attribute
    {
        return Attribute::make(
            get: fn () => 'Bs. ' . number_format($this->price, 2)
        );
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}