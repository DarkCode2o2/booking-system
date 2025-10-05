<?php

namespace App\Http\Controllers\admin;

use App\Enums\AppointmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Speciality;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard() {
        $patients = Patient::count();
        $doctors = Doctor::count();
        $specialities = Speciality::count();
        $appointmentsCount = Appointment::count();

        $appointments = Appointment::with(['doctor', 'patient', 'workDay', 'workHour'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('patients', 'doctors', 'specialities', 'appointmentsCount', 'appointments'));
    }

    public function allAppointments() {
        $appointments = Appointment::with(['doctor', 'patient', 'workDay', 'workHour'])->get();

        return view('admin.appointments', compact('appointments'));
    }

    public function deleteAppointment(Request $request) {
        Appointment::findOrFail($request->appointment_id)->delete();

        return redirect()->back();
    }

    public function logout() {
        Auth::logout();

        return redirect('/admin-login');
    }
}
