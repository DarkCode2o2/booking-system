@props(['link' => '/', 'active' => false])

@php
    if($active) {
        $classes = "flex items-center p-2 rounded-lg
                    text-white bg-gray-700 group";
    }else {
        $classes = "flex items-center p-2 rounded-lg
        text-white hover:bg-gray-700 group";
    }
@endphp
<a {{ $attributes->merge(['class' => $classes]) }}>

