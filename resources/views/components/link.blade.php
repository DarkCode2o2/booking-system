@props(['active' => false, 'mobile' => false])

@php 
   if(!$mobile) {
      if ($active) {
         $classes = "bg-blue-400 text-white
                  rounded font-semibold py-1 px-2 hover:bg-blue-400 hover:text-white transition-colors duration-300 lg:text-lg text-base";
      } else {
         $classes = "bg-none text-black
                  rounded font-semibold py-1 px-2 hover:bg-blue-400 hover:text-white transition-colors duration-300 lg:text-lg text-base";
      }
   }else {
      if ($active && $mobile) {
         $classes = "bg-white/70 backdrop-blur-md text-slate-800
                  rounded block w-full py-1 px-2 text-base";
      } else {
         $classes = "text-white block w-full
                  rounded py-1 px-2 hover:bg-white/50 hover:backdrop-blur-sm text-base";
      }
   }
       
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
