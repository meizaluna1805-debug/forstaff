@if ($statistics->isNotEmpty())
    <section
        class="fs-home-stats"
        aria-label="Statistik Forstaff"
        style="--fs-home-stat-columns: {{ min(3, $statistics->count()) }};"
    >
        <div class="fs-home-container">
            <div class="fs-home-stats-box">
                @foreach ($statistics as $statistic)
                    <div class="fs-home-stat-item">
                        <div class="fs-home-stat-icon" aria-hidden="true">
                            {!! \App\Support\IconLibrary::svg($statistic->icon_key) !!}
                        </div>

                        <div class="fs-home-stat-content">
                            <strong>{{ $statistic->value }}</strong>
                            <span>{{ $statistic->label }}</span>

                            @if (filled($statistic->description))
                                <p>{{ $statistic->description }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif