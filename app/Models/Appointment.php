<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    /** @use HasFactory<\Database\Factories\AppointmentFactory> */
    use HasFactory;

    protected $fillable = [
        'doctor_id', 
        'patient_id', 
        'day_id', 
        'hour_id',
        'status'
    ];

    public function doctor() {
        return $this->belongsTo(Doctor::class);
    }

    public function patient() {
        return $this->belongsTo(Patient::class);
    }
    public function workDay() {
        return $this->belongsTo(DoctorWorkDay::class, 'day_id');
    }
    public function workHour() {
        return $this->belongsTo(DoctorWorkHour::class, 'hour_id');
    }
}
