<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Represents a Class 10 subject.
 */
class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'max_marks',
        'passing_marks',
        'is_active',
    ];

    protected $casts = [
        'max_marks' => 'integer',
        'passing_marks' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Get all marks recorded for this subject.
     */
    public function marks(): HasMany
    {
        return $this->hasMany(Mark::class);
    }
}
