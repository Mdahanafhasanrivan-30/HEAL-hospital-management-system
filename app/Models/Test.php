<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Test extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'appointment_id',
        'test_name',
        'test_description',
        'status',
        'patient_confirmation',
        'patient_notes',
        'report_file_path',
        'report_file_name',
        'test_date',
        'completed_at',
        'staff_id'
    ];

    protected $casts = [
        'test_date' => 'datetime',
        'completed_at' => 'datetime',
    ];

    // Relationships
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    // Helper methods
    public function getStatusBadgeColorAttribute()
    {
        return match($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'confirmed' => 'bg-blue-100 text-blue-800',
            'ongoing' => 'bg-orange-100 text-orange-800',
            'completed' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    public function getPatientConfirmationBadgeColorAttribute()
    {
        return match($this->patient_confirmation) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'confirmed' => 'bg-green-100 text-green-800',
            'declined' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    public function getReportUrlAttribute()
    {
        if ($this->report_file_path && Storage::disk('public')->exists($this->report_file_path)) {
            return Storage::disk('public')->url($this->report_file_path);
        }
        return null;
    }

    public function hasReport()
    {
        return !empty($this->report_file_path) && Storage::disk('public')->exists($this->report_file_path);
    }

    public function canBeConfirmedByPatient()
    {
        return $this->status === 'pending' && $this->patient_confirmation === 'pending';
    }

    public function canBeStartedByStaff()
    {
        return $this->status === 'confirmed' && $this->patient_confirmation === 'confirmed';
    }

    public function canBeCompletedByStaff()
    {
        return $this->status === 'ongoing';
    }
}
