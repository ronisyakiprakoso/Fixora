@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-md border-l-[3px] border-primary bg-primary-soft px-3 py-2 text-start text-sm font-medium text-primary-ink transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary'
            : 'block w-full rounded-md border-l-[3px] border-transparent px-3 py-2 text-start text-sm font-medium text-text-2 transition-colors hover:border-border-strong hover:bg-sunken hover:text-text focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
