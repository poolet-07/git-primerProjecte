@extends('layouts.admin')

@section('title', 'Admin')

@section('content')
    @if ($ultimesFotos->isNotEmpty())
        <div class="hero" tabindex="0" role="region" aria-roledescription="carrusel" aria-label="Últimes fotos de les trobades">
            <div class="hero__track">
                @foreach ($ultimesFotos as $foto)
                    <div class="hero__slide">
                        <img src="{{ route('fotos.download', $foto) }}" alt="Foto de la trobada a {{ $foto->trobada->ciutat }}">
                        <div class="hero__overlay">
                            <p class="hero__meta">{{ $foto->trobada->ciutat }} · {{ $foto->trobada->data->format('d/m/Y') }}</p>
                            <a href="{{ route('admin.trobades.show', $foto->trobada) }}" class="hero__link">Veure trobada</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <button type="button" class="hero__button hero__button--prev" aria-label="Foto anterior">‹</button>
            <button type="button" class="hero__button hero__button--next" aria-label="Foto següent">›</button>
            <button type="button" class="hero__pause" aria-label="Pausar l'avanç automàtic" aria-pressed="false">⏸</button>

            <div class="hero__dots" role="tablist" aria-label="Seleccionar foto">
                @foreach ($ultimesFotos as $indice => $foto)
                    <button type="button" class="hero__dot" aria-label="Anar a la foto {{ $indice + 1 }}" @if ($indice === 0) aria-current="true" @endif></button>
                @endforeach
            </div>
        </div>
    @endif

    <div class="page-head">
        <div>
            <h1 class="page-title">Tauler de control</h1>
        </div>
    </div>

    <div class="summary-cards">
        <a href="{{ route('admin.solicituds.index', ['estat' => 'pendent']) }}" class="card summary-card">
            <span class="summary-card__label">Sol·licituds pendents</span>
            <span class="summary-card__value">{{ $solicitudsPendents }}</span>
        </a>

        <a href="{{ route('admin.families.index') }}" class="card summary-card">
            <span class="summary-card__label">Famílies actives</span>
            <span class="summary-card__value">{{ $familiesActivesCount }}</span>
        </a>

        <a href="{{ route('admin.metges.index') }}" class="card summary-card">
            <span class="summary-card__label">Metges actius</span>
            <span class="summary-card__value">{{ $metgesActiusCount }}</span>
            <span class="summary-card__hint">{{ $metgesComiteCount }} del Comitè d'Experts</span>
        </a>

        <a href="{{ route('admin.trobades.index') }}" class="card summary-card">
            <span class="summary-card__label">Propera trobada</span>
            @if ($properaTrobada)
                <span class="summary-card__value">{{ $properaTrobada->ciutat }}</span>
                <span class="summary-card__hint">{{ $properaTrobada->data->format('d/m/Y') }}</span>
            @else
                <span class="summary-card__value">Cap programada</span>
            @endif
        </a>
    </div>

    <div class="charts-grid">
        <div class="card chart-card">
            <h2 class="chart-card__title">Sol·licituds per estat</h2>
            <div class="chart-card__canvas-wrap">
                <canvas id="chart-solicituds-estat" aria-describedby="chart-solicituds-estat-alt"></canvas>
            </div>
            <p id="chart-solicituds-estat-alt" class="sr-only">
                @foreach ($estatsEtiquetes as $estat => $etiqueta)
                    {{ $etiqueta }}: {{ $solicitudsPerEstat[$estat] ?? 0 }}.
                @endforeach
            </p>
            <p id="chart-solicituds-estat-empty" class="chart-card__empty" hidden>Encara no hi ha cap sol·licitud.</p>
        </div>

        <div class="card chart-card">
            <h2 class="chart-card__title">Sol·licituds per servei</h2>
            <div class="chart-card__canvas-wrap">
                <canvas id="chart-solicituds-servei" aria-describedby="chart-solicituds-servei-alt"></canvas>
            </div>
            <p id="chart-solicituds-servei-alt" class="sr-only">
                @forelse ($solicitudsPerServei as $servei => $total)
                    {{ $servei }}: {{ $total }}.
                @empty
                    Encara no hi ha cap sol·licitud.
                @endforelse
            </p>
            <p id="chart-solicituds-servei-empty" class="chart-card__empty" hidden>Encara no hi ha cap sol·licitud.</p>
        </div>

        <div class="card chart-card">
            <h2 class="chart-card__title">Consentiments de les famílies</h2>
            <div class="chart-card__canvas-wrap">
                <canvas id="chart-consentiments" aria-describedby="chart-consentiments-alt"></canvas>
            </div>
            <p id="chart-consentiments-alt" class="sr-only">
                @foreach ($consentiments as $etiqueta => $total)
                    {{ $etiqueta }}: {{ $total }}.
                @endforeach
            </p>
            <p id="chart-consentiments-empty" class="chart-card__empty" hidden>Encara no hi ha cap família.</p>
        </div>

        <div class="card chart-card chart-card--wide">
            <h2 class="chart-card__title">Sol·licituds per mes (últims 8 mesos)</h2>
            <div class="chart-card__canvas-wrap">
                <canvas id="chart-solicituds-mes" aria-describedby="chart-solicituds-mes-alt"></canvas>
            </div>
            <p id="chart-solicituds-mes-alt" class="sr-only">
                @foreach ($solicitudsPerMes as $mes => $total)
                    {{ $mes }}: {{ $total }}.
                @endforeach
            </p>
            <p id="chart-solicituds-mes-empty" class="chart-card__empty" hidden>Encara no hi ha cap sol·licitud en els últims 8 mesos.</p>
        </div>
    </div>

    <script>
        window.dashboardData = {
            estatsEtiquetes: @json($estatsEtiquetes),
            solicitudsPerEstat: @json($solicitudsPerEstat),
            solicitudsPerServei: @json($solicitudsPerServei),
            solicitudsPerMes: @json($solicitudsPerMes),
            consentiments: @json($consentiments),
            familiesCount: @json($familiesCount),
        };
    </script>
    @vite('resources/js/admin-dashboard.js')
@endsection
