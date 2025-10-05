<?php

namespace App\Http\Controllers\doctor;

use App\Enums\AppointmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class DoctorDashboardController extends Controller
{
    public function dashboard() {
        $appointments = Appointment::with(['doctor', 'patient', 'workDay', 'workHour'])->get();
        $appointmentsCount = Appointment::where('status', '=', 'confirmed')->orWhere('status', 'pending')->Count();

        return view('doctor.dashboard', ['appointments' => $appointments, 'count' => $appointmentsCount]);
    }

    public function appointment() {
        $appointments = Appointment::with(['doctor', 'patient', 'workDay', 'workHour'])->get();

        return view('doctor.appointments', compact('appointments'));
    }

    public function updateAppointment(Request $request) {
        $appointment = Appointment::findOrFail($request->appointment_id);
        $message = '';
        if($request->checker == 1) {
            $appointment->status = AppointmentStatus::Confirmed->value;
            $message = 'Confirmed Successfully!';
        }elseif($request->checker == 2) {
            $appointment->status = AppointmentStatus::Compeleted->value;
            $message = 'Compeleted Successfully!';
        }else {
            $appointment->status = AppointmentStatus::Cancelled->value;
            $message = 'Cancelled Successfully!';
        }
        
        $appointment->save();

        return redirect()->back()->with('success', $message);
    }

    public function profile() {

        $user = Auth::user();

        return view('doctor.profile', compact('user'));
    }

    public function update(Request $request) {
        $user = Auth::user();

        $credentials = $request->validate([
            'full_name' => ['required'], 
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', Password::min(6)], 
        ]);

        $credentials['status'] = isset($request->status) ? 1 : 0;
        
        if (empty($credentials['password'])) {
            unset($credentials['password']);
        } else {
            $credentials['password'] = Hash::make($credentials['password']);
        }
        
        $user->update(Arr::except($credentials, 'status'));

        $user->doctor->update(['status' => $credentials['status']]);

        return redirect("/doctor/profile")->with('success', 'Updated Successfully!');
    }

    public function destroy() {
        Auth::logout();
        return redirect('/doctor-login');
    }
}
