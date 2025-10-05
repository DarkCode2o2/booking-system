<x-layout>
    <form method="POST" action="/patient-login">
        @csrf
        <div class="space-y-12 md:w-3/4 w-full ">
            <div class="pb-12">
                <h2 class="text-base/7 font-semibold text-gray-900">Log In Account</h2>
                <p class="mt-1 text-sm/6 text-gray-600">Please log in to book appointment.</p>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">

                    <div class="sm:col-span-4">
                        <label for="email" class="block text-sm/6 font-medium text-gray-900">Email</label>
                        <div class="mt-2">
                            <input id="email" type="email" name="email" autocomplete="given-name" required class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-400 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-400 sm:text-sm/6" />
                        </div>

                        @error('email')
                            <span class="text-red-500 mt-2 italic text-sm">{{$message}}</span>
                        @enderror
                    </div>

                    <div class="sm:col-span-4">
                        <label for="password" class="block text-sm/6 font-medium text-gray-900">Password</label>
                        <div class="mt-2">
                            <input id="password" type="password" name="password" required class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-400 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-400 sm:text-sm/6" />
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-start gap-x-4 w-3/4">
            <button type="submit" class="cursor-pointer rounded-md bg-blue-500 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-bg-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Log In</button>
            <a href="/" class="cursor-pointer text-sm/6 font-semibold text-gray-900  px-3 py-2 rounded-lg hover:bg-red-500 hover:text-white">Cancel</a>
        </div>
        <x-divider/>
    </form>

</x-layout>