<?php

use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\auth\SessionController;
use App\Http\Controllers\admin\DoctorController;
use App\Http\Controllers\admin\PatientController;
use App\Http\Controllers\admin\SpecialityController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\doctor\DoctorDashboardController;
use App\Http\Controllers\PatientSessionController;
use App\Http\Controllers\RegisteredPatientController;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Speciality;
use App\Models\User;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    $doctors = Doctor::with('speciality', 'user')->where('status', '=', 1)->latest()->take(4)->get();
    $specialities = Speciality::all();
    return view('home', compact('doctors', 'specialities'));
});


// Admin Section 
Route::get('/admin-login', [SessionController::class, 'adminCreate']);
Route::post('/admin-login', [SessionController::class, 'adminStore']);

Route::get('/doctor-login', [SessionController::class, 'doctorCreate']);
Route::post('/doctor-login', [SessionController::class, 'doctorStore']);

Route::get('/all-doctors', function () {
    $doctors = Doctor::with('speciality', 'user')->where('status', '=', 1)->get();
    $specialities = Speciality::all();
    return view('all-doctors', compact('doctors', 'specialities'));
});

Route::get('/all-doctors/{slug}', [AppointmentController::class, 'specialityDoctor']);

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::middleware('guest')->group(function() {
    Route::get('/register', [RegisteredPatientController::class, 'create']);
    Route::post('/register', [RegisteredPatientController::class, 'store']);

    Route::get('/patient-login', [PatientSessionController::class, 'create']);
    Route::post('/patient-login', [PatientSessionController::class, 'store']);

});

Route::middleware('auth:web')->group(function() {
    Route::get('/my-profile', [PatientSessionController::class, 'profile']);
    Route::patch('/my-profile', [PatientSessionController::class, 'updateProfile']);
    Route::delete('/logout', [PatientSessionController::class, 'destroy']);
    Route::get('/my-appointments', [AppointmentController::class, 'myAppointment']);
    
    Route::post('/my-appointments', [AppointmentController::class, 'updateAppointment']);

    Route::post('/appointment', [AppointmentController::class, 'booking']);
});

Route::get('/appointment/{doctor}', [AppointmentController::class, 'index']);

// Admin 
Route::middleware('auth:admin')->group(function() {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/admin/appointments', [AdminController::class, 'allAppointments']);

    Route::delete('/admin/appointments', [AdminController::class, 'deleteAppointment']);

    Route::delete('/admin/logout', [AdminController::class, 'logout']);

    // Doctor Crud 
    Route::resource('doctors', DoctorController::class);

    // Patients Crud
    Route::resource('patients', PatientController::class);
    
    // Speciality Crud 
    Route::resource('specialities', SpecialityController::class);
});

// Doctor 
Route::middleware('auth:doctor')->group(function() {
    Route::get('/doctor/dashboard', [DoctorDashboardController::class, 'dashboard']);
    Route::get('/doctor/appointments', [DoctorDashboardController::class, 'appointment']);
    Route::patch('/doctor/appointments', [DoctorDashboardController::class, 'updateAppointment']);
    Route::get('/doctor/profile', [DoctorDashboardController::class, 'profile']);
    Route::patch('/doctor/profile', [DoctorDashboardController::class, 'update']);
    Route::delete('/doctor/logout', [DoctorDashboardController::class, 'destroy']);

});