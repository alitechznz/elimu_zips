@php
    $file = $file ?? null;
    $maxImageHeight = $maxImageHeight ?? 150;
    $pdfHeight = $pdfHeight ?? 300;
@endphp

@if ($file)
    @php
        $ext  = strtolower($file->getClientOriginalExtension());
        $name = $file->getClientOriginalName();

        $isImage = in_array($ext, ['jpg','jpeg','png','gif','webp','bmp']);
        $isPdf   = $ext === 'pdf';
    @endphp

    <div class="mt-2">
        <p class="mb-1">Preview:</p>

        {{-- Image preview --}}
        @if($isImage)
            <img src="{{ $file->temporaryUrl() }}"
                 alt="Preview"
                 class="img-thumbnail"
                 style="max-height: {{ (int)$maxImageHeight }}px;">
        @elseif($isPdf)
            {{-- PDF preview --}}
            <div class="border rounded p-2">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="fw-bold">{{ $name }}</small>
                    <a class="btn btn-sm btn-outline-primary"
                       href="{{ $file->temporaryUrl() }}"
                       target="_blank">
                        Open PDF
                    </a>
                </div>

                <iframe src="{{ $file->temporaryUrl() }}"
                        style="width:100%; height: {{ (int)$pdfHeight }}px; border:0;"></iframe>
            </div>
        @else
            {{-- Doc/Docx/Other --}}
            <div class="alert alert-info py-2 mb-0 d-flex align-items-center justify-content-between">
                <div>
                    <strong>Selected file:</strong> {{ $name }}
                    <div class="small text-muted">Type: .{{ $ext }}</div>
                </div>
                <a class="btn btn-sm btn-outline-primary"
                   href="{{ $file->temporaryUrl() }}"
                   target="_blank">
                    Download/View
                </a>
            </div>
        @endif
    </div>
@endif
