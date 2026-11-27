@php
    $isUpload = $get('icon_source') === 'upload';

    $imageUrl = $isUpload
        ? \App\Support\IconLibrary::imageUrl($get('icon_path'))
        : null;

    $iconKey = $get('icon_key');

    $title = trim((string) $get('name')) ?: 'Solution Title';
@endphp

<div class="fs-preview">
    <div class="fs-preview-card">
        <div class="fs-preview-icon" aria-hidden="true">
            @if ($isUpload && $imageUrl)
                <img src="{{ $imageUrl }}" alt="" />
            @elseif (! $isUpload && filled($iconKey))
                {!! \App\Support\IconLibrary::svg($iconKey) !!}
            @else
                <span class="fs-preview-placeholder">
                    {!! \App\Support\IconLibrary::svg(null) !!}
                </span>
            @endif
        </div>

        <span class="fs-preview-title">
            {{ $title }}
        </span>
    </div>

    <p class="fs-preview-help">
        {{ $isUpload && ! $imageUrl
            ? 'Upload an icon to complete the preview.'
            : 'Preview of the icon and title shown on the Home page.' }}
    </p>
</div>