<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The profile edit forms and controllers save more fields than the original
 * profile tables had, which made profile updates fail (doctor) or silently
 * drop data (patient, nurse, staff). This adds the missing columns only;
 * existing columns are left as they are.
 */
return new class extends Migration
{
    private array $columns = [
        'doctor_profiles' => [
            'license_number' => 'string',
            'years_of_experience' => 'integer',
            'consultation_fee' => 'decimal',
            'qualifications' => 'text',
            'bio' => 'text',
            'available_days' => 'string',
            'available_hours' => 'string',
        ],
        'patient_profiles' => [
            'emergency_contact' => 'string',
            'emergency_phone' => 'string',
            'allergies' => 'text',
            'medical_history' => 'text',
            'current_medications' => 'text',
            'insurance_provider' => 'string',
            'insurance_number' => 'string',
        ],
        'staff_profiles' => [
            'employee_id' => 'string',
            'department' => 'string',
            'position' => 'string',
            'hire_date' => 'date',
            'salary' => 'decimal',
            'shift_hours' => 'string',
            'work_schedule' => 'string',
            'skills' => 'text',
            'bio' => 'text',
        ],
    ];

    public function up(): void
    {
        foreach ($this->columns as $table => $columns) {
            Schema::table($table, function (Blueprint $blueprint) use ($table, $columns) {
                foreach ($columns as $name => $type) {
                    if (Schema::hasColumn($table, $name)) {
                        continue;
                    }
                    $column = $type === 'decimal'
                        ? $blueprint->decimal($name, 10, 2)
                        : $blueprint->{$type}($name);
                    $column->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        foreach ($this->columns as $table => $columns) {
            Schema::table($table, function (Blueprint $blueprint) use ($table, $columns) {
                foreach (array_keys($columns) as $name) {
                    if (Schema::hasColumn($table, $name)) {
                        $blueprint->dropColumn($name);
                    }
                }
            });
        }
    }
};
