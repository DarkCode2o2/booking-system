<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Rules\Password;

class RegisteredPatientController extends Controller
{
    

    public function create() {
        return view('patient.register');
    } 


    public function store(Request $request) {
        $attributes = $request->validate([
            'full_name' => ['required', 'min:6'], 
            'gender' => ['required'], 
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', Password::min(6)],
            'logo' => ['nullable', File::types(['png', 'jpg', 'jpeg', 'webp'])], 
            'birth_date' => ['required', 'date', 'before:today', 'date_format:m/d/Y']
        ]);

        // Change date format
        $date = Carbon::createFromFormat('m/d/Y', $attributes['birth_date'])->toDateString();

        $user = User::create(Arr::except($attributes, ['gender','logo', 'birth_date']));

        if($attributes['logo'] != null) {

            $imgPath = $request->logo->store('patient_images');
            
        }else {
            $imgPath = 'default_images/noImage-icon.avif';
        }

        $user->patient()->create([
            'gender' => $attributes['gender'],
            'logo' => $imgPath,
            'birth_date' => $date
        ]);

        Auth::login($user);

        return redirect('/');
    }
    
}
