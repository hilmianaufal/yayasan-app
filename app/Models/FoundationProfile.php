<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoundationProfile extends Model
{
    protected $fillable = [
        'history',
        'vision',
        'mission',
        'organization_structure',
        'legality',
        'work_program',
        'leader_greeting',
        'leader_name',
        'leader_position',
        'leader_photo',
    ];
}