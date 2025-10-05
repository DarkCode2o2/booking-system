@extends('admin.layouts.app')


@section('content')
   
<section class="bg-white px-8">
    <x-flash-message top="10"/>

    <div class="py-8 mx-auto">
        @if (count($specialities) == 0)
            <h3 class="sm:text-2xl text-xl">
                You need to add Specilaity
                <a href="/specialities" class="text-blue-500 underline">Add Specilaity</a>
            </h3>
        @else
            <h2 class="mb-4 sm:text-xl text-lg font-bold text-gray-900 ">Add a new doctor</h2>
            <form action="/doctors" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="role" value="doctor">
                <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">
                    <div class="md:col-span-1 sm:col-span-2">
                        <label for="full_name" class="block mb-2 text-sm font-medium text-gray-900 ">Full Name</label>
                        <input type="text" name="full_name" id="full_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" placeholder="Jhon Doe" value="{{old('full_name')}}" required="">
                        @error('full_name')
                            <span class="text-red-400 mt-2 italic text-sm">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="md:col-span-1 sm:col-span-2">
                        <label for="email" class="block mb-2 text-sm font-medium text-gray-900 ">Email</label>
                        <input type="email" name="email" id="email" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" value="{{old('email')}}" placeholder="jhon@gmail.com" required="">
                            @error('email')
                                <span class="text-red-400 mt-2 italic text-sm">{{$message}}</span>
                            @enderror
                    </div>
                    <div class="sm:col-span-1">
                        <label for="password" class="block mb-2 text-sm font-medium text-gray-900 ">Password</label>
                        <input type="password" name="password" id="password" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" placeholder="**********" required="">
                            @error('password')
                                <span class="text-red-400 mt-2 italic text-sm">{{$message}}</span>
                            @enderror
                    </div>
                    <div class="sm:col-span-1">
                        <label for="clinic_number" class="block mb-2 text-sm font-medium text-gray-900 ">Clinic Number</label>
                        <input type="text" name="clinic_number" id="clinic_number" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" value="{{ old('clinic_number') }}" placeholder="043" required="">
                            @error('clinic_number')
                                <span class="text-red-400 mt-2 italic text-sm">{{$message}}</span>
                            @enderror
                    </div>

                    <div class="sm:col-span-1">
                        <label class="block mb-2 text-sm font-medium text-gray-900" for="file_input">Upload Doctor Picture</label>
                        <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50" name="logo" id="file_input" type="file" required>
                            @error('logo')
                                <span class="text-red-400 mt-2 italic text-sm">{{$message}}</span>
                            @enderror
                    </div>

                    <div class="sm:col-span-1">
                        <label for="speciality" class="block mb-2 text-sm font-medium text-gray-900">Speciality</label>
                        <select id="speciality" name="speciality_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5">
                            @foreach ($specialities as $speciality)
                                <option value="{{ $speciality->id }}">{{$speciality->name}}</option>
                            @endforeach 
                        </select>
                        @error('speciality_id')
                            <span class="text-red-400 mt-2 italic text-sm">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="sm:col-span-1">
                        <label for="about" class="block mb-2 text-sm font-medium text-gray-900 ">About Doctor</label>
                        <textarea id="about" required name="about" value="{{ old('about') }}" rows="4" class="block p-2.5 w-full text-sm text-gray-900  rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500" placeholder="Write your thoughts here..."></textarea>

                        @error('about')
                            <span class="text-red-400 mt-2 italic text-sm">{{$message}}</span>
                        @enderror
                    </div>
                </div>
                <button type="submit" class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white bg-primary-700 rounded-lg focus:ring-4 focus:ring-primary-200 bg-blue-600 hover:bg-blue-800 transition-colors duration-300 cursor-pointer">
                    Add Doctor
                </button>
            </form>
        @endif
    </div>
</section>
@endsection