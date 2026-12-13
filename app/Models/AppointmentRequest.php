<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class AppointmentRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'preferred_date',
        'preferred_time',
        'reason',
        'status',
        'admin_notes',
        'approved_by',
        'approved_at',
        'processed_by',
        'rejected_at'
    ];

    protected $casts = [
        'preferred_date' => 'date',
        'preferred_time' => 'datetime',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    /**
     * Get the patient that owns the appointment request.
     */
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    /**
     * Get the doctor requested for the appointment.
     */
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    /**
     * Get the admin who approved the request.
     */
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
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
     * Scope for pending requests
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for approved requests
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope for rejected requests
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Get the status color for UI.
     */
    public function getStatusColorAttribute()
    {
        switch ($this->status) {
            case 'approved':
                return 'green';
            case 'pending':
                return 'yellow';
            case 'rejected':
                return 'red';
            default:
                return 'gray';
        }
    }
}
