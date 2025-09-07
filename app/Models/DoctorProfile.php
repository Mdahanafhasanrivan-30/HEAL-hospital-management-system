<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'designation',
        'department',
        'specialization',
        'visiting_fee',
        'checkup_time',
        'license_number',
        'years_of_experience',
        'consultation_fee',
        'qualifications',
        'bio',
        'available_days',
        'available_hours',
    ];

    protected $casts = [
        'visiting_fee' => 'decimal:2',
        'consultation_fee' => 'decimal:2',
        'years_of_experience' => 'integer',
    ];

    /**
     * Get the user that owns the doctor profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
