<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'specialization',
        'qualification',
        'experience_years',
        'consultation_fee',
        'max_daily_appointments',
        'is_suspended',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function branches()
    {
        return $this->belongsToMany(Branch::class, 'branch_doctor');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function schedules()
    {
        return $this->hasMany(DoctorSchedule::class);
    }

    public function breaks()
    {
        return $this->hasMany(DoctorBreak::class);
    }

    public function leaves()
    {
        return $this->hasMany(DoctorLeave::class);
    }

    public function customSchedules()
    {
        return $this->hasMany(DoctorCustomSchedule::class);
    }
}
