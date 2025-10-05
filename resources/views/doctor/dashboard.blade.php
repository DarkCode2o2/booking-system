@extends('doctor.layouts.app')

@php
    use App\Enums\AppointmentStatus;
@endphp

@section('content')
    <x-flash-message :top="40"/>
   <div class="lg:w-3/5 w-full">
        <div class="grid md:grid-cols-2 sm:grid-cols-2 grid-cols-1 gap-3 w-full mb-12 mt-8">
            <div class="flex md:flex-row flex-col gap-2 md:items-start items-center md:text-left text-center bg-white rounded shadow-md shadow-gray-200 p-4">
                <div>
                    <svg width="66" height="66" viewBox="0 0 66 66" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="66" height="66" rx="10" fill="#F6F8FF"/>
                        <path d="M39.9006 41.8111V36.3804H25.5518V41.8111L32.7262 48.0178L39.9006 41.8111Z" fill="#E6AF78" fill-opacity="0.56"/>
                        <path d="M50.9942 44.3517L41.1299 42.0928C40.9809 42.0587 40.8439 42.0008 40.7157 41.9306L32.7262 46.4664L25.0483 41.7112C24.8496 41.8933 24.6028 42.0286 24.3226 42.0929L14.4584 44.3518C13.018 44.6817 12 45.9325 12 47.3727V53.449C12 54.306 12.7138 55.0006 13.5943 55.0006H51.858C52.7386 55.0006 53.4523 54.3059 53.4523 53.449V47.3727C53.4525 45.9325 52.4345 44.6815 50.9942 44.3517Z" fill="#577CFF"/>
                        <path d="M25.5518 36.3805V42.1104C34.5896 45.2795 39.9006 37.348 39.9006 37.348V36.3804H25.5518V36.3805Z" fill="#D29B6E" fill-opacity="0.34"/>
                        <path d="M22.3643 18.5366L23.0589 33.4104C23.1237 34.7999 23.8238 36.0885 24.9671 36.923L28.2632 39.329C29.0911 39.9332 30.0981 40.26 31.133 40.26H34.3217C35.3566 40.26 36.3635 39.9333 37.1915 39.329L40.4875 36.923C41.6308 36.0884 42.3309 34.8 42.3958 33.4104L43.0904 18.5366H22.3643Z" fill="#F7DECE"/>
                        <path d="M30.3359 21.64C33.5246 21.64 38.3075 20.8642 39.442 18.5366H22.3643L23.0589 33.4104C23.1237 34.7999 23.8238 36.0884 24.9672 36.923L28.2633 39.329C29.0912 39.9332 30.0981 40.26 31.1331 40.26H32.7274C31.1331 40.26 27.9444 37.1566 27.9444 33.2775C27.9444 31.3803 27.9444 26.295 27.9444 23.9675C27.9444 23.1916 28.7415 21.64 30.3359 21.64Z" fill="#F2D4B7"/>
                        <path d="M17.8551 49.9636L12.6895 45.4475C12.2567 45.9809 12.0029 46.6522 12.0029 47.3708V53.4471C12.0029 54.3041 12.7167 54.9987 13.5972 54.9987H19.1774V52.8494C19.1773 51.7484 18.6966 50.6992 17.8551 49.9636Z" fill="#7F9BFF"/>
                        <path d="M47.6026 49.9636L52.7681 45.4475C53.2009 45.9809 53.4547 46.6522 53.4547 47.3708V53.4471C53.4547 54.3041 52.7409 54.9987 51.8604 54.9987H46.2803V52.8494C46.2803 51.7484 46.761 50.6992 47.6026 49.9636Z" fill="#7F9BFF"/>
                        <path d="M25.4386 40.0849L32.7251 46.4672C32.7251 46.4672 30.6845 47.4698 28.1663 49.4905C27.6469 49.9073 26.8611 49.7385 26.5825 49.1419L23.1592 41.8123L24.2422 40.2314C24.5116 39.8376 25.0773 39.7685 25.4386 40.0849Z" fill="#7F9BFF"/>
                        <path d="M40.0115 40.0849L32.7251 46.4672C32.7251 46.4672 34.7657 47.4698 37.2838 49.4905C37.8033 49.9073 38.5891 49.7385 38.8677 49.1419L42.291 41.8123L41.208 40.2314C40.9384 39.8376 40.3727 39.7685 40.0115 40.0849Z" fill="#7F9BFF"/>
                        <path d="M37.5566 13.3973L38.3039 18.5372C41.7153 19.2012 42.207 24.4116 42.2778 25.8998C42.2906 26.1699 42.3792 26.4307 42.5297 26.6579L43.8313 28.623C43.8313 28.623 43.3858 25.3741 45.4256 23.1921C45.4256 23.1921 46.1262 10.2939 37.5566 13.3973Z" fill="#404040"/>
                        <path d="M23.1277 12.0066L24.3068 12.7905C18.9758 16.6212 19.9722 23.1915 19.9722 23.1915C21.5665 24.7432 21.5665 28.6224 21.5665 28.6224L23.1608 27.0707C23.1608 27.0707 22.5455 22.5884 25.5522 20.8641C28.3423 19.2639 30.7836 20.0882 33.2748 20.0882C39.951 20.0882 41.8193 17.6395 41.4955 14.6574C41.3279 13.1144 38.9038 9.90016 32.7268 10.0024C30.2339 10.0436 25.5524 10.7782 23.1277 12.0066Z" fill="#242424"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-600 sm:text-lg text-xl">{{ $count }}</h3>
                    <p class="text-slate-400 text-sm">My Patients</p>
                </div>
            </div>
            <div class="flex md:flex-row flex-col gap-2 md:items-start items-center md:text-left text-center bg-white rounded shadow-md shadow-gray-200 p-4">
                <div>
                    <svg width="66" height="65" viewBox="0 0 66 65" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="66" height="65" rx="10" fill="#F6F8FF"/>
                        <path d="M43.1962 20.6446H21.1817C20.4047 20.6446 19.8867 20.1266 19.8867 19.3497C19.8867 18.5727 20.4047 18.0547 21.1817 18.0547H43.1962C43.9732 18.0547 44.4912 18.5727 44.4912 19.3497C44.4912 20.1266 43.9732 20.6446 43.1962 20.6446Z" fill="#F2D4B7"/>
                        <path d="M50.6287 50.4468L47.0258 46.8723C47.9265 45.5957 48.3125 44.1915 48.3125 42.6596C48.3125 38.4468 44.8383 35 40.7206 35C36.6029 35 33 38.4468 33 42.6596C33 46.8723 36.4743 50.3191 40.5919 50.3191C42.136 50.3191 43.6802 49.8085 44.8383 49.0426L48.4412 52.617C48.9559 53.1277 49.9853 53.1277 50.5 52.617C51.1434 51.9787 51.1434 50.9574 50.6287 50.4468Z" fill="#F2D4B7"/>
                        <path d="M30.5 42.2857C30.5 36.6286 35.2455 32 40.9136 32C42.3636 32 43.6818 32.2571 45 32.7714V23C45 22.2286 44.4727 21.7143 43.6818 21.7143H23.9091H21.2727C19.8227 21.7143 18.6364 20.5571 18.6364 19.1429C18.6364 17.7286 19.8227 16.5714 21.2727 16.5714H43.6818C44.4727 16.5714 45 16.0571 45 15.2857C45 14.5143 44.4727 14 43.6818 14H21.2727C18.3727 14 16 16.3143 16 19.1429V44.8571C16 47.6857 18.3727 50 21.2727 50H23.9091H34.1909C31.95 48.0714 30.5 45.3714 30.5 42.2857Z" fill="#577CFF"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-600 sm:text-lg text-xl">{{ $count }}</h3>
                    <p class="text-slate-400 text-sm">My Appointments</p>
                </div>
            </div>
        </div>

        @if (count($appointments))
            <div class="bg-white p-4 w-full">
                <div class="inline-flex items-start gap-2">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.6618 16.5583L16.1618 13.383L10.6618 10.2075V12.1608H5.83398V14.6052H10.6618V16.5583Z" fill="#5F6FFF"/>
                        <path d="M6.11089 4.88892C5.43589 4.88892 4.88867 5.43613 4.88867 6.11114C4.88867 6.78615 5.43589 7.33336 6.11089 7.33336H15.8887C16.5637 7.33336 17.1109 6.78615 17.1109 6.11114C17.1109 5.43613 16.5637 4.88892 15.8887 4.88892H6.11089Z" fill="#5F6FFF"/>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M3.66667 0C1.64163 0 0 1.64163 0 3.66667V18.3333C0 20.3584 1.64163 22 3.66667 22H18.3333C20.3584 22 22 20.3584 22 18.3333V3.66667C22 1.64163 20.3584 0 18.3333 0H3.66667ZM18.3333 2.44444H3.66667C2.99166 2.44444 2.44444 2.99166 2.44444 3.66667V18.3333C2.44444 19.0084 2.99166 19.5556 3.66667 19.5556H18.3333C19.0084 19.5556 19.5556 19.0084 19.5556 18.3333V3.66667C19.5556 2.99166 19.0084 2.44444 18.3333 2.44444Z" fill="#5F6FFF"/>
                    </svg>
                    <h3 class="text-slate-600 font-semibold">Latest Appointments</h3>
                </div>
                <x-divider/>
                <div class="space-y-8">
                    @foreach ($appointments as $appointment)
                    <div class="flex justify-between items-center">
                            <div class="flex gap-4 items-start">
                                <img class="w-10 h-10 rounded-full" src="{{ isset($appointment->patient->logo) ? asset('storage/' . $appointment->patient->logo) : asset('storage/default_images/noImage-icon.avif') }}" alt="">
                                <div>
                                    <h3 class="font-bold">{{$appointment->doctor->user->full_name}}</h3>
                                    <p class="text-sm text-slate-500">Booking on {{ $appointment->workDay->day_name . ', ' . $appointment->workHour->hour}}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                    @if ($appointment->status == AppointmentStatus::Pending->value)
                                        <form action="/doctor/appointments" method="post">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                                            <input type="hidden" name="checker" value="0">
                                            <button type="submit" class="bg-red-100 hover:bg-red-200 transition-colors duartion-300 rounded-full p-2 cursor-pointer">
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
                                            <button type="submit" class="bg-green-100 hover:bg-green-200 transition-colors duartion-300 rounded-full p-2 cursor-pointer">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 376 384"><path fill="#34D399" d="M119 282L346 55l29 30l-256 256L0 222l30-30z"/></svg>
                                            </button>
                                        </form>
                                    @elseif($appointment->status == AppointmentStatus::Confirmed->value) 
                                        <p class="font-medium text-orange-500">Confirmed</p>
                                    @elseif($appointment->status == AppointmentStatus::Compeleted->value) 
                                        <p class="font-medium text-green-500">Compeleted</p>
                                    @else 
                                        <p class="font-medium text-red-500">Cancelled</p>
                                    @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-100" role="alert">
                <span class="font-medium">Info alert!</span> There are no appointments yet....
            </div>
        @endif
   </div>
@endsection