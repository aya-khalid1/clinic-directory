<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'doctors';

    /**
     * The attributes that are mass assignable.
     * Required for Lesson 8 (Eloquent ORM) and CRUD create/update operations.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'specialty',
        'clinic_name',
        'city',
        'phone',
        'working_days',
        'working_hours',
        'experience_years',
        'consultation_fee',
        'is_available',
        'bio',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'experience_years' => 'integer',
        'consultation_fee' => 'decimal:2',
        'is_available'     => 'boolean',
    ];
}