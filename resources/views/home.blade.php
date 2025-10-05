<x-layout>
    <x-flash-message/>
    <div class="bg-blue-400 rounded gap-5 mt-8 md:px-10 px-5 md:pt-8 py-8 md:py-0 flex md:flex-row flex-col-reverse justify-between items-center">
        <div class="max-w-full">
            <h3 class="md:text-4xl text-2xl mb-2 text-white font-boldleading-12">Book Appointment With Trusted Doctors</h3>
            <p class="text-gray-200 mb-8 md:text-base text-sm md:w-auto w-[500px] max-w-full">Simply browse through our extensive list of trusted doctors, schedule your appointment hassle-free.</p>
            <a href="#specialities" class="bg-white space-x-2 flex w-fit items-center rounded-xl text-gray-500 shadow-gray-500 shadow-lg py-2 md:px-5 px-2 hover:bg-white/90 transition-colors duration-300">
                <p class="md:text-base text-sm">
                    Book appointment
                </p>
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="mt-[3px]" viewBox="0 0 72 72"><path fill="#6B7280" d="M49.212 51.534L67 35.036L49.212 18.538l-3.789 4.076l10.396 9.641H5v5.562h50.819l-10.396 9.642z"/><path fill="none" stroke="#6B7280" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-width="2" d="M49.212 51.534L67 35.036L49.212 18.538l-3.789 4.076l10.396 9.641H5v5.562h50.819l-10.396 9.642z"/></svg>
            </a>
        </div>
        <div>
            <img src="{{ asset('images/hero_img.png') }}" class="md:w-auto w-100" alt="">
        </div>
    </div>

    <div id="specialities" class="my-40 scroll-mt-32 w-10/12 mx-auto">
        <div class="mb-8">
            <h3 class="font-semibold text-center mb-3 text-4xl">Find by Speciality</h3>
            <p class="text-gray-500 text-center w-[400px] max-w-full mx-auto text-sm">
                Simply browse through our extensive list of trusted doctors,
                 schedule your appointment hassle-free.
            </p>
        </div>
        <div class="grid md:grid-cols-6 text-center grid-cols-3 gap-2 w-full mx-auto">
            @foreach ($specialities as $speciality)
                <x-speciality-card href="/all-doctors/{{ $speciality->name }}" imgLink="{{ asset('storage/'. $speciality->logo) }}">{{$speciality->name}}</x-speciality-card>
                
            @endforeach
        </div>
    </div>

    <div class="mb-40 mx-auto">
        <div class="mb-8">
            <h3 class="font-semibold text-center mb-3 text-4xl">Top Doctors to Book</h3>
            <p class="text-gray-500 text-center w-[400px] max-w-full mx-auto text-sm">
                Simply browse through our extensive list of trusted doctors.
            </p>
        </div>
        <div class="grid mb-15 gap-5 lg:grid-cols-4 md:grid-cols-3 grid-cols-2 space-x-2 w-full mx-auto">
            @foreach ($doctors as $doctor)
                <x-doctor-card href="/appointment/{{ $doctor->id }}" doctorName="{{ $doctor->user->full_name }}" speciality="{{ $doctor->speciality->name }}" imgLink="{{ asset('storage/'. $doctor->logo) }}"></x-doctor-card>
            @endforeach
        </div>
        <div class="text-center">
            <x-button href="/all-doctors" class="text-xl">More</x-button>
        </div>
    </div>
</x-layout>