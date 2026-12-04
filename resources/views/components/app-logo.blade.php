@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand name="{{ config('app.name', 'Code Leap') }}" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-primary/10 text-primary">
            <img src="{{ asset('favicon.png') }}" alt="Code Leap" width="24" height="24" loading="eager" decoding="async" class="size-6 rounded object-contain">
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand name="{{ config('app.name', 'Code Leap') }}" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-primary/10 text-primary">
            <img src="{{ asset('favicon.png') }}" alt="Code Leap" width="24" height="24" loading="eager" decoding="async" class="size-6 rounded object-contain">
        </x-slot>
    </flux:brand>
@endif

