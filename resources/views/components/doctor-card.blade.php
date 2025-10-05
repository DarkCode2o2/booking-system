@props(['imgLink', 'doctorName', 'speciality'])


<a {{ $attributes->merge(['class' => 'rounded-xl overflow-hidden border border-blue-200 hover:-translate-y-2 shadow-gray-100 hover:shadow-xl transition-all duration-300']) }}>
    <div class="bg-blue-300/50">
        <img src="{{ $imgLink }}" class="h-[200px] mx-auto object-cover" alt="">
    </div>
    <div class="py-2 px-4">
        <div class="flex gap-1 items-center">
            <p class="w-[8px] h-[8px] bg-green-500  rounded-full"></p>
            <p class="text-green-400 text-sm">Available</p>
        </div>
        <h3 class="font-semibold ">{{$doctorName}}</h3>
        <p class="text-sm text-gray-500">{{ $speciality }}</p>
    </div>
</a>