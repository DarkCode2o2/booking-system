<x-layout>
    <x-heading-page>About <span class="text-black">US</span></x-heading-page>

    <div class="flex justify-between md:flex-row flex-col items-start mb-10 mt-20 gap-10">
        <div>
            <img src="{{ asset('images/about_image.png') }}" class="rounded md:w-auto w-[300px] max-w-full" alt="">
        </div>
        <div class="space-y-6 w-11/12 text-gray-500 text-sm text-left">
            <p class="leading-6 w-[500px] max-w-full">
                Welcome to Prescripto, your trusted partner in managing your
                healthcare needs conveniently and efficiently. At Prescripto,
                we understand the challenges individuals face when it comes
                to scheduling doctor appointments and managing their health records.
            </p>
            <p class="w-[500px] max-w-full">
                Prescripto is committed to excellence in healthcare technology. 
                We continuously strive to enhance our platform, 
                integrating the latest advancements to improve user
                experience and deliver superior service. 
                Whether you're booking your first appointment or
                managing ongoing care, Prescripto is here to
                support you every step of the way.
            </p>
            <div class="w-[500px] max-w-full">
                <h3 class="font-bold text-slate-800 mb-6">Our Vision</h3>
                <p>
                    Our vision at Prescripto is to create a
                    seamless healthcare experience for every user.
                    We aim to bridge the gap between patients and healthcare providers,
                    making it easier for you to 
                    access the care you need, when you need it.
                </p>
            </div>
        </div>
    </div>
    <x-divider/>
    <div>
        <x-heading-page class="text-left mb-8">Why <span class="text-black">CHOOSE us</span></x-heading-page>
        <div class="text-white grid sm:grid-cols-3 grid-cols-2 md:gap-4 gap-2">
            <div class="bg-blue-400 py-4 px-2 rounded">
                <h3 class="font-bold md:text-xl text-base mb-2">EFFICIENCY</h3>
                <p class="w-[250px] max-w-full text-white/80 text-sm">
                    Streamlined appointment scheduling that fits into your busy lifestyle.
                </p>
            </div>
            <div class="bg-blue-400 py-4 px-2 rounded">
                <h3 class="font-bold md:text-xl text-base mb-2">CONVENIENCE</h3>
                <p class="w-[250px] max-w-full text-white/80 text-sm">
                    Access to a network of trusted healthcare professionals in your area.
                </p>
            </div>
            <div class="bg-blue-400 py-4 px-2 rounded">
                <h3 class="font-bold md:text-xl text-base mb-2">PERSONALIZATION</h3>
                <p class="w-[250px] max-w-full text-white/80 text-sm">
                    Tailored recommendations and reminders to help you stay on top of your health.
                </p>
            </div>
        </div>
    </div>
</x-layout>