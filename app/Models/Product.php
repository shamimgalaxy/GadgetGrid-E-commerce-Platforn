<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'sub_category_id', 'brand_id', 'unit_id', 'name', 'code',
        'short_description', 'long_description', 'regular_price', 'selling_price',
        'stock', 'image', 'status',
    ];

    public function category() { return $this->belongsTo(Category::class); }
    public function subCategory() { return $this->belongsTo(SubCategory::class); }
    public function brand() { return $this->belongsTo(Brand::class); }
    public function unit() { return $this->belongsTo(Unit::class); }
    public function colors() { return $this->belongsToMany(Color::class); }
    public function sizes() { return $this->belongsToMany(Size::class); }
    public function images() { return $this->hasMany(ProductImage::class); }

    public function reviews() { return $this->hasMany(Review::class); }
}