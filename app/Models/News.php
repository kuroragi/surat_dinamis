<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;
    protected $table = 'news';
    protected $fillable = [
        'title',
        'image',
        'description',
        'seeing',
        'category'
    ];

    public function getTanggalFormattedAttribute(){
        return Carbon::parse($this->tanggal_kegiatan)->locale('id')->isoFormat('dddd, DD MMMM YYYY');
    }
}
