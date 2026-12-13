<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'address',
        'disease',
        'disease_duration',
        'blood_group',
        'description',
        'emergency_contact',
        'emergency_phone',
        'allergies',
        'medical_history',
        'current_medications',
        'insurance_provider',
        'insurance_number',
    ];

    /**
     * Get the user that owns the patient profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
