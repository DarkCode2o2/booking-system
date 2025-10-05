<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorWorkDay extends Model
{
    /** @use HasFactory<\Database\Factories\work_daysFactory> */
    use HasFactory;

    protected $guarded = [];

    public function doctor() {
        return $this->belongsTo(Doctor::class);
    }

    public function workHours() {
        return $this->hasMany(DoctorWorkHour::class, 'day_id');
    }
}
