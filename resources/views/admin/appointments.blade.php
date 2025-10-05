@extends('admin.layouts.app')

@php
    use App\Enums\AppointmentStatus;
@endphp

@section('content')
   
<x-dashboard-title>all appointments</x-dashboard-title>
    @if (count($appointments)) 
        <x-flash-message/>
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
                            Clinic Number
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Date & Time
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Doctor
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3">
                            <span class="sr-only"></span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    
                    @foreach ($appointments as $appointment)
                        <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                {{ $loop->iteration }}
                            </th>
                            <th scope="row" class="px-6 py-4 font-medium hover:text-gray-900 whitespace-nowrap">
                                <a href="/patients" class="underline">{{ $appointment->patient->user->full_name }}</a>
                            </th>
                            <th scope="row" class="px-6 py-4  font-medium text-gray-900 whitespace-nowrap">
                                {{ $appointment->doctor->clinic_number }}
                            </th>
                            <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                {{ $appointment->workDay->day_name . ', ' . $appointment->workHour->hour}}
                            </td>
                            <td class="px-6 py-4 hover:text-gray-900">
                                <a href="/doctors/{{ $appointment->doctor->id }}" class="underline">
                                    {{ $appointment->doctor->user->full_name }}
                                </a>
                            </td>
                            <td class="px-6 py-4 hover:text-gray-900 ">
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
                            <td class="px-6 py-4 text-right">
                            @if ($appointment->status == AppointmentStatus::Confirmed->value)
                                    <form action="/admin/appointments" method="post" onsubmit="return confirm('Are you sure you want to delete this appointment?');">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                                        <button type="submit" class="font-medium cursor-pointer rounded-full shadow-lg text-red-500 underline">
                                            Delete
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