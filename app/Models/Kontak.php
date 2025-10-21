<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kontak extends Model
{
    protected $table = 'kontak';
    
    protected $fillable = [
        'judul_kotak',
        'icon_kotak',
        'description_kotak',
        'url_kotak',
        'is_active'
    ];
    
    protected $casts = [
        'is_active' => 'boolean'
    ];
}
