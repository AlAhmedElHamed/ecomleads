@props(['disabled' => false])

<select {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-primary dark:focus:border-primary focus:ring-primary dark:focus:ring-primary rounded-md shadow-sm w-full']) !!}
    @if($attributes->whereStartsWith('wire:model')->first())
        {{ $attributes->whereStartsWith('wire:model')->first() }}
    @endif
>
    {{ $slot }}
</select>
