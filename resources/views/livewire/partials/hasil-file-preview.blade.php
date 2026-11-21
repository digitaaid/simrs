@php($previewUrl = $this->resolveFileUrl($item))
<tr>
    <td colspan="5">
        @if ($previewUrl)
            <div class="mb-2">
                <a href="{{ $previewUrl }}" target="_blank" rel="noopener noreferrer">
                    <i class="fas fa-external-link-alt mr-1"></i> {{ $previewUrl }}
                </a>
                @if (!empty($item->fileurl) && $item->fileurl !== $previewUrl)
                    <br>
                    <small class="text-muted">URL Tersimpan: {{ $item->fileurl }}</small>
                @endif
            </div>
            @if ($this->isImageFile($item, $previewUrl))
                <div class="text-center border p-2 bg-light">
                    <img src="{{ $previewUrl }}" alt="{{ $item->pemeriksaan }}" class="img-fluid"
                        style="max-height: 550px;">
                </div>
            @else
                <iframe src="{{ $previewUrl }}" width="100%" height="500px" frameborder="0"></iframe>
            @endif
        @else
            <div class="alert alert-warning mb-0 py-2">
                Tidak ada file hasil pemeriksaan yang terlampir.
            </div>
        @endif
    </td>
</tr>
