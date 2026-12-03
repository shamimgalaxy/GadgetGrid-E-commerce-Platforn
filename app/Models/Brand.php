<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $fillable = ['name', 'description', 'image', 'status'];

    protected function casts(): array
    {
        return ['status' => 'integer'];
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}