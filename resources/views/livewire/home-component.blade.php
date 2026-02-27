{{-- resources/views/livewire/home-component.blade.php --}}
<div class="container-fluid default-dashboard">

    @include('livewire.shared.filters')

    {{-- ===== 4 CARDS ===== --}}
    <div class="row g-3">
        @foreach($cards as $c)
            <div class="col-xxl-3 col-xl-3 col-lg-6 col-md-6">
                <div class="card o-hidden">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between mb-2">
                            <div>
                                <h5 class="mb-1">{{ $c['title'] }}</h5>
                                <div class="text-muted small">
                                    Total records: <b>{{ number_format($c['total'] ?? 0) }}</b>
                                </div>
                            </div>
                            <div class="text-end">
                                <i class="{{ $c['icon'] ?? 'fa fa-circle' }} fa-2x"></i>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Ongoing</span>
                            <span><b>{{ number_format($c['ongoing'] ?? 0) }}</b> ({{ $c['ongoing_pct'] ?? 0 }}%)</span>
                        </div>
                        <div class="progress mb-2" style="height:8px;">
                            <div class="progress-bar bg-warning" role="progressbar"
                                 style="width: {{ $c['ongoing_pct'] ?? 0 }}%"></div>
                        </div>

                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Completed</span>
                            <span><b>{{ number_format($c['completed'] ?? 0) }}</b> ({{ $c['completed_pct'] ?? 0 }}%)</span>
                        </div>
                        <div class="progress mb-0" style="height:8px;">
                            <div class="progress-bar bg-success" role="progressbar"
                                 style="width: {{ $c['completed_pct'] ?? 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ===== FINANCE TABLE ===== --}}
    <div class="row g-3 mt-1">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Financial Summary (Multi-Currency)</h4>
                </div>
                <div class="card-body">
                    @php
                        $currencies = collect(array_keys($plannedByCurrency))
                            ->merge(array_keys($requestedByCurrency))
                            ->merge(array_keys($disbursedByCurrency))
                            ->merge(array_keys($expenditureByCurrency))
                            ->merge(array_keys($balanceByCurrency))
                            ->unique()
                            ->values();
                    @endphp

                    <div class="table-responsive custom-scrollbar">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th style="width:120px;">Currency</th>
                                    <th>Planned</th>
                                    <th>Requested</th>
                                    <th>Disbursed</th>
                                    <th>Expenditure</th>
                                    <th>Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($currencies as $cur)
                                    <tr>
                                        <td><b>{{ $cur }}</b></td>
                                        <td>{{ number_format((float)($plannedByCurrency[$cur] ?? 0), 2) }}</td>
                                        <td>{{ number_format((float)($requestedByCurrency[$cur] ?? 0), 2) }}</td>
                                        <td>{{ number_format((float)($disbursedByCurrency[$cur] ?? 0), 2) }}</td>
                                        <td>{{ number_format((float)($expenditureByCurrency[$cur] ?? 0), 2) }}</td>
                                        <td>{{ number_format((float)($balanceByCurrency[$cur] ?? 0), 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted">No finance data</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- ===== CHARTS ===== --}}
    <div class="row g-3">
        <div class="col-xl-8">
            <div class="card o-hidden">
                <div class="card-header">
                    <h4 class="mb-0">Financial Performance (Last 7 Months)</h4>
                </div>
                <div class="card-body">
                    <div id="chartFinancialBar" style="height:330px;"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Strategic vs Other</h4>
                </div>
                <div class="card-body">
                    <div id="chartStrategicPie" style="height:330px;"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Financing Modality (Amount + Count) ===== --}}
    <div class="row g-3 mt-1">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Financing Modality (Amount + Count)</h4>
                    <small class="text-muted">Amounts are shown in Billions (Bn) so small modalities are visible</small>
                </div>
                <div class="card-body">
                    <div style="overflow-x:auto;">
                        <div id="chartFinancingModality" style="min-width:1100px;height:440px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Donut per category ===== --}}
    <div class="row">
        @foreach($modalityCharts as $title => $chart)
            @php $chartId = 'modality_' . \Illuminate\Support\Str::slug($title, '_'); @endphp
            <div class="col-xl-6 col-lg-6 col-md-12 mb-3">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{ $title }} – Financing Modality</h5>
                    </div>
                    <div class="card-body">
                        <div id="{{ $chartId }}" style="height:320px;"></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ===== Sector Summary ===== --}}
    <div class="row g-3">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Sector Summary</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive custom-scrollbar">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th>Sector</th>
                                    <th style="width:110px;">Total</th>
                                    <th style="width:110px;">Ongoing</th>
                                    <th style="width:110px;">Completed</th>
                                    <th style="width:170px;">Planned</th>
                                    <th style="width:170px;">Disbursed</th>
                                    <th style="width:200px;">% Disbursed</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sectorSummary as $r)
                                    @php
                                        $planned = (float)($r->planned ?? 0);
                                        $disbursed = (float)($r->disbursed ?? 0);
                                        $pct = $planned > 0 ? round(($disbursed / $planned) * 100, 1) : 0;
                                        $pctBar = max(0, min(100, $pct));
                                        $pctClass = $pct >= 80 ? 'bg-success' : ($pct >= 40 ? 'bg-warning' : 'bg-danger');
                                    @endphp
                                    <tr>
                                        <td>{{ $r->sector }}</td>
                                        <td>{{ number_format((int)$r->total) }}</td>
                                        <td>{{ number_format((int)$r->ongoing) }}</td>
                                        <td>{{ number_format((int)$r->completed) }}</td>
                                        <td>{{ number_format($planned, 2) }}</td>
                                        <td>{{ number_format($disbursed, 2) }}</td>
                                        <td>
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <span class="badge {{ $pctClass }}">{{ $pct }}%</span>
                                            </div>
                                            <div class="progress" style="height: 10px;">
                                                <div class="progress-bar {{ $pctClass }}" style="width: {{ $pctBar }}%;"></div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="text-center text-muted">No sector data</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script src="{{ asset('assets/js/chart/apex-chart/apex-chart.js') }}"></script>

<script>
(function () {
    let chartBar = null;
    let chartPie = null;
    let chartModality = null;
    const donutCharts = {};

    function destroyChart(ch) {
        try { if (ch) ch.destroy(); } catch (e) {}
        return null;
    }

    function wrapLabel(str, maxLen = 18) {
        if (!str) return '';
        str = String(str);

        if (str.includes(' (')) {
            const parts = str.split(' (');
            return [parts[0], '(' + parts.slice(1).join(' (')].join('\n');
        }

        const words = str.split(' ');
        let line = '';
        const out = [];
        words.forEach(w => {
            if ((line + ' ' + w).trim().length > maxLen) {
                out.push(line.trim());
                line = w;
            } else {
                line += ' ' + w;
            }
        });
        if (line.trim()) out.push(line.trim());
        return out.join('\n');
    }

    function renderAll() {
        // ===== Financial Bar =====
        const months = @json($chartMonths);
        const planned = @json($chartPlanned);
        const disbursed = @json($chartDisbursed);

        chartBar = destroyChart(chartBar);
        const elBar = document.querySelector("#chartFinancialBar");
        if (elBar) {
            const optBar = {
                series: [
                    { name: "Planned", data: planned },
                    { name: "Disbursed", data: disbursed },
                ],
                chart: { type: 'bar', height: 330, toolbar: { show: false } },
                xaxis: { categories: months },
                dataLabels: { enabled: false },
                plotOptions: { bar: { columnWidth: '45%', borderRadius: 4 } },
                tooltip: { y: { formatter: (v) => Number(v || 0).toLocaleString() } }
            };
            chartBar = new ApexCharts(elBar, optBar);
            chartBar.render();
        }

        // ===== Strategic Pie =====
        const pieLabels = @json($pieLabels);
        const pieSeries = @json($pieSeries);

        chartPie = destroyChart(chartPie);
        const elPie = document.querySelector("#chartStrategicPie");
        if (elPie) {
            const optPie = {
                series: pieSeries,
                labels: pieLabels,
                chart: { type: 'pie', height: 330 },
                legend: { position: 'bottom' },
                tooltip: { y: { formatter: (v) => Number(v || 0).toLocaleString() } }
            };
            chartPie = new ApexCharts(elPie, optPie);
            chartPie.render();
        }

        // ===== Financing Modality (Amount + Count) =====
        const labels = @json($modalityLabels);
        const amountRaw = @json($modalitySeries);
        const countSeries = @json($modalityCountSeries);

        const SCALE = 1_000_000_000; // show in Billions
        const amountBn = (amountRaw || []).map(v => Number(v || 0) / SCALE);

        chartModality = destroyChart(chartModality);
        const elMod = document.querySelector("#chartFinancingModality");
        if (elMod) {
            const optMod = {
                chart: { type: 'line', height: 440, toolbar: { show: false }, zoom: { enabled: false } },
                series: [
                    { name: 'Planned Amount (Bn)', type: 'column', data: amountBn },
                    { name: 'Number of Items', type: 'line', data: (countSeries || []).map(v => Number(v || 0)) }
                ],
                plotOptions: { bar: { columnWidth: '55%', borderRadius: 4 } },
                stroke: { width: [0, 3] },
                dataLabels: { enabled: false },
                grid: { padding: { bottom: 40 } },
                xaxis: {
                    categories: labels || [],
                    tickPlacement: 'on',
                    labels: {
                        rotate: -35,
                        rotateAlways: true,
                        trim: false,
                        hideOverlappingLabels: false,
                        minHeight: 80,
                        formatter: (val) => wrapLabel(val, 18)
                    },
                    tooltip: { enabled: false }
                },
                yaxis: [
                    {
                        title: { text: 'Amount (Billions)' },
                        labels: { formatter: (v) => Number(v || 0).toLocaleString(undefined, { maximumFractionDigits: 1 }) }
                    },
                    {
                        opposite: true,
                        title: { text: 'Count' },
                        labels: { formatter: (v) => Math.round(v || 0) }
                    }
                ],
                tooltip: {
                    shared: true,
                    intersect: false,
                    y: [
                        {
                            // Tooltip shows original amount (not scaled)
                            formatter: function (_val, opts) {
                                const i = opts.dataPointIndex;
                                const raw = Number(amountRaw?.[i] || 0);
                                return raw.toLocaleString(undefined, { maximumFractionDigits: 0 });
                            }
                        },
                        { formatter: (v) => Math.round(v || 0) }
                    ]
                },
                legend: { position: 'bottom' }
            };

            chartModality = new ApexCharts(elMod, optMod);
            chartModality.render();
        }

        // ===== Donuts per type =====
        const charts = @json($modalityCharts);
        Object.keys(charts || {}).forEach((key) => {
            const slug = key.toLowerCase().replace(/\s+/g,'_').replace(/[^a-z0-9_]/g,'');
            const elId = '#modality_' + slug;

            const lbls = charts[key].labels || [];
            const srs = charts[key].series || [];

            if (donutCharts[elId]) donutCharts[elId] = destroyChart(donutCharts[elId]);

            const el = document.querySelector(elId);
            if (el) {
                const opt = {
                    series: srs,
                    labels: lbls,
                    chart: { type: 'donut', height: 320 },
                    legend: { position: 'bottom' },
                    tooltip: { y: { formatter: (v) => Number(v||0).toLocaleString() } }
                };
                donutCharts[elId] = new ApexCharts(el, opt);
                donutCharts[elId].render();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', renderAll);

    // re-render after Livewire refresh
    document.addEventListener('livewire:init', () => {
        Livewire.on('dashboard-updated', () => {
            setTimeout(renderAll, 30);
        });
    });
})();
</script>
@endpush
