<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Surat extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'icon'];

    /**
     * Get all of the comments for the Surat
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function attribute(): HasMany
    {
        return $this->hasMany(Attribute::class, 'surat_id', 'id');
    }
}
