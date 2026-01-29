<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'phone',
        'is_active',
    ];

    public function doctors()
    {
        return $this->belongsToMany(Doctor::class, 'branch_doctor');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
