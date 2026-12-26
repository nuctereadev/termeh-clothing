<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'group_label', 'audience', 'tab', 'image', 'price', 'old_price',
        'discount', 'is_new', 'is_amazing', 'rating', 'votes', 'colors', 'stock',
        'description', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'colors' => 'array',
        'is_new' => 'boolean',
        'is_amazing' => 'boolean',
        'is_active' => 'boolean',
    ];

    public const AUDIENCES = [
        'women' => 'زنانه',
        'men' => 'مردانه',
        'kids' => 'بچگانه',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
