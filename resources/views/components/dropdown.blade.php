@props(['align' => 'right'])

@php
$alignmentClass = $align === 'left' ? '' : 'dropdown-menu-end';
@endphp

<div class="dropdown">
    {{ $trigger }}
    <div class="dropdown-menu {{ $alignmentClass }}">
        {{ $content }}
    </div>
</div>
