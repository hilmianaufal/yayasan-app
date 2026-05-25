<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    protected $fillable = [
        'site_name',
        'tagline',
        'logo',
        'email',
        'phone',
        'whatsapp',
        'address',
        'maps_embed',
        'facebook',
        'instagram',
        'youtube',
    ];
}