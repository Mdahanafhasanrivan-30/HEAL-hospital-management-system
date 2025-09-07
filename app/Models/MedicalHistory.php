<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'chief_complaint',
        'present_illness',
        'past_medical_history',
        'past_surgical_history',
        'family_medical_history',
        'social_history',
        'allergies',
        'current_medications',
        'immunization_history',
        'review_of_systems',
        'uploaded_file_path',
        'uploaded_file_name',
        'last_updated_by_patient'
    ];

    protected $casts = [
        'last_updated_by_patient' => 'datetime'
    ];

    /**
     * Get the patient that owns the medical history.
     */
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    /**
     * Check if medical history has any content.
     */
    public function hasContent()
    {
        return !empty($this->chief_complaint) || 
               !empty($this->present_illness) || 
               !empty($this->past_medical_history) || 
               !empty($this->past_surgical_history) || 
               !empty($this->family_medical_history) || 
               !empty($this->social_history) || 
               !empty($this->allergies) || 
               !empty($this->current_medications) || 
               !empty($this->immunization_history) || 
               !empty($this->review_of_systems) || 
               !empty($this->uploaded_file_path);
    }

    /**
     * Get the file URL if exists.
     */
    public function getFileUrlAttribute()
    {
        if ($this->uploaded_file_path) {
            return asset('storage/' . $this->uploaded_file_path);
        }
        return null;
    }
}
