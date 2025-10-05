<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Speciality extends Model
{

    protected $guarded = [];


    public function doctor() {
        return $this->hasMany(Doctor::class);
    }
}
