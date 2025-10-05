<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Speciality;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class SpecialityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $specialities = Speciality::with(['doctor'])->latest()->paginate(7);

        return view('admin.specialities.index', compact('specialities'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.specialities.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'name' => ['required', 'unique:specialities,name'],
            'logo' => ['required', File::types(['png', 'jpg', 'jpeg', 'webp', 'svg'])]
        ]);

        $imgPath = $request->logo->store('specialities_images');

        
        Speciality::create([
            'name' => $credentials['name'], 
            'logo' => $imgPath
        ]);


        return redirect()->back()->with('success', 'Speciality Added Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Speciality $speciality)
    {
        return view('admin.specialities.show', compact('speciality'));

    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Speciality $speciality)
    {
         $credentials = $request->validate([
            'name' => ['required', Rule::unique('specialities')->ignore($speciality->id)],
            'logo' => ['nullable', File::types(['png', 'jpg', 'jpeg', 'webp', 'svg'])]

        ]);

        if($request->hasFile('logo')) {
    
            if ($speciality->logo && Storage::exists($speciality->logo)) {
                Storage::delete($speciality->logo);
            }

            $imgPath = $request->logo->store('specialities_images');
            
        }else {
            $imgPath = $speciality->logo;
        }

        $speciality->update([
            'name' => $credentials['name'], 
            'logo' => $imgPath
        ]);

        return redirect("/specialities/$speciality->id")->with('success', 'Speciality Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Speciality $speciality)
    {
        if ($speciality->logo && Storage::exists($speciality->logo)) {
            Storage::delete($speciality->logo);
        }

        $speciality->delete();

        return redirect('/specialities')->with('success', 'Speciality Deleted Successfully!');;
    }
}
