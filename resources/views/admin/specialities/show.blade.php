@extends('admin.layouts.app')


@section('content')
   
<section class="bg-white px-8">
    <x-flash-message top="10"/>
  <div class="py-8 mx-auto">
        <h2 class="mb-4 text-xl font-bold text-gray-900 ">Edit Speciality</h2>
        <form action="/specialities/{{ $speciality->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">
                <div class="md:col-span-1 sm:col-span-2">
                    <label for="name" class="block mb-2 text-sm font-medium text-gray-900 ">Speciality Name</label>
                    <input type="text" name="name" id="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" placeholder="Surgery" value="{{$speciality->name}}" required="">
                    @error('name')
                        <span class="text-red-400 mt-2 italic text-sm">{{$message}}</span>
                    @enderror
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900" for="file_input">Update Speciality Image</label>
                    <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50" name="logo" id="file_input" type="file">
                        @error('logo')
                            <span class="text-red-400 mt-2 italic text-sm">{{$message}}</span>
                        @enderror
                </div>
            </div>
            <button type="submit" class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white bg-primary-700 rounded-lg focus:ring-4 focus:ring-primary-200 bg-blue-600 hover:bg-blue-800 transition-colors duration-300 cursor-pointer">
                Edit
            </button>
        </form>

  </div>
</section>
@endsection