<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Products\Models\Product;

class Image extends Model
{
    use HasFactory;

    protected $fillable = ['url', 'alt_text'];

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }
}
