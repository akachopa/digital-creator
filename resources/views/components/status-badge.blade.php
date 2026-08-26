@props(['status'])
@php
    $enum = $status;
    $label = is_object($enum) && method_exists($enum, 'label') ? $enum->label() : (string) $status;
    $color = is_object($enum) && method_exists($enum, 'color') ? $enum->color() : 'neutral';
@endphp
<span {{ $attributes->class(['badge', 'badge-'.$color]) }}>
    <span class="w-1.5 h-1.5 rounded-full" style="background: currentColor"></span>
    {{ $label }}
</span>
