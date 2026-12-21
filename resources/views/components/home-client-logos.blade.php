@php
    $compactNames = [
        'Bali District',
        'Chuyu',
        'Getup',
        'LPD',
        'My Kind',
        'Red Group',
        'Treehub Social Space',
        'Univlox',
    ];
@endphp

@if ($clientLogos->isNotEmpty())
    <div class="fs-client-section">
        <h3>Dipercaya oleh Berbagai Perusahaan</h3>

        <div class="fs-client-slider">
            <button
                type="button"
                class="fs-client-arrow left"
                aria-label="Logo sebelumnya"
            >
                ‹
            </button>

            <div class="fs-client-track">
                @foreach ($clientLogos as $logo)
                    <img
                        class="fs-client-logo {{ in_array($logo->name, $compactNames, true) ? 'fs-client-logo--compact' : 'fs-client-logo--text' }} {{ $logo->name === 'Oris Cake' ? 'fs-client-logo--oris' : '' }}"
                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($logo->logo_path) }}"
                        alt="{{ $logo->name }}"
                        loading="lazy"
                    >
                @endforeach
            </div>

            <button
                type="button"
                class="fs-client-arrow right"
                aria-label="Logo berikutnya"
            >
                ›
            </button>
        </div>
    </div>
@endif