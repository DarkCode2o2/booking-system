<!DOCTYPE html>
<html lang="en" style="scroll-behavior: smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
    <title>Appointment System</title>
</head>
<body>
    <nav class="relative md:py-4 py-2 md:px-0 px-4 xl:max-w-[1100px] lg:max-w-[989px] md:max-w-[768px] sm:max-w-[640px] max-w-[480px]  mx-auto">
        <div class="mx-auto max-w-7xl">
            <div class="relative flex h-16 items-center justify-between">
                <div class="flex items-center justify-between sm:items-stretch sm:justify-start">
                    <a href="/" class="flex shrink-0 items-center">
                        <img src="{{ asset('images/logo.svg') }}" alt="Your Company" class="h-8 w-auto" />
                    </a>
                </div>
                <div>
                    <div class="hidden md:ml-6 md:block">
                        <ul class="inline-flex space-x-4">
                            <li>
                                <x-link href="/" :active="request()->is('/')">Home</x-link>
                            </li>
                            <li>
                                <x-link href="/all-doctors" :active="request()->is('all-doctors')">All Doctors</x-link>
                            </li>
                            <li>
                                <x-link href="/about" :active="request()->is('about')">About us</x-link>
                            </li>
                            <li>
                                <x-link href="/contact" :active="request()->is('contact')">Contact</x-link>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="md:block hidden">   
                    @guest
                        <x-link href="/patient-login" :active="request()->is('login')">Login</x-link>
                        <x-link href="/register" :active="request()->is('register')">Register</x-link>
                    @endguest
                        
                    @auth      
                        <img id="avatarButton" type="button" data-dropdown-toggle="userDropdown" data-dropdown-placement="bottom-start" class="w-10 h-10 rounded-full cursor-pointer shadow-lg border-1" src="{{ isset(Auth::user()->patient->logo) ? asset('storage/' . Auth::user()->patient->logo) : asset('storage/default_images/noImage-icon.avif') }}" alt="User dropdown">

                        <!-- Dropdown menu -->
                        <div id="userDropdown" class="z-10 overflow-hidden hidden bg-slate-800 divide-y divide-gray-100 rounded-lg shadow-sm w-50">
                            <ul class="text-sm text-slate-700 " aria-labelledby="avatarButton">
                                <li>
                                    <a href="/my-profile" class="block px-4 py-2 text-white hover:bg-gray-600  transition-colors duration-300">Profile</a>
                                </li>
                                <li>
                                    <a href="/my-appointments" class="block px-4 py-2 text-white hover:bg-gray-600  transition-colors duration-300">My Appointments</a>
                                </li>
                            </ul>
                            <div>
                                <form action="/logout" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="block px-4 py-2 text-sm cursor-pointer text-white hover:bg-gray-600  transition-colors duration-300 w-full text-left">Logout</button>
                                </form>
                            </div>
                        </div>

                    @endauth
                </div>
                <div class="absolute inset-y-0 right-0 flex items-center md:hidden">
                    <!-- Mobile menu button-->
                    <button type="button" command="--toggle" commandfor="mobile-menu" class="relative inline-flex items-center justify-center rounded-md cursor-pointer p-2 text-slate-800  hover:text-blue-500">
                        <span class="absolute -inset-0.5"></span>
                        <span class="sr-only">Open main menu</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="text-slate-800 in-aria-expanded:hidden" width="32" height="32" viewBox="0 0 24 24"><path fill="#000000" fill-rule="evenodd" d="M3 6.75A.75.75 0 0 1 3.75 6h16.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 6.75ZM3 12a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 12Zm8.25 5.25a.75.75 0 0 1 .75-.75h8.25a.75.75 0 0 1 0 1.5H12a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd"/></svg>

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 not-in-aria-expanded:hidden">
                            <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- MOBILE VERSION --}}
        <el-disclosure id="mobile-menu" hidden class="block rounded bg-blue-400 md:hidden">
            <div class="space-y-1 px-2 pt-2 pb-3">
                <ul class="space-y-2 flex flex-col text-white max-w-full">
                        <li>
                            <x-link href="/" :mobile="true" :active="request()->is('/')">Home</x-link>
                        </li>
                        <li>
                            <x-link href="/all-doctors" :mobile="true" :active="request()->is('all-doctors')">All Doctors</x-link>
                        </li>
                        <li>
                            <x-link href="/about"  :mobile="true" :active="request()->is('about')">About us</x-link>
                        </li>
                        <li>
                            <x-link href="/contact"  :mobile="true" :active="request()->is('contact')">Contact</x-link>
                        </li>
                </ul>
                <x-divider/>
                <div class="space-y-2">
                    @guest
                        <x-link href="/patient-login"  :mobile="true" :active="request()->is('patient-login')">Login</x-link>
                        <x-link href="/register"  :mobile="true" :active="request()->is('register')">Register</x-link>
                    @endguest
                            
                    @auth      
                         <ul class="text-sm text-slate-700 space-y-2" aria-labelledby="avatarButton">
                                <li>
                                    <x-link href="/my-profile"  :mobile="true" :active="request()->is('my-profile')">Profile</x-link>

                                </li>
                                <li>
                                    <x-link href="/my-appointments"  :mobile="true" :active="request()->is('my-appointments')">My Appointments</x-link>
                                </li>
                            </ul>
                            <div class="py-1">
                                <form action="/logout" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-left text-white block w-full
                  rounded py-1 px-2 hover:bg-white/50 hover:backdrop-blur-sm text-base">Logout</button>
                                </form>
                            </div>
                    @endauth
                </div>
            </div>
        </el-disclosure>
        <x-divider/>
    </nav>

    <main class="md:py-4 py-2 md:px-0 px-4 overflow-hidden xl:max-w-[1100px] lg:max-w-[989px] md:max-w-[768px] sm:max-w-[640px] max-w-[480px] mx-auto">
        {{ $slot }}
    </main >


    <footer class="md:py-4 py-2 md:px-0 px-4 xl:max-w-[1100px] lg:max-w-[989px] md:max-w-[768px] sm:max-w-[640px] max-w-[480px] mx-auto mt-30">
        <div class="flex justify-between items-start  md:flex-row flex-col md:gap-0 gap-4">
            <div>
                <img src="{{ asset('images/logo.svg') }}" class="w-[180px]" alt="">
                <p class="text-sm mt-4 md:w-[400px] w-full max-w-full leading-7 text-gray-400">
                    Lorem Ipsum is simply dummy text of the 
                    printing and typesetting industry. Lorem
                     Ipsum has been the industry's standard dummy
                      text ever since the 1500s, when an unknown
                       printer took a galley of type 
                    and scrambled it to make a type specimen book
                </p>
            </div>
            <div class="flex items-start gap-4 md:justify-around justify-between w-full">
                <div>
                <h3 class="font-semibold mb-2 text-xl">COMPANY</h3>
                <ul class="text-sm space-y-3">
                    <li><a class="text-slate-600 hover:ps-2 transition-all duration-300 hover:font-semibold" href="/">Home</a></li>
                    <li><a class="text-slate-600 hover:ps-2 transition-all duration-300 hover:font-semibold" href="/about">About us</a></li>
                    <li><a class="text-slate-600 hover:ps-2 transition-all duration-300 hover:font-semibold" href="#">Delivery</a></li>
                    <li><a class="text-slate-600 hover:ps-2 transition-all duration-300 hover:font-semibold" href="#">Policy</a></li>
                </ul>
                </div>
                <div>
                    <h3 class="font-semibold mb-2 text-xl">Get in touch</h3>
                    <p class="text-slate-600">+0-000-000-000</p>
                    <a href="mailto:greatstackdev@gmail.com" class="text-sm text-slate-600">darkcode2o2@gmail.com</a>
                </div>
            </div>
        </div>
        <x-divider/>
        <p class="text-center mb-2 text-sm text-gray-500">Copyright 2025 @ Dark Code - All Right Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
    <script src="{{ asset('js/custom.js') }}"></script>
</body>
</html>