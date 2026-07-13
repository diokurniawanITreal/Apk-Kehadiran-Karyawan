@props(['label', 'value', 'color' => 'blue'])
<div class="p-5 bg-white rounded-xl shadow border border-gray-200">
    <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
    <p class="mt-1 text-3xl font-bold text-{{ $color }}-600">{{ $value }}</p>
</div>
