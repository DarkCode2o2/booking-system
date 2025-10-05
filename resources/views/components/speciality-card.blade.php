@props(['imgLink'])

<a {{ $attributes->merge(['class' => 'box text-center mx-auto hover:-translate-y-2 group transition-all duration-300']) }}>
    <img class="md:w-[100px] w-[80px] rounded-full group-hover:shadow-2xl" src="{{ $imgLink }}" alt="">
    <p class="mt-2 text-sm text-gray-500">{{ $slot }}</p>
</a>