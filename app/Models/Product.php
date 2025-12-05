<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'code', 'price', 'stock', 'image_path'];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        return url($this->image_path);
    }
}
