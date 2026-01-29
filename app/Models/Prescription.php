<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $fillable = [
        'appointment_id',
        'diagnosis',
        'medicines',
        'instructions',
        'pdf_path'
    ];

    protected $casts = [
        'medicines' => 'array'
    ];

    /**
     * Get the appointment associated with the prescription.
     */
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
