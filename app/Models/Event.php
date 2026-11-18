<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'nama',
        'deskripsi',
        'kategori',
        'silabus',
        'durasi'
    ];

    public $timestamps = false;
}