<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorCustomSchedule extends Model
{
    protected $fillable = [
        'doctor_id',
        'branch_id',
        'date',
        'start_time',
        'end_time',
        'slot_duration',
        'type'
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
