@extends('doctor.layouts.app')

@php
    use App\Enums\AppointmentStatus;
@endphp

@section('content')
   
<x-dashboard-title>My appointments</x-dashboard-title>
    @if (count($appointments)) 
        <x-flash-message :top="40"/>
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 ">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            #
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Patient
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Department
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Age
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Date & Time
                        </th>
                        <th scope="col" class="px-6 py-3 text-center">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3 text-center">
                            
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($appointments as $appointment)
                        <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                {{ $loop->iteration }}
                            </th>
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                {{ $appointment->patient->user->full_name }}
                            </th>
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                {{ $appointment->doctor->clinic_number }}
                            </th>
                            <td class="px-6 py-4">
                                {{\Illuminate\Support\Carbon::parse($appointment->patient->birth_date)->age}}
                            </td>
                            <td class="px-6 py-4">
                                {{ $appointment->workDay->day_name . ', ' . $appointment->workHour->hour}}
                            </td>
                            <td class="px-6 py-4 hover:text-gray-900 text-center">
                                @if ($appointment->status == AppointmentStatus::Confirmed->value)
                                    <p class="font-medium text-orange-500">Confirmed</p>
                                @elseif($appointment->status == AppointmentStatus::Pending->value)
                                    <p class="font-medium text-blue-500">Pending</p>
                                @elseif($appointment->status == AppointmentStatus::Compeleted->value)
                                    <p class="font-medium text-green-500">Compeleted</p>
                                @else
                                    <p class="font-medium text-red-500">Cancelled</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right flex gap-2">
                                @if ($appointment->status == AppointmentStatus::Pending->value)
                                    <form action="/doctor/appointments" method="post">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                                        <input type="hidden" name="checker" value="0">
                                        <button type="submit" title="Cancel" class="bg-red-100 hover:bg-red-200 transition-colors duartion-300 rounded-full p-2 cursor-pointer">
                                            <svg class="w-[20px] h-[20px] text-red-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/>
                                            </svg>
                                        </button>
                                    </form>
                                     <form action="/doctor/appointments" method="post">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                                        <input type="hidden" name="checker" value="1">
                                        <button type="submit" title="Confirm" class="bg-green-100 hover:bg-green-200 transition-colors duartion-300 rounded-full p-2 cursor-pointer">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 376 384"><path fill="#34D399" d="M119 282L346 55l29 30l-256 256L0 222l30-30z"/></svg>
                                        </button>
                                    </form>
                                @elseif($appointment->status == AppointmentStatus::Confirmed->value) 
                                    <form action="/doctor/appointments" method="post">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                                        <input type="hidden" name="checker" value="0">
                                        <button type="submit" title="Cancel" class="bg-red-100 hover:bg-red-200 transition-colors duartion-300 rounded-full p-2 cursor-pointer">
                                            <svg class="w-[20px] h-[20px] text-red-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/>
                                            </svg>
                                        </button>
                                    </form>
                                     <form action="/doctor/appointments" method="post">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                                        <input type="hidden" name="checker" value="2">
                                        <button type="submit" title="Compelete" class="bg-green-100 hover:bg-green-200 transition-colors duartion-300 rounded-full p-2 cursor-pointer">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 376 384"><path fill="#34D399" d="M119 282L346 55l29 30l-256 256L0 222l30-30z"/></svg>
                                        </button>
                                    </form>
                                @endif
                            </td>                 
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else 
        <div class="p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-100" role="alert">
            <span class="font-medium">Info alert!</span> There are no appointments yet....
        </div>
    @endif
@endsection