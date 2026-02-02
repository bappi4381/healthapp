<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorBreak extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'day_of_week',
        'break_start',
        'break_end',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
