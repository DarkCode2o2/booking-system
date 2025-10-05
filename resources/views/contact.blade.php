<x-layout>
    <x-heading-page>Contact <span class="text-black">US</span></x-heading-page>

    <div class="flex justify-center items-start md:flex-row flex-col mb-10 mt-20 gap-8">
        <div>
            <img src="{{ asset('images/contact_image.png') }}" class="rounded md:w-[500px] w-[350px] max-w-full" alt="Contact Image">
        </div>
        <div class="space-y-6 text-gray-500 text-sm">
            <div class="w-[500px] max-w-full">
                <h3 class="font-bold text-slate-800 mb-4 text-2xl">Our Office</h3>
                <p>
                    00000 Willms Station<br/>
                    Suite 000, Washington, USA
                </p>
            </div>
            <p>
                Tel: (000) 000-0000<br/>
                Email: greatstackdev@gmail.com
            </p>
            <div class="w-[500px] max-w-full">
                <h3 class="font-bold text-slate-800 mb-4 text-2xl">CAREERS AT PRESCRIPTO</h3>
                <p>
                    Learn more about our teams and job openings.
                </p>
            </div>
            <x-button class="text-slate-800 cursor-pointer">Explore Jobs</x-button>
        </div>
    </div>
</x-layout>