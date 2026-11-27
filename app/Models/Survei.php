<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Survei extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'periode',
        'status',
    ];
}
