<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstitutionProgram extends Model
{
    protected $fillable = [
        'institution_id',
        'title',
        'icon',
        'description',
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