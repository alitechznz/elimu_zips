@php
    $target = $target ?? '';
    $label = $label ?? 'Submit';
    $class = $class ?? 'btn btn-primary';
    $type = $type ?? 'submit'; // submit | button
    $loadingText = $loadingText ?? 'Processing...';
@endphp

<button type="{{ $type }}"
        class="{{ $class }}"
        wire:loading.attr="disabled"
        wire:target="{{ $target }}">
    <span wire:loading.remove wire:target="{{ $target }}">{{ $label }}</span>
    <span wire:loading wire:target="{{ $target }}">
        <span class="spinner-border spinner-border-sm"></span> {{ $loadingText }}
    </span>
</button>
