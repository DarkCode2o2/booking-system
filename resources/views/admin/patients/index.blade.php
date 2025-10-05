@extends('admin.layouts.app')


@section('content')

    <div class="flex justify-between items-center my-5">
        <x-dashboard-title>patients</x-dashboard-title>
    </div>
    @if (count($patients)) 
        <x-flash-message top="10"/>
        <div class="relative overflow-x-auto w-full  sm:rounded-lg">
            <table class="w-full text-sm text-left shadow-md mb-4 rtl:text-right text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 ">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            #
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Logo
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Patient Name
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Email
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Gender
                        </th>
                        <th scope="col" class="px-6 py-3">
                            <span class="sr-only"></span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($patients as $patient)
                        <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                {{ $patient->id }}
                            </th>
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                <img class="w-10 h-10 rounded-full cursor-pointer shadow-lg" src="{{ isset($patient->logo) ? asset('storage/' . $patient->logo) : asset('storage/default_images/noImage-icon.avif') }}" alt="">
                            </th>
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                {{ $patient->user->full_name }}
                            </th>
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                {{ $patient->user->email }}
                            </th>
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                {{ $patient->gender }}
                            </th>
                            <td class="px-6 py-4 text-right">
                                <form action="/patients/{{ $patient->id }}" id="delete-form" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" form="delete-form" onclick="return confirm('Are you sure you want to delete ?')" class="rounded-md w-[100px] cursor-pointer text-red-400  text-sm font-semibold hover:text-red-600 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $patients->links() }}
        </div>
    @else
        <div class="p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-100" role="alert">
            <span class="font-medium">Info alert!</span> There are no patients yet....
        </div>
    @endif
@endsection