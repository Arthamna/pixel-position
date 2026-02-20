@props(['employer', 'width' => 90])

{{-- img deterministic path, can be different for other server, check database url --}}
<img src="{{ \Illuminate\Support\Facades\Storage::url(ltrim($employer->logo, '/')) }}" alt="" class="rounded-xl" width="{{ $width }}"> 
