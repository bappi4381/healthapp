<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'branch_id',
        'appointment_date',
        'start_time',
        'end_time',
        'status',
        'appointment_type',
        'cancellation_reason',
        'rescheduled_from_id',
        'symptoms',
        'ai_prediction'
    ];

    protected $casts = [
        'appointment_date' => 'datetime',
    ];

    /**
     * Get the patient who made the appointment.
     */
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Get the doctor for the appointment.
     */
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * Get the branch where the appointment is scheduled.
     */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Get the prescription associated with the appointment.
     */
    public function prescription()
    {
        return $this->hasOne(Prescription::class);
    }
}
