<div class="container-fluid default-dashboard">

    @include('livewire.shared.filters')

    {{-- ========= KPI CARDS ========= --}}
    <div class="row g-3">
        @foreach($cards as $c)
            <div class="col-xxl-3 col-xl-3 col-lg-6 col-md-6">
                <div class="card o-hidden">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between">
                            <div>
                                <h5 class="mb-1">{{ $c['title'] }}</h5>
                                <div class="text-muted small">{{ $c['subtitle'] ?? '' }}</div>
                            </div>
                            <div class="text-end">
                                <i class="{{ $c['icon'] ?? 'fa fa-circle' }} fa-2x"></i>
                            </div>
                        </div>

                        <div class="mt-2">
                            <h3 class="mb-0">{{ is_numeric($c['value']) ? number_format($c['value']) : $c['value'] }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ========= MAP + STATUS ========= --}}
    <div class="row g-3 mt-1">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h4 class="mb-0">Project Monitoring Map</h4>
                    <div class="small text-muted">Markers: On Track / At Risk / Off Track / Completed</div>
                </div>
                <div class="card-body">
                    <div wire:ignore id="meMap" style="height:420px;border-radius:8px;"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Status Breakdown</h4>
                </div>
                <div class="card-body">
                    <div id="chartStatusDonut" style="height:420px;"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ========= PROGRESS + TIMELINESS ========= --}}
    <div class="row g-3 mt-1">
        <div class="col-xl-6">
            <div class="card o-hidden">
                <div class="card-header">
                    <h4 class="mb-0">Progress Distribution</h4>
                </div>
                <div class="card-body">
                    <div id="chartProgressBuckets" style="height:320px;"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card o-hidden">
                <div class="card-header">
                    <h4 class="mb-0">Planned vs Actual Milestones (Last 7 Months)</h4>
                </div>
                <div class="card-body">
                    <div id="chartMilestones" style="height:320px;"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ========= TABLES: DELAYS + STALE UPDATES ========= --}}
    <div class="row g-3 mt-1">
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Top 10 Delayed Items</h4>
                    <small class="text-muted">Based on due date + progress &lt; 100%</small>
                </div>
                <div class="card-body">
                    <div class="table-responsive custom-scrollbar">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th>Project</th>
                                    <th style="width:120px;">Due</th>
                                    <th style="width:90px;">Late</th>
                                    <th style="width:90px;">%</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topDelayed as $r)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $r['name'] }}</div>
                                            <div class="text-muted small">{{ $r['code'] }} • {{ $r['type'] }}</div>
                                        </td>
                                        <td>{{ $r['due_date'] }}</td>
                                        <td><span class="badge bg-danger">{{ $r['days_late'] }}d</span></td>
                                        <td>{{ $r['progress'] }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted">No delayed items found</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Projects Missing Updates</h4>
                    <small class="text-muted">Updated 30+ days ago</small>
                </div>
                <div class="card-body">
                    <div class="table-responsive custom-scrollbar">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th>Project</th>
                                    <th style="width:140px;">Last Update</th>
                                    <th style="width:90px;">Age</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($missingUpdates as $r)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $r['name'] }}</div>
                                            <div class="text-muted small">{{ $r['code'] }} • {{ $r['type'] }}</div>
                                        </td>
                                        <td>{{ $r['last_update'] }}</td>
                                        <td><span class="badge bg-warning">{{ $r['age_days'] }}d</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted">No stale items</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ========= ALIGNMENT / SDG + OPTIONAL INDICATORS ========= --}}
    <div class="row g-3 mt-1">
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">SDG Coverage (Top 10)</h4>
                    <small class="text-muted">Auto-displays if SDG column exists in concept_notes</small>
                </div>
                <div class="card-body">
                    @if(!empty($sdgLabels))
                        <div id="chartSdg" style="height:320px;"></div>
                    @else
                        <div class="text-muted">SDG field not detected (add column like <b>sdg</b> or <b>sdgs</b> to concept_notes).</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Top Indicators (Optional)</h4>
                    <small class="text-muted">Auto-shows if project_indicators/indicators table exists</small>
                </div>
                <div class="card-body">
                    @if(!empty($indicatorTop))
                        <div class="table-responsive custom-scrollbar">
                            <table class="table table-bordered table-hover align-middle mb-0">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Indicator</th>
                                        <th style="width:90px;">Base</th>
                                        <th style="width:90px;">Target</th>
                                        <th style="width:90px;">Ach</th>
                                        <th style="width:120px;">%</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($indicatorTop as $i)
                                        @php
                                            $pct = (float)($i['pct'] ?? 0);
                                            $cls = $pct >= 80 ? 'bg-success' : ($pct >= 50 ? 'bg-warning' : 'bg-danger');
                                        @endphp
                                        <tr>
                                            <td>{{ $i['name'] }}</td>
                                            <td>{{ $i['baseline'] }}</td>
                                            <td>{{ $i['target'] }}</td>
                                            <td>{{ $i['achieved'] }}</td>
                                            <td>
                                                <span class="badge {{ $cls }}">{{ $pct }}%</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-muted">Indicators table not found. Create <b>project_indicators</b> later to enable results-based M&E.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ========= OPTIONAL RISKS ========= --}}
    <div class="row g-3 mt-1">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Top Risks (Optional)</h4>
                    <small class="text-muted">Auto-shows if project_risks/risks table exists</small>
                </div>
                <div class="card-body">
                    @if(!empty($riskTop))
                        <div class="table-responsive custom-scrollbar">
                            <table class="table table-bordered table-hover align-middle mb-0">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Risk</th>
                                        <th style="width:160px;">Category</th>
                                        <th style="width:90px;">Score</th>
                                        <th style="width:140px;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($riskTop as $r)
                                        <tr>
                                            <td>{{ $r['title'] }}</td>
                                            <td>{{ $r['category'] }}</td>
                                            <td><span class="badge bg-danger">{{ $r['score'] }}</span></td>
                                            <td>{{ $r['status'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-muted">Risks table not found. Create <b>project_risks</b> later to enable risk matrix & escalation.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>

@push('styles')
    {{-- Leaflet --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
<script src="{{ asset('assets/js/chart/apex-chart/apex-chart.js') }}"></script>

{{-- Leaflet --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
(function () {
    let chartStatus = null;
    let chartBuckets = null;
    let chartMilestones = null;
    let chartSdg = null;

    let map = null;
    let markerLayer = null;

    function destroyChart(ch){ try{ if(ch) ch.destroy(); }catch(e){} return null; }

    function bucketColor(bucket){
        // match backend buckets
        if(bucket === 'completed') return '#2563eb'; // blue
        if(bucket === 'off_track') return '#dc2626'; // red
        if(bucket === 'at_risk') return '#f59e0b';   // amber
        return '#16a34a'; // green
    }

    function initMap(markers){
        const el = document.getElementById('meMap');
        if(!el) return;

        if(!map){
            // Zanzibar-ish default view (safe fallback)
            map = L.map('meMap').setView([-6.1659, 39.2026], 9);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            markerLayer = L.layerGroup().addTo(map);
        }

        markerLayer.clearLayers();

        (markers || []).forEach(m => {
            const color = bucketColor(m.bucket);

            const icon = L.divIcon({
                className: "me-dot",
                html: `<div style="
                    width:14px;height:14px;border-radius:50%;
                    background:${color};
                    border:2px solid #fff;
                    box-shadow:0 0 0 2px rgba(0,0,0,0.15);
                "></div>`,
                iconSize: [14,14],
                iconAnchor: [7,7]
            });

            const popup = `
                <div style="min-width:240px">
                    <div style="font-weight:700;margin-bottom:4px">${m.name || ''}</div>
                    <div style="font-size:12px;color:#6b7280;margin-bottom:6px">${m.code || ''} • ${m.type || ''}</div>
                    <div style="font-size:13px">
                        <div><b>Progress:</b> ${m.progress}%</div>
                        <div><b>Status:</b> ${String(m.bucket).replace('_',' ')}</div>
                        <div><b>Due:</b> ${m.due_date || 'N/A'}</div>
                        <div><b>Last update:</b> ${m.updated_at || 'N/A'}</div>
                        <div><b>Location:</b> ${m.region || ''} ${m.district ? ' / ' + m.district : ''}</div>
                    </div>
                </div>
            `;

            L.marker([m.lat, m.lng], {icon}).bindPopup(popup).addTo(markerLayer);
        });

        // Fit bounds if we have markers
        if((markers||[]).length > 0){
            const bounds = L.latLngBounds(markers.map(m => [m.lat, m.lng]));
            map.fitBounds(bounds, {padding:[30,30]});
        }
    }

    function renderCharts(){
        // Status donut
        const statusLabels = @json($statusLabels);
        const statusSeries = @json($statusSeries);

        chartStatus = destroyChart(chartStatus);
        const el1 = document.querySelector('#chartStatusDonut');
        if(el1){
            chartStatus = new ApexCharts(el1, {
                chart: { type: 'donut', height: 420 },
                labels: statusLabels,
                series: statusSeries,
                legend: { position: 'bottom' },
                dataLabels: { enabled: false },
                tooltip: { y: { formatter: v => Number(v||0).toLocaleString() } }
            });
            chartStatus.render();
        }

        // Progress buckets
        const bucketLabels = @json($progressBucketsLabels);
        const bucketSeries = @json($progressBucketsSeries);

        chartBuckets = destroyChart(chartBuckets);
        const el2 = document.querySelector('#chartProgressBuckets');
        if(el2){
            chartBuckets = new ApexCharts(el2, {
                chart: { type: 'bar', height: 320, toolbar: { show: false } },
                series: [{ name: 'Projects', data: bucketSeries }],
                xaxis: { categories: bucketLabels },
                dataLabels: { enabled: false },
                plotOptions: { bar: { borderRadius: 4, columnWidth: '55%' } },
                tooltip: { y: { formatter: v => Number(v||0).toLocaleString() } }
            });
            chartBuckets.render();
        }

        // Milestones
        const months = @json($months);
        const planned = @json($plannedMilestones);
        const actual  = @json($actualMilestones);

        chartMilestones = destroyChart(chartMilestones);
        const el3 = document.querySelector('#chartMilestones');
        if(el3){
            chartMilestones = new ApexCharts(el3, {
                chart: { type: 'line', height: 320, toolbar: { show: false } },
                series: [
                    { name: 'Planned Due', data: planned },
                    { name: 'Actual Completed', data: actual }
                ],
                stroke: { width: 3 },
                dataLabels: { enabled: false },
                xaxis: { categories: months },
                tooltip: { y: { formatter: v => Number(v||0).toLocaleString() } },
                legend: { position: 'bottom' }
            });
            chartMilestones.render();
        }

        // SDG bar (optional)
        const sdgLabels = @json($sdgLabels);
        const sdgSeries = @json($sdgSeries);

        chartSdg = destroyChart(chartSdg);
        const el4 = document.querySelector('#chartSdg');
        if(el4 && (sdgLabels||[]).length){
            chartSdg = new ApexCharts(el4, {
                chart: { type: 'bar', height: 320, toolbar: { show: false } },
                series: [{ name: 'Count', data: sdgSeries }],
                xaxis: { categories: sdgLabels },
                dataLabels: { enabled: false },
                plotOptions: { bar: { borderRadius: 4, columnWidth: '55%' } },
                tooltip: { y: { formatter: v => Number(v||0).toLocaleString() } }
            });
            chartSdg.render();
        }

        // Map
        const markers = @json($mapMarkers);
        initMap(markers);
    }

    document.addEventListener('DOMContentLoaded', () => {
        renderCharts();
    });

    document.addEventListener('livewire:init', () => {
        Livewire.on('me-dashboard-updated', () => {
            setTimeout(() => renderCharts(), 50);
        });
    });

})();
</script>
@endpush
