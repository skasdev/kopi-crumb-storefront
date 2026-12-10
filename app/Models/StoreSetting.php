<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    protected $fillable = ['shop_name', 'tagline', 'hours', 'is_open', 'whatsapp', 'address'];
    protected $casts = ['is_open' => 'boolean'];
}