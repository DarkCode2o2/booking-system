@extends('doctor.layouts.app')


@section('content')
   
<section class="bg-white px-8">
    <x-flash-message :top="40"/>
    <div class="py-8 mx-auto">
        <h2 class="mb-4 text-xl font-bold text-gray-900 ">Update profile</h2>
        <form action="/doctor/profile" method="POST">
                @csrf
                @method('PATCH')
            <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">
                <div class="md:col-span-1 sm:col-span-2">
                    <label for="full_name" class="block mb-2 text-sm font-medium text-gray-900 ">Full Name</label>
                    <input type="text" name="full_name" id="full_name" value="{{ $user->full_name ?? old('full_name') }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" placeholder="Jhon Doe" value="{{old('full_name')}}" required="">
                    @error('full_name')
                        <span class="text-red-400 mt-2 italic text-sm">{{$message}}</span>
                    @enderror
                </div>
                <div class="md:col-span-1 sm:col-span-2">
                    <label for="email" class="block mb-2 text-sm font-medium text-gray-900 ">Email</label>
                    <input type="email" name="email" id="email" value="{{ $user->email ?? old('email') }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" value="{{old('email')}}" placeholder="jhon@gmail.com" required="">
                        @error('email')
                            <span class="text-red-400 mt-2 italic text-sm">{{$message}}</span>
                        @enderror
                </div>
                <div class="sm:col-span-1">
                    <label for="password" class="block mb-2 text-sm font-medium text-gray-900 ">New Password</label>
                    <input type="password" name="password" id="password" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" placeholder="Enter a new password (optional)">
                        @error('password')
                            <span class="text-red-400 mt-2 italic text-sm">{{$message}}</span>
                        @enderror
                </div>
                
                </div>
                <div class="flex items-center mt-4">
                    <input {{ $user->doctor->status ? 'checked' : '' }} id="checked-checkbox" type="checkbox" value="1" name="status" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-blue-500 ">
                    <label for="checked-checkbox" class="ms-2 text-lg select-none font-medium text-gray-900 ">Available</label>
                </div>
            <button type="submit" class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white bg-primary-700 rounded-lg focus:ring-4 focus:ring-primary-200 bg-blue-600 hover:bg-blue-800 transition-colors duration-300 cursor-pointer">
                Update
            </button>
        </form>
    </div>
</section>
@endsection