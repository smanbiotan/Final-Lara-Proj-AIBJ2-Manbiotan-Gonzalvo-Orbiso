@props([
    'name',
    'show' => false,
])

<div
    id="modal-{{ $name }}"
    class="modal-overlay {{ $show ? '' : 'hidden' }}"
    aria-hidden="{{ $show ? 'false' : 'true' }}"
    role="dialog"
    aria-modal="true"
>
    <div class="modal-backdrop" data-modal-close></div>
    <div class="modal-dialog">
        {{ $slot }}
    </div>
</div>
