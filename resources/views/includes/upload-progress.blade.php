@php
    $model = $model ?? 'file';
    $accept = $accept ?? '';
@endphp

<div
  x-data="{ isUploading: false, progress: 0 }"
  x-on:livewire-upload-start="isUploading = true; progress = 0"
  x-on:livewire-upload-finish="isUploading = false"
  x-on:livewire-upload-error="isUploading = false"
  x-on:livewire-upload-progress="progress = $event.detail.progress"
>
    <input type="file"
           class="form-control"
           wire:model="{{ $model }}"
           @if($accept) accept="{{ $accept }}" @endif
    >

    <div class="mt-2" x-show="isUploading" x-cloak>
        <div class="d-flex justify-content-between">
            <small>Uploading...</small>
            <small x-text="`${progress}%`"></small>
        </div>
        <div class="progress">
            <div class="progress-bar" role="progressbar"
                 x-bind:style="`width: ${progress}%`"></div>
        </div>
    </div>
</div>
