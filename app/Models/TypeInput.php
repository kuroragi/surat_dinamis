<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeInput extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    /**
     * Get all of the attribute for the TypeInput
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */

    /**
     * Get all of the comments for the TypeInput
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
}
