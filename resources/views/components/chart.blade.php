{{--
    Usage: <x-chart type="column|bar|donut" :labels="[...]" :values="[...]" :title="__('...')" :category="__('Month')" />
    type="column" → vertical columns (time series), type="bar" → horizontal bars (categories),
    type="donut" → parts of a whole (max 5 slices, colours --chart-1 … --chart-5 in workspace.css).
--}}
@props(['type' => 'column', 'labels' => [], 'values' => [], 'title' => '', 'category' => '', 'series' => null])
@php
    $series = $series ?? __('Appointments');
    $total = array_sum($values);
    $hasData = $total > 0;
    $height = $type === 'bar' ? count($labels) * 44 + 16 : 260;
@endphp
<figure class="chart">
    @if($hasData && $type === 'donut')
        <div class="chart-donut">
            <div class="chart-canvas chart-donut-canvas">
                <canvas role="img" aria-label="{{ $title }}"
                    data-chart="{{ json_encode(['type' => $type, 'labels' => $labels, 'values' => $values, 'series' => $series]) }}"></canvas>
                <div class="chart-donut-total"><strong>{{ $total }}</strong><span>{{ $series }}</span></div>
            </div>
            <ul class="chart-legend">
                @foreach($labels as $i => $label)
                    <li>
                        <span class="chart-swatch" style="background: var(--chart-{{ $i + 1 }})"></span>
                        <span class="chart-legend-label">{{ $label }}</span>
                        <strong>{{ $values[$i] }}</strong>
                        <small>{{ round($values[$i] / $total * 100) }}%</small>
                    </li>
                @endforeach
            </ul>
        </div>
    @elseif($hasData)
        <div class="chart-canvas" style="height: {{ $height }}px">
            <canvas role="img" aria-label="{{ $title }}"
                data-chart="{{ json_encode(['type' => $type, 'labels' => $labels, 'values' => $values, 'series' => $series]) }}"></canvas>
        </div>
    @endif
    @if($hasData)
        <details class="chart-table">
            <summary>{{ __('View as table') }}</summary>
            <div class="workspace-table">
                <table>
                    <thead>
                        <tr>
                            <th>{{ $category }}</th>
                            <th>{{ $series }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($labels as $i => $label)
                            <tr>
                                <td>{{ $label }}</td>
                                <td>{{ $values[$i] ?? 0 }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </details>
    @else
        <p class="muted">{{ __('No appointment data to chart yet.') }}</p>
    @endif
</figure>
@once
    @push('scripts')
        <script src="{{ asset('js/vendor/chart.umd.min.js') }}"></script>
        <script src="{{ asset('js/charts.js') }}"></script>
    @endpush
@endonce
