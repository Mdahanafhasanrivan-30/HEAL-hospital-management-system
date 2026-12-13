<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NurseProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'designation',
        'department',
        'license_number',
        'specialization',
        'years_of_experience',
        'shift_preference',
        'certifications',
        'bio',
    ];

    /**
     * Get the user that owns the nurse profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
