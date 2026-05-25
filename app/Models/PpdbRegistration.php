<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PpdbRegistration extends Model
{
    protected $fillable = [
        'nama_santri',
        'lembaga',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'nama_wali',
        'whatsapp',
        'alamat',
        'status',
    ];
}