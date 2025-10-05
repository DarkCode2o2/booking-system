@extends('admin.layouts.app')


@section('content')

    <div class="flex justify-between items-center my-5">
        <x-dashboard-title>Specialities</x-dashboard-title>
        <x-button href="/specialities/create">Add Speciality</x-button>
    </div>
    @if (count($specialities) > 0)
        <x-flash-message top="10"/>
        <div class="relative overflow-x-auto shadow-md lg:w-8/12 w-full sm:rounded-lg">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 ">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            #
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Speciality Name
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Logo
                        </th>
                        <th scope="col" class="px-6 py-3">
                            <span class="sr-only"></span>
                        </th>
                        <th scope="col" class="px-6 py-3">
                            <span class="sr-only"></span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($specialities as $speciality)
                        <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                {{ $loop->iteration }}
                            </th>
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                {{ $speciality->name }}
                            </th>
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                <img class="w-10 h-10 rounded-full" src="{{ asset('storage/'. $speciality->logo) }}" alt="Rounded avatar">
                            </th>
                            <td class="px-6 py-4 text-right">
                                <a href="specialities/{{ $speciality->id}}" class="font-medium text-blue-500 hover:underline ">Edit</a>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <form action="/specialities/{{ $speciality->id }}" id="delete-form" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" form="delete-form" onclick="return confirm('Are you sure you want to delete ?')" class="rounded-md w-[100px] cursor-pointer text-red-400  text-sm font-semibold hover:text-red-600 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="lg:w-8/12 w-full mt-2">
            {{ $specialities->links() }}
        </div>
        
    @else
        <div class="p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-100" role="alert">
            <span class="font-medium">Info alert!</span> There are no Specialities yet....
        </div>
    @endif
@endsection