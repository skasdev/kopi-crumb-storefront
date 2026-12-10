<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = ['name', 'category', 'description', 'price', 'image', 'is_featured', 'is_available'];
    protected $casts = ['is_featured' => 'boolean', 'is_available' => 'boolean'];
}