<x-filament-widgets::widget>
    <x-filament::section
        class="fs-manage-content fs-manage-content-compact"
        heading="Kelola Konten Website"
        :icon="\Filament\Support\Icons\Heroicon::OutlinedSquares2x2"
        icon-color="primary"
    >
        <div class="fs-manage-grid">
            @foreach ($sections as $section)
                <a
                    wire:key="website-content-{{ $loop->index }}"
                    @if ($section['url'])
                        href="{{ $section['url'] }}"
                    @else
                        role="link"
                        aria-disabled="true"
                        title="Pengelolaan {{ $section['title'] }} belum tersedia"
                    @endif
                    @class([
                        'fs-manage-card',
                        'fs-manage-card-ready' => filled($section['url']),
                    ])
                >
                    <x-filament::icon
                        :icon="$section['icon']"
                        class="fs-manage-icon"
                        aria-hidden="true"
                    />

                    <span class="fs-manage-title">
                        {{ $section['title'] }}
                    </span>

                    <x-filament::icon
                        :icon="\Filament\Support\Icons\Heroicon::OutlinedChevronRight"
                        class="fs-manage-arrow"
                        aria-hidden="true"
                    />
                </a>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>