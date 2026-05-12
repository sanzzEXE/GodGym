<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'nama',
        'umur',
        'jenis_kelamin',
        'no_hp',
        'paket',
        'expired_at'
    ];
}