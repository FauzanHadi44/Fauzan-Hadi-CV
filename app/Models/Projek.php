<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Projek extends Model
{
    protected $table = 'projek';
    
    protected $fillable = [
        'tanggal_projek',
        'judul_projek',
        'description_projek',
        'url_projek',
        'is_active'
    ];
    
    protected $casts = [
        'is_active' => 'boolean'
    ];
}
