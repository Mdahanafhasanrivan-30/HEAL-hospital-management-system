<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'appointment_date',
        'appointment_time',
        'reason',
        'status',
        'patient_attended',
        'doctor_visited',
        'notes'
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'appointment_time' => 'datetime',
        'patient_attended' => 'boolean',
        'doctor_visited' => 'boolean',
    ];

    /**
     * Get the patient that owns the appointment.
     */
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    /**
     * Get the doctor that owns the appointment.
     */
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    /**
     * Get the patient's profile information.
     */
    public function patientProfile()
    {
        return $this->hasOneThrough(PatientProfile::class, User::class, 'id', 'user_id', 'patient_id', 'id');
    }

    /**
     * Get the doctor's profile information.
     */
    public function doctorProfile()
    {
        return $this->hasOneThrough(DoctorProfile::class, User::class, 'id', 'user_id', 'doctor_id', 'id');
    }

    /**
     * Determine if the appointment is upcoming.
     */
    public function isUpcoming()
    {
        return $this->appointment_date->isFuture() || 
               ($this->appointment_date->isToday() && $this->appointment_time->isFuture());
    }

    /**
     * Determine if the appointment is missed.
     */
    public function isMissed()
    {
        return ($this->appointment_date->isPast() || 
                ($this->appointment_date->isToday() && $this->appointment_time->isPast())) 
                && !$this->isCompleted();
    }

    /**
     * Determine if the appointment is completed.
     */
    public function isCompleted()
    {
        return $this->patient_attended && $this->doctor_visited;
    }

    /**
     * Get the appointment status.
     */
    public function getStatusAttribute()
    {
        if ($this->prescription) {
            return 'prescribed';
        } elseif ($this->isCompleted()) {
            return 'completed';
        } elseif ($this->isUpcoming()) {
            return 'upcoming';
        } else {
            return 'missed';
        }
    }

    /**
     * Get the appointment status color for UI.
     */
    public function getStatusColorAttribute()
    {
        switch ($this->status) {
            case 'completed':
                return 'green';
            case 'upcoming':
                return 'blue';
            case 'missed':
                return 'red';
            case 'prescribed':
                return 'purple';
            default:
                return 'gray';
        }
    }

    /**
     * Get the prescription for the appointment.
     */
    public function prescription()
    {
        return $this->hasOne(Prescription::class);
    }
}
