<?php

namespace App\Models;

use App\Models\Gallery;
use App\Models\InstitutionAchievement;
use App\Models\InstitutionEvent;
use App\Models\InstitutionProgram;
use App\Models\InstitutionStaff;
use Illuminate\Database\Eloquent\Model;

class Institution extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'short_description',
        'profile',
        'vision',
        'mission',
        'featured_programs',
        'achievements',
        'activity_schedule',
        'email',
        'phone',
        'whatsapp',
        'address',
        'logo',
        'cover_image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function staff()
{
    return $this->hasMany(InstitutionStaff::class);
}

public function galleries()
{
    return $this->hasMany(Gallery::class);
}

public function programs()
{
    return $this->hasMany(InstitutionProgram::class);
}

public function institutionAchievements()
{
    return $this->hasMany(InstitutionAchievement::class);
}

public function events()
{
    return $this->hasMany(InstitutionEvent::class);
}
}