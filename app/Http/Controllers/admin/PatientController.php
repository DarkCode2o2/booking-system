<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
// use Carbon\Carbon;
use Illuminate\Http\Request;
// use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index()
    {
        $patients = Patient::with('user')->paginate(7);
        return view('admin.patients.index', compact('patients'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patient $patient)
    {
        if ($patient->logo && Storage::exists($patient->logo)) {
            Storage::delete($patient->logo);
        }

        $patient->user->delete();

        return redirect('/patients')->with('success', 'Patient Deleted Successfully!');
    }
}
