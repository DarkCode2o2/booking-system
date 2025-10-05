<?php

namespace App\Http\Controllers;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorWorkHour;
use App\Models\Speciality;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Doctor $doctor) {

        return view('appointments.index', compact('doctor'));
    }

    public function booking(Request $request) {
        $booking = $request->validate([
            'doctor_id' => ['required', 'integer'],
            'patient_id' => ['required', 'integer'],
            'day_id' => ['required', 'integer'],
            'hour_id' => ['required', 'integer'],
        ]);

        $workHour = DoctorWorkHour::findOrFail($request->hour_id); 

        $workHour->status = 0; 
        $workHour->save();

        Appointment::create($booking);

        return redirect('/')->with('success', 'Appointment Booked Successfully!');
    }

    public function myAppointment() {
        $appointments = Appointment::with(['doctor', 'patient', 'workDay', 'workHour'])->get();

        return view('appointments.my-appointments', compact('appointments',));
    }

    public function specialityDoctor($slug) {
        $name = ucfirst(htmlspecialchars($slug)); 

        $speciality = Speciality::with(['doctor' => function($query) {
            $query->where('status', '=', 1);
        }])->where('name', '=', $name)->first();

        if($speciality == null || count($speciality->doctor) == 0) {
            abort(404);
        }

        $specialities = Speciality::all();


        return view('specialityDoctor', compact('speciality', 'specialities'));
    }

    public function updateAppointment(Request $request) {
        $appointment = Appointment::findOrFail($request->appointment_id);
        $appointment->status = AppointmentStatus::Cancelled->value;
        $appointment->save();

        return redirect()->back();
    }
}
