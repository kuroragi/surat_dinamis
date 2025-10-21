<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lapor extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'content',
        'tgl_kejadian',
        'lokasi_kejadian',
        'name',
        'category',
        'file',
        'is_secret',
        'phone',
    ];
}
