@props(['variant' => 'default'])
@php($light = $variant === 'light')
<a href="{{ url('/') }}" class="flex items-center gap-2.5">
    <span class="flex size-9 shrink-0 items-center justify-center">
        <img src="{{ asset('images/brand/temara-mark.png') }}" alt="" class="size-full object-contain">
    </span>
    <span @class(['text-lg font-bold tracking-wide', 'text-white' => $light, 'text-brand' => ! $light])>TEMARA</span>
</a>
