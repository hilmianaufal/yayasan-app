<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstitutionAchievement extends Model
{
    protected $fillable = [
        'institution_id',
        'title',
        'level',
        'year',
        'description',
        'photo',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }
}