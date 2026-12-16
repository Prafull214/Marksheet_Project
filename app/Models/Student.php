<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Represents a Class 10 student in the marksheet system.
 */
class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'roll_number',
        'name',
        'father_name',
        'mother_name',
        'dob',
        'gender',
        'class_name',
        'section',
        'status',
    ];

    protected $casts = [
        'dob' => 'date',
    ];

    /**
     * Get all mark entries belonging to this student.
     */
    public function marks(): HasMany
    {
        return $this->hasMany(Mark::class);
    }
}
