<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\DoctorWorkDay;
use App\Models\DoctorWorkHour;
use App\Models\Speciality;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rules\Unique;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doctors = Doctor::with(['speciality', 'user'])->latest()->paginate(7);
        return view('admin.doctors.index', compact('doctors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $specialities = Speciality::all();

        return view('admin.doctors.create', ['specialities' => $specialities]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'full_name' => ['required'], 
            'email' => ['required', 'email', 'unique:users,email'], 
            'password' => ['required', Password::min(6)], 
            'speciality_id' => ['required'], 
            'about' => ['required', 'min:100'],
            'clinic_number' => ['required'], 
            'role' => ['required'],
            'logo' => ['required', File::types(['png', 'jpg', 'jpeg', 'webp'])]
        ]);


        $user = User::create(Arr::except($credentials, ['speciality_id', 'clinic_number', 'logo', 'about']));


        $imgPath = $request->logo->store('doctor_images');

        $user->doctor()->create([
            'speciality_id' => $credentials['speciality_id'], 
            'clinic_number' => $credentials['clinic_number'], 
            'logo' => $imgPath, 
            'about' => $credentials['about']
        ]);

        $days = ['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu'];

        foreach ($days as $day) {
                $workDay = DoctorWorkDay::firstOrCreate([
                    'doctor_id' => $user->doctor->id,
                    'day_name' => $day,
                ]);
                $workHours = [
                    '08:00.AM.',
                    '09:00.AM.',
                    '10:00.AM.',
                    '12:00.PM.',
                    '1:00.PM.',
                    '2:00.PM.',
                    '3:00.PM.',
                    '4:00.PM.',
                    '5:00.PM.',
                    '6:00.PM.',
                    '7:00.PM.',
                    '9:00.PM.',
                    '10:00.PM.',
                    '11:00.PM.',
                ];
                // هنا نضيف ساعات افتراضية
                foreach ($workHours as $hour) {
                    DoctorWorkHour::firstOrCreate([
                        'day_id' => $workDay->id,
                        'hour'   => $hour,
                    ]);
                }
            }
        
        return redirect('/doctors/create')->with('success', 'Doctor Added Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Doctor $doctor)
    {
        $specialities = Speciality::all();

        return view('admin.doctors.show', compact('doctor', 'specialities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Doctor $doctor)
    {

        $credentials = $request->validate([
            'full_name' => ['required'], 
            'email' => ['required', 'email', Rule::unique('users')->ignore($doctor->user->id)], 
            'password' => ['nullable', Password::min(6)], 
            'speciality_id' => ['required'], 
            'clinic_number' => ['required'], 
            'role' => ['required'],
            'logo' => ['nullable', File::types(['png', 'jpg', 'jpeg', 'webp'])]
        ]);



        if($request->password == null) {
            $credentials['password'] = $doctor->user->password;
        }


        if($request->hasFile('logo')) {
            
            if ($doctor->logo && Storage::exists($doctor->logo)) {
               Storage::delete($doctor->logo);
            }

            $imgPath = $request->logo->store('doctor_images');
            
        }else {
            $imgPath = $doctor->logo;
        }


        $doctor->user->update(Arr::except($credentials, ['speciality_id', 'clinic_number', 'logo']));


        $doctor->update([
            'speciality_id' => $credentials['speciality_id'], 
            'clinic_number' => $credentials['clinic_number'], 
            'logo' => $imgPath
        ]);
        
        return redirect("/doctors/$doctor->id")->with('success', 'Doctor Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Doctor $doctor)
    {
        if ($doctor->logo && Storage::exists($doctor->logo)) {
            Storage::delete($doctor->logo);
        }

        $doctor->user->delete();

        return redirect('/doctors');
    }
}
