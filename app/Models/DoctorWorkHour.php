<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorWorkHour extends Model
{
         protected $guarded = [];

     
    public function workDay() {
        return $this->belongsTo(DoctorWorkDay::class);
    }
}
