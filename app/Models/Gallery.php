<?php

namespace App\Models;

use App\Models\Institution;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'title',
        'category',
        'image',
        'is_published',
        'institution_id',
    ];

    public function institution()
{
    return $this->belongsTo(Institution::class);
}
    protected $casts = [
        'is_published' => 'boolean',
    ];
}