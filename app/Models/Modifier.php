<?php

namespace App\Models;

use App\Enums\ModifierType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Modifier extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'name',
        'price_adjustment',
        'is_multiple',
    ];

    protected function casts(): array
    {
        return [
            'type' => ModifierType::class,
            'price_adjustment' => 'decimal:2',
            'is_multiple' => 'boolean',
        ];
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_modifier');
    }
}
