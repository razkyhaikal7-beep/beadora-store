<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'description', 'price', 'stock', 
        'image', 'is_active', 'is_featured'
    ];
    public function category() { return $this->belongsTo(Category::class); }
    public function carts() {
    return $this->hasMany(Cart::class);
}
}
