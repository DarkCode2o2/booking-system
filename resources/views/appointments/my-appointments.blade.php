@php
    use App\Enums\AppointmentStatus;
@endphp

<x-layout>
    @if (count($appointments))
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 ">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            #
                        </th>
                        <th scope="col" class="px-6 py-3">
                            My Name
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Clinic Number
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Date & Time
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Doctor Name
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
                            <td scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                {{ $loop->iteration }}
                            </td>
                            <td scope="row" class="px-6 py-4 font-medium hover:text-gray-900 whitespace-nowrap">
                                {{ $appointment->patient->user->full_name }}
                            </td>
                            <td scope="row" class="px-6 py-4  font-medium text-gray-900 whitespace-nowrap">
                                {{ $appointment->doctor->clinic_number }}
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                {{ $appointment->workDay->day_name . ', ' . $appointment->workHour->hour}}
                            </td>
                            <td class="px-6 py-4 hover:text-gray-900">
                                <a href="/appointment/{{ $appointment->doctor->id }}" class="underline">
                                    {{ $appointment->doctor->user->full_name }}
                                </a>
                            </td>
                            <td class="px-6 py-4 hover:text-gray-900">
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
                                    <form action="/my-appointments" method="post">
                                        @csrf
                                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                                        <button type="submit" class="font-medium cursor-pointer rounded-full shadow-lg">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 16 16"><path fill="#EF4444" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14M6.53 5.47a.75.75 0 0 0-1.06 1.06L6.94 8L5.47 9.47a.75.75 0 1 0 1.06 1.06L8 9.06l1.47 1.47a.75.75 0 1 0 1.06-1.06L9.06 8l1.47-1.47a.75.75 0 1 0-1.06-1.06L8 6.94z" clip-rule="evenodd"/></svg>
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
</x-layout>