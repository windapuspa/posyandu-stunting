@props([
    'name',
    'show' => false,
    'maxWidth' => '2xl',
])

@php
$dialogClass = [
    'sm' => 'modal-sm',
    'md' => '',
    'lg' => 'modal-lg',
    'xl' => 'modal-xl',
    '2xl' => 'modal-lg',
][$maxWidth] ?? '';
@endphp

<div class="modal fade" id="{{ $name }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog {{ $dialogClass }} modal-dialog-centered">
        {{ $slot }}
    </div>
</div>

@if ($show)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            bootstrap.Modal.getOrCreateInstance(document.getElementById(@js($name))).show();
        });
    </script>
@endif
