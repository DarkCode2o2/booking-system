<x-layout>
    <x-flash-message/>
    <form method="POST" action="/my-profile" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <div class="space-y-12 md:w-3/4 w-full ">
            <div class="pb-12">
                <div class="mt-10 grid sm:grid-cols-2 grid-cols-1 gap-x-6 gap-y-8">
                   <div class="">
                        <label for="fullName" class="block text-sm/6 font-medium text-gray-900">Full Name</label>
                        <div class="mt-2">
                            <input id="fullName" type="text"  name="full_name" autocomplete="on" value="{{ $user->full_name ?? old('full_name') }}" autocomplete="fullName" required class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-400 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-400 sm:text-sm/6" />
                        </div>
                        @error('full_name')
                            <span class="text-sm italic text-red-400 mt-2">{{$message}}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm/6 font-medium text-gray-900">Email</label>
                        <div class="mt-2">
                            <input id="email" type="email" name="email" autocomplete="on" value="{{ $user->email ?? old('email') }}" autocomplete="given-name" required class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-400 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-400 sm:text-sm/6" />
                        </div>
                        @error('email')
                            <span class="text-sm italic text-red-400 mt-2">{{$message}}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm/6 font-medium text-gray-900">Password</label>
                        <div class="mt-2">
                            <input id="password" type="password" name="password" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-400 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-400 sm:text-sm/6" />
                        </div>
                        @error('password')
                            <span class="text-sm italic text-red-400 mt-2">{{$message}}</span>
                        @enderror
                    </div>
                    <div>   
                        <label class="block mb-2 text-sm text-gray-500" for="file_input">Upload Logo</label>
                        <input name="logo" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none" id="file_input" type="file">
                        @error('logo')
                            <span class="text-sm italic text-red-400 mt-2">{{$message}}</span>
                        @enderror
                    </div>

                    <div class="relative z-0 w-full mb-5 group">
                        <label class="block mb-2 text-sm text-gray-500" for="file_input">Gender</label>
                        <select id="gender" name="gender" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            <option value="Male" {{ $user->patient->gender == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ $user->patient->gender == 'Female' ? 'selected' : '' }}>Female</option>
                        </select>
                        @error('gender')
                            <span class="text-sm italic text-red-400 mt-2">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="relative z-0 mt-[8px] w-full group flex items-center">
                        <div class="relative w-full">
                            <div class="absolute top-[12px] flex items-center ps-3.5 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z"/>
                                </svg>
                            </div>
                           <input datepicker id="default-datepicker" value="{{ $birth_date ?? old('birth_date') }}" name="birth_date" autocomplete="off" type="text" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5" placeholder="Birth Date Current is ({{ $user->patient->birth_date }})">
                           @error('birth_date')
                                <span class="text-sm block italic text-red-400 mt-2">{{ $message }}</span>
                           @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class=" flex items-center justify-start gap-x-4 w-3/4">
            <button type="submit" class="cursor-pointer rounded-md bg-blue-500 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-bg-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Sign Up</button>
            <a href="/" class="cursor-pointer text-sm/6 font-semibold text-gray-900  px-3 py-2 rounded-lg hover:bg-red-500 hover:text-white transition-colors duration-300">Cancel</a>
        </div>
        <x-divider/>
    </form>

</x-layout>