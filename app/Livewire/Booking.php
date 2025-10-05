<?php

namespace App\Livewire;

use App\Models\Doctor;
use App\Models\DoctorWorkDay;
use App\Models\DoctorWorkHour;
use Livewire\Component;

class Booking extends Component
{
    public $doctor;
    public $relatedDoctors;
    public $selectedDayId ;
    public $selectedHourId;
    public $elements = [];

    public $availableHours = [];

    public function mount($id) {
        $this->doctor = Doctor::findorfail($id);

        $this->relatedDoctors = Doctor::with('user')->where('speciality_id', '=', $this->doctor->speciality_id)
        ->where('id', '!=', $id)->get();
    }


    public function selectedDay($dayId) {
        $this->selectedDayId = $dayId;
        $workDays = DoctorWorkDay::findOrFail($dayId);

        // Example: fetch related hours for this day
        $this->availableHours = $workDays
            ->workHours()
            ->where('day_id', $dayId)->where('status', 1)->get();
    }

    public function selectedHour($hourId) {
        $this->selectedHourId = $hourId;

    }

    public function render()
    {
        return view('livewire.booking', ['dayId' => $this->selectedDayId, 'hourId' => $this->selectedHourId ]);
    }
}
