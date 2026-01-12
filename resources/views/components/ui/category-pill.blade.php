@props([
    'label' => '',
    'active' => false,
])

<span
    class="
        px-4 py-1.5 text-sm font-medium rounded-full transition
        {{ $active
            ? 'bg-purple-600 text-white'
            : 'bg-purple-100 text-purple-700 hover:bg-purple-200'
        }}
    "
>
    {{ $label }}
</span>
