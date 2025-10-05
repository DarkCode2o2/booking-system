<?php

namespace App\Models;

use App\Enums\DoctorStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class Doctor extends Authenticatable
{
    use Notifiable;
    /** @use HasFactory<\Database\Factories\DoctorFactory> */
    use HasFactory;

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function speciality() {
        return $this->belongsTo(Speciality::class);
    }

    public function workDays() {
        return $this->hasMany(DoctorWorkDay::class);
    }

    public function appointments() {
        return $this->hasMany(Appointment::class);
    }
}
