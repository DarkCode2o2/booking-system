@extends('admin.layouts.app')


@section('content')
    <div class="flex justify-between items-center mb-10 mt-5">
        <x-dashboard-title>all doctors</x-dashboard-title>
        <x-button href="/doctors/create">Add Doctor</x-button>
    </div>
    @if (count($doctors))
        
        <div class="grid mb-2 gap-3 lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-2 grid-cols-1 space-x-2 w-full mx-auto">
            @foreach ($doctors as $doctor)
                <x-doctor-card href="doctors/{{ $doctor->id }}" doctorName="{{$doctor->user->full_name}}" speciality="{{$doctor->speciality->name }}" imgLink="{{ asset('storage/'. $doctor->logo) }}"></x-doctor-card>
            @endforeach
        </div>
        <div class="my-4">
            {{ $doctors->links() }}
        </div>
    @else
        <div class="p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-100" role="alert">
            <span class="font-medium">Info alert!</span> There are no doctors yet....
        </div>
    @endif


@endsection