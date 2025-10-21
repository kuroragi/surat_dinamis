<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PengajuanSurat extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'surat_id',
        'data',
        'status',
        'kode',
        'keterangan',
        'output',
    ];

    /**
     * Get the surat that owns the PengajuanSurat
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function surat(): BelongsTo
    {
        return $this->belongsTo(Surat::class, 'surat_id', 'id');
    }
}
