<?php

namespace Modules\Products\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'city',
        'condition',
        'status',
        'user_id',
        'specifications',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'specifications' => 'array',
    ];

    // Relationships
    public function categories()
    {
        return $this->belongsToMany(\Modules\Categories\Models\Category::class);
    }

    public function images()
    {
        return $this->belongsToMany(\App\Models\Image::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeNew($query)
    {
        return $query->where('condition', 'new');
    }

    public function scopeUsed($query)
    {
        return $query->where('condition', 'used');
    }

    public function scopePriceRange($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }
}
