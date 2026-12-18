@props([
    'label',
    'value',
    'color' => 'blue'
])

<div class="bg-white p-6 rounded-lg shadow">
    <h3 class="text-gray-500 text-sm">
        {{ $label }}
    </h3>

    <p class="text-3xl font-bold text-{{ $color }}-600">
        {{ $value }}
    </p>
</div>