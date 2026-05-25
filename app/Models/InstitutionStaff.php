<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstitutionStaff extends Model
{
    protected $fillable = [
        'institution_id',
        'name',
        'position',
        'subject',
        'bio',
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