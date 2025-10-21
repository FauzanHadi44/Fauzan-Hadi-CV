<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Beranda extends Model
{
    protected $table = 'beranda';
    
    protected $fillable = [
        'greeting',
        'title',
        'description',
        'contact_button_text',
        'cv_button_text',
        'cv_file_path',
        'profile_image',
        'instagram_url',
        'linkedin_url',
        'github_url',
        'is_active'
    ];
    
    protected $casts = [
        'is_active' => 'boolean'
    ];
}
