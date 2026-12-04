@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-medium text-text-2']) }}>
    {{ $value ?? $slot }}
</label>
