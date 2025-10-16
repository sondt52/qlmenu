<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'discount_percent',
        'is_available',
        'preparation_minutes',
        'extras',
    ];

    protected $casts = [
        'price' => 'integer',
        'discount_percent' => 'integer',
        'is_available' => 'boolean',
        'preparation_minutes' => 'integer',
        'extras' => 'array',
    ];

    /**
     * @return BelongsTo<Category, MenuItem>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}


