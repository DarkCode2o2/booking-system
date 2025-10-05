<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use ErrorException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class PatientSessionController extends Controller
{
    public function create() {
        return view('patient.login');
    } 


    public function store(Request $request) {

        $attributes = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', Password::min(6)]
        ]);

        
        if (! Auth::guard('web')->attempt($attributes)) {
            throw ValidationException::withMessages([
                'email' => 'Sorry, those credentials do not match.',
            ]);
        }

        $request->session()->regenerate();

        return redirect('/');
    }

    public function profile() {
        $user = Auth::user(); 

        return view('patient.profile', ['user' => $user]);
    }

    public function updateProfile(Request $request) {
        $user = Auth::user();
        
        $attributes = $request->validate([
            'full_name' => ['required', 'min:6'], 
            'gender' => ['required'], 
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', Password::min(6)],
            'logo' => ['nullable', File::types(['png', 'jpg', 'jpeg', 'webp'])], 
            'birth_date' => ['nullable', 'date', 'before:today', 'date_format:m/d/Y']
        ]);

        // Change date format
        if($attributes['birth_date'] != null) {
            $date = Carbon::createFromFormat('m/d/Y', $attributes['birth_date'])->toDateString();
        }else {
            $date = $user->patient->birth_date;
        }
        
        if($attributes['password'] == null) {
            $attributes['password'] = $user->password;
        }

        $user->update(Arr::except($attributes, ['gender','logo', 'birth_date']));


        if($request->hasFile('logo')) {

            if ($user->patient->logo && Storage::exists($user->patient->logo)) {
               Storage::delete($user->patient->logo);
            }

            $imgPath = $request->logo->store('patient_images');
            
        }else {
            $imgPath = $user->patient->logo;
        }

        $user->patient()->update([
            'gender' => $attributes['gender'],
            'logo' => $imgPath,
            'birth_date' => $date
        ]);

        return redirect('/my-profile')->with('success', 'Updated Successfully!');

    }

    public function destroy() {
        Auth::guard('web')->logout();

        return redirect('/');
    }
}
