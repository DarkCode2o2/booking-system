@props(['active' => false])

@php
    if($active) {
        $classes = "bg-blue-300/50 text-black md:w-auto w-full md:text-center text-left md:py-2 py-1 md:px-4 px-2 block w-full text-sm border
     border-gray-400 rounded-lg hover:bg-blue-300/50
      shadow-gray-100 hover:shadow-xl transition-colors
       duration-300";
    }else {
        $classes = "bg-none text-black md:w-auto w-full md:text-center text-left md:py-2 py-1 md:px-4 px-2 block w-full text-sm border
        border-gray-400 rounded-lg hover:bg-blue-300/50
        shadow-gray-100 hover:shadow-xl transition-colors
       duration-300";
    }
    
@endphp

<a {{ $attributes->merge(['class' => $classes, 'href' => '/all-doctors']) }}>{{$slot}}</a>