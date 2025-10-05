<div>
    <div class="flex items-start md:flex-row flex-col gap-4 md:h-[300px] h-auto">
        <div class="md:w-[350px] w-full h-full bg-blue-500 rounded-xl pt-4 flex justify-center">
            <img src="{{ asset('storage/' . $doctor->logo) }}" class="md:w-[250px] w-[300px] h-full object-cover"alt="">
        </div>
        <div style="left:calc(17% / 2)" class="py-6 md:static relative -top-20  md:bg-none backdrop-blur-lg bg-white/50  md:w-full w-10/12 px-8 border-1 border-slate-500 h-full rounded-xl">
            <h3 class="md:text-3xl text-2xl font-semibold text-slate-800">{{$doctor->user->full_name}}</h3>
            <p class="mt-2 mb-4">Speciality: <span class="font-semibold">{{$doctor->speciality->name}}</span></p>

            <span class="font-semibold text-sm block mb-2">About</span>
            <p class="text-sm text-gray-600 md:leading-7 leading-5 md:w-[600px] w-full">
                {{ $doctor->about }}
            </p>
        </div>
    </div>

    @auth('web')
        <div class="my-12 md:w-3/5 w-full mx-auto">
            <div class="flex items-center space-x-4 overflow-auto">
                @foreach ($doctor->workDays as $workDay)
                    <button 
                        wire:click="selectedDay({{ $workDay->id }})"
                        class="py-2 px-2 border-1 font-semibold text-xl cursor-pointer
                        rounded-xl w-fit hover:bg-blue-500 hover:border-blue-500
                        hover:text-white transition-colors duration-300
                        {{ $selectedDayId === $workDay->id ? 'bg-blue-500 border-blue-500 text-white' : 'border-gray-300 text-black' }}"
                        >{{$workDay->day_name}}</button>
                @endforeach
            </div>
            <div class="flex items-center space-x-4 my-4 overflow-auto">
                    @foreach ($availableHours as $hours)
                        <button 
                        wire:click="selectedHour({{ $hours->id }})" class="py-2 px-2 border-1 font-semibold text-xl
                        cursor-pointer rounded-xl w-fit hover:bg-blue-500 hover:border-blue-500
                        hover:text-white transition-colors duration-300 {{ $selectedHourId === $hours->id ? 'bg-blue-500 border-blue-500 text-white' : 'border-gray-300 text-black' }}"
                        >{{$hours->hour}}</button>
                    @endforeach
            </div>
            @if ($dayId != null && $hourId != null)
                <form action="/appointment" method="post">
                    @csrf
                    <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                    <input type="hidden" name="patient_id" value="{{ Auth::user()->patient->id }}">
                    <input type="hidden" name="day_id" value="{{ $dayId }}">
                    <input type="hidden" name="hour_id" value="{{ $hourId }}">
                    <button type="submit" class="text-white bg-blue-500 rounded-xl py-2 px-3 cursor-pointer hover:bg-blue-600 transition-colors duration-300">Booking appointment</button>
                </form>
            @endif
        </div>
    @endauth
    @guest
        <div class="p-4 md:mt-4 md:text-xl text-lg text-red-800 rounded-lg bg-red-50" role="alert">
            You need to login to make an appoinment.
            <a href="/patient-login" class="text-red-500 underline font-bold">Login</a>
        </div>
    @endguest

    <div class="mt-40 mx-auto">
        <div class="mb-8">
            <h3 class="font-semibold text-center mb-3 text-4xl">Related Doctors</h3>
            <p class="text-gray-500 text-center w-[400px] max-w-full mx-auto text-sm">
                Simply browse through our extensive list of trusted doctors.
            </p>
        </div>
        <div class="grid lg:grid-cols-4 md:grid-cols-3 grid-cols-2 gap-2">
            @foreach ($relatedDoctors as $relatedDoctor)
                <x-doctor-card href="/appointment/{{ $relatedDoctor->id }}" doctorName="{{ $relatedDoctor->user->full_name }}" speciality="{{ $relatedDoctor->speciality->name }}" imgLink="{{ asset('/storage/' . $relatedDoctor->logo)}}"></x-doctor-card>
            @endforeach             
        </div>
    </div>
</div>
