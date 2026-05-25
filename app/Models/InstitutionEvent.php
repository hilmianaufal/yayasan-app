<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstitutionEvent extends Model
{
    protected $fillable = [
        'institution_id',
        'title',
        'category',
        'description',
        'event_date',
        'start_time',
        'end_time',
        'location',
        'poster',
        'is_active',
    ];

    protected $casts = [
        'event_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }
}