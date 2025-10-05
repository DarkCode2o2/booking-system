<x-layout>
    <h3 class="font-bold mb-6 text-gray-600">Browse through the doctors specialist.</h3>
    <div class="flex justify-between md:flex-row flex-col md:gap-0 gap-4">
        <div class="md:w-[200px] w-full mr-3">
            <button onclick="filterBtn()" id="filter-btn" class="inline-flex mb-2 md:hidden cursor-pointer hover:bg-blue-500 w-fit justify-center bg-blue-400 gap-x-1.5 rounded-md  px-3 py-2 text-sm font-semibold text-white inset-ring-1 inset-ring-white/5">
                Filter
            </button>
            <ul class="space-y-6 w-full relative md:inline-block hidden" id="special-list">
                <li>
                    <x-speciality-button href="/all-doctors" :active="request()->is('all-doctors')">All</x-speciality-button>
                </li>
                @foreach ($specialities as $speciality)
                    <li>
                        @if (count($speciality->doctor) == 0)
                            <button disabled class="py-2 select-none  px-4 block w-full text-sm border border-gray-400 bg-gray-200 rounded-lg text-gray-400">{{$speciality->name}}</button>
                        @else 
                            <x-speciality-button href="/all-doctors/{{ $speciality->name }}" :active="request()->is('all-doctors/'. $speciality->name)">{{$speciality->name}}</x-speciality-button>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="grid mb-15 gap-3 lg:grid-cols-3 h-fit sm:grid-cols-2 grid-cols-1 space-x-2 w-full mx-auto">
            @foreach ($doctors as $doctor)
                <x-doctor-card href="/appointment/{{ $doctor->id }}" doctorName="{{ $doctor->user->full_name }}" speciality="{{ $doctor->speciality->name }}" imgLink="{{ asset('/storage/' . $doctor->logo)}}"></x-doctor-card>
            @endforeach
        </div>
    </div>
</x-layout>