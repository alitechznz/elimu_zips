<div class="container-fluid">

    @php
        $headerClass = "bg-info bg-opacity-25 text-dark";
        $optionalDocName = "Construction Drawing";
        $progress = ($totalSteps > 0) ? round(($step / $totalSteps) * 100) : 0;
        $fmt = fn($v, $dec=0) => number_format((float)($v ?? 0), $dec, '.', ',');
    @endphp

    <style>
        .faint-readonly-input{
            background:#f3f7ff !important;
            color:#3b3b3b !important;
            border:1px solid #d6e3ff !important;
        }
        .faint-readonly-label{ color:#6b7280; }
        #zanzibarMap { height: 420px; width:100%; border-radius: 10px; }
    </style>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    {{-- Progress --}}
    <div class="mb-3">
        <div class="progress" style="height: 8px;">
            <div class="progress-bar" role="progressbar" style="width: {{ $progress }}%"></div>
        </div>
        <div class="small text-muted mt-1">Step {{ $step }} of {{ $totalSteps }}</div>
    </div>

    {{-- Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- ===================== STEP 1: PROJECT TYPE ===================== --}}
    @if($step === 1)
        <div class="card mb-4">
            <div class="card-header {{ $headerClass }} d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Select Project Type</h5>
                @if($project_type)
                    <span class="badge bg-primary">{{ strtoupper($project_type) }}</span>
                @endif
            </div>
            <div class="card-body">
                <select wire:model="project_type" class="form-select">
                    <option value="">-- Select Project Type --</option>
                    @foreach($projectTypes as $k => $v)
                        <option value="{{ $k }}">{{ $v }}</option>
                    @endforeach
                </select>
                @error('project_type') <small class="text-danger">{{ $message }}</small> @enderror

                @if($project_type)
                    <div class="mt-3 d-flex justify-content-end">
                        <button type="button" class="btn btn-outline-danger btn-sm" wire:click="changeProjectType">
                            Change Project Type
                        </button>
                    </div>
                    <div class="small text-muted mt-2">
                        Project Type is saved; you can change it anytime using the button above.
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- ===================== STEP 2: ATTACHMENTS ===================== --}}
    @if($step === 2)
        <div class="card mb-4">
            <div class="card-header {{ $headerClass }} d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Upload Required Documents</h5>
                <span class="badge bg-primary">{{ strtoupper($project_type ?: '-') }}</span>
            </div>

            <div class="card-body">
                @if(!$project_type)
                    <div class="alert alert-warning mb-0">Please go back and select project type.</div>
                @else
                    <div class="row">
                        @foreach($requiredFiles as $index => $label)
                            @php
                                $isOptional = strtolower(trim($label)) === strtolower(trim($optionalDocName));
                            @endphp

                            <div class="col-md-6 mb-3" wire:key="reqfile-{{ $index }}">
                                <label class="form-label">
                                    {{ $label }}
                                    @if(!$isOptional)
                                        <span class="text-danger">*</span>
                                    @else
                                        <small class="text-muted">(Optional)</small>
                                    @endif
                                </label>

                                <input type="file" wire:model="attachments.{{ $index }}" class="form-control">

                                @error("attachments.$index")
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        @endforeach
                    </div>

                    <button type="button" wire:click="saveAttachments" class="btn btn-primary">
                        Upload Files
                    </button>

                    <div wire:loading wire:target="saveAttachments" class="mt-3">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" style="width:100%">
                                Uploading...
                            </div>
                        </div>
                    </div>
                @endif

                <hr class="my-4">

                <div class="row mt-2">
                    <div class="col-12">
                        <h5>List Of Uploaded Documents</h5>
                        @if($attachmentsList->count() == 0)
                            <div class="text-danger text-center mt-3">No uploaded documents yet.</div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm table-striped">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Type</th>
                                        <th>File</th>
                                        <th>Date</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($attachmentsList as $i => $att)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $att->file_type }}</td>
                                            <td><a href="{{ asset('storage/'.$att->attachment) }}" target="_blank">View</a></td>
                                            <td>{{ optional($att->created_at)->format('Y-m-d H:i') }}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    @endif

    {{-- ===================== STEP 3: FINANCIAL ===================== --}}
    @if($step === 3)
        <div class="card mb-3">
            <div class="card-header {{ $headerClass }} d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Add Financial Details</h5>
                <span class="badge bg-primary">PLANNED ACTIVITIES ONLY</span>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Activity <span class="text-danger">*</span></label>
                        <select wire:model.live="activity" class="form-select">
                            <option value="">-- Select Activity --</option>
                            @foreach($activities as $a)
                                <option value="{{ $a->id }}">{{ $a->activity_name }}</option>
                            @endforeach
                        </select>
                        @error('activity') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3 mt-2">
                        <label class="form-label faint-readonly-label">Planned Amount (TZS)</label>
                        <input class="form-control faint-readonly-input" value="{{ $fmt($planned_amount, 0) }}" readonly>
                    </div>

                    <div class="col-md-3 mt-2">
                        <label class="form-label faint-readonly-label">Expenditure Amount (TZS)</label>
                        <input class="form-control faint-readonly-input" value="{{ $fmt($expenditure_amount, 0) }}" readonly>
                    </div>

                    <div class="col-md-3 mt-2">
                        <label class="form-label faint-readonly-label">Balance Amount (TZS)</label>
                        <input class="form-control faint-readonly-input" value="{{ $fmt($balance_amount, 0) }}" readonly>
                    </div>

                    {{-- ✅ UPDATED Requested Amount --}}
                    <div class="col-md-3 mt-2">
                        <label class="form-label">Requested Amount (TZS) <span class="text-danger">*</span></label>

                        {{-- store numeric in livewire --}}
                        <input type="hidden" wire:model.live="amount">

                        {{-- IMPORTANT: prevent Livewire from re-rendering this input --}}
                        <div wire:ignore>
                            <input
                                id="amount_display"
                                class="form-control"
                                type="text"
                                inputmode="numeric"
                                autocomplete="off"
                                placeholder="e.g. 1,200,000"
                            >
                        </div>

                        @error('amount') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3 mt-2">
                        <label class="form-label faint-readonly-label">% Requested</label>
                        <input class="form-control faint-readonly-input"
                               value="{{ $percent_requested !== null ? number_format($percent_requested, 2) . '%' : '' }}"
                               readonly>
                    </div>

                    <div class="col-md-3 mt-2">
                        <label class="form-label">GFS Code <span class="text-danger">*</span></label>
                        <input class="form-control" wire:model="gfs_code">
                        @error('gfs_code') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3 mt-2">
                        <label class="form-label">Bank <span class="text-danger">*</span></label>
                        <select wire:model.live="bank_name" class="form-select">
                            <option value="">-- Select Bank --</option>
                            @foreach($banks as $k=>$v)
                                <option value="{{ $k }}">{{ $v }}</option>
                            @endforeach
                        </select>
                        @error('bank_name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3 mt-2">
                        <label class="form-label">Bank Account <span class="text-danger">*</span></label>
                        <input class="form-control" wire:model="bank_account">
                        @error('bank_account') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3 mt-2">
                        <label class="form-label">Latitude <span class="text-danger">*</span></label>
                        <input class="form-control faint-readonly-input" wire:model="gps_lat" readonly>
                        @error('gps_lat') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3 mt-2">
                        <label class="form-label">Longitude <span class="text-danger">*</span></label>
                        <input class="form-control faint-readonly-input" wire:model="gps_lng" readonly>
                        @error('gps_lng') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-12 mt-2 d-flex gap-2">
                        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#mapModal">
                            🗺️ Pick Location on Map
                        </button>

                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="useCurrentLocation(false)">
                            📍 Use Current Location
                        </button>

                        <button type="button" wire:click="saveFinancial" class="btn btn-success btn-sm ms-auto">
                            Add to Table
                        </button>
                    </div>
                </div>

                <hr class="my-4">

                <div class="row mt-2">
                    <div class="col-12">
                        <h5>Financial Items</h5>

                        @if(count($financials) == 0)
                            <div class="text-danger text-center mt-3">No financial records added yet.</div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm table-striped align-middle">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Outcome</th>
                                        <th>Output</th>
                                        <th>Activity</th>
                                        <th class="text-end">Requested (TZS)</th>
                                        <th class="text-end">%</th>
                                        <th>GFS</th>
                                        <th>Bank</th>
                                        <th>Account</th>
                                        <th>GPS</th>
                                        <th>Date</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($financials as $i => $f)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $f->outcome_name ?? $f->outcome_proposal_id }}</td>
                                            <td>{{ $f->output_name ?? $f->output_proposal_id }}</td>
                                            <td>{{ $f->activity_name ?? $f->activity_proposal_id }}</td>
                                            <td class="text-end">{{ number_format((float)$f->requested_amount, 0, '.', ',') }}</td>
                                            <td class="text-end">{{ $f->percent_requested !== null ? number_format($f->percent_requested, 2) . '%' : '' }}</td>
                                            <td>{{ $f->gfs_code }}</td>
                                            <td>{{ $f->bank_name }}</td>
                                            <td>{{ $f->bank_account }}</td>
                                            <td>{{ $f->gps_lat }}, {{ $f->gps_lng }}</td>
                                            <td>{{ \Carbon\Carbon::parse($f->created_at)->format('Y-m-d') }}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    @endif

    {{-- ===================== STEP 4: REVIEW + SUBMIT ===================== --}}
    @if($step === 4)
        <div class="card mb-4">
            <div class="card-header {{ $headerClass }}">
                <h5 class="mb-0">Review & Submit</h5>
            </div>
            <div class="card-body">
                <p><b>Project:</b> {{ $project_name }}</p>
                <p><b>Project Type:</b> {{ $projectTypes[$project_type] ?? '-' }}</p>
                <p><b>Uploaded Documents:</b> {{ $attachmentsList->count() }}</p>
                <p><b>Financial Records:</b> {{ count($financials) }}</p>
                <div class="alert alert-warning mb-0">
                    Please confirm everything is correct then click <b>Submit</b>.
                </div>
            </div>
        </div>
    @endif

    {{-- NAV --}}
    <div class="d-flex justify-content-between mt-3 mb-5">
        <button type="button" class="btn btn-outline-secondary" wire:click.prevent="goPrev" @disabled($step === 1)>
            ⬅ Previous
        </button>

        @if($step < $totalSteps)
            <button type="button" class="btn btn-primary" wire:click.prevent="goNext">
                Next ➜
            </button>
        @else
            <button type="button" class="btn btn-success" wire:click.prevent="submitRequest">
                ✅ Submit
            </button>
        @endif
    </div>

    {{-- MAP MODAL --}}
    <div class="modal fade" id="mapModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header {{ $headerClass }}">
                    <h5 class="modal-title">Pick Location (Zanzibar)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="d-flex gap-2 mb-2">
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="useCurrentLocation(true)">
                            📍 Use Current Location (Map)
                        </button>
                        <div class="small text-muted align-self-center">
                            Click on the map to drop a pin (only within Zanzibar).
                        </div>
                    </div>

                    <div id="zanzibarMap"></div>
                    <div class="mt-2 small">
                        <b>Selected:</b> <span id="pickedCoords">No point selected</span>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="applyPickedLocation()">Use Selected Location</button>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    function onlyDigits(str) {
        return (str || '').replace(/[^\d]/g, '');
    }
    function formatTZS(strDigits) {
        const n = onlyDigits(strDigits);
        if (!n) return '';
        return n.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }

    // ✅ bind safely (no duplicate listeners after Livewire rerender)
    function bindAmountInput() {
        const input = document.getElementById('amount_display');
        if (!input) return;

        if (input.dataset.bound === "1") return; // already bound
        input.dataset.bound = "1";

        // set initial from Livewire
        try {
            const v = @this.get('amount');
            input.value = v ? formatTZS(String(v)) : '';
        } catch (e) {}

        input.addEventListener('input', function () {
            const digits = onlyDigits(this.value);
            this.value = formatTZS(digits);

            @this.set('amount', digits ? Number(digits) : null);
            @this.call('refreshCalc'); // ✅ recalc % instantly
        });
    }

    document.addEventListener('livewire:init', () => {
        bindAmountInput();

        Livewire.hook('message.processed', () => {
            // keep displayed value synced when Livewire updates
            const input = document.getElementById('amount_display');
            if (input) {
                const v = @this.get('amount');
                input.value = v ? formatTZS(String(v)) : '';
            }
            bindAmountInput();
        });
    });

    // =========================
    // Map Picker (Leaflet)
    // =========================
    let zMap, zMarker, pickedLat = null, pickedLng = null;

    const ZNZ_BOUNDS = { minLat: -6.90, maxLat: -4.70, minLng: 38.80, maxLng: 40.90 };

    function isInsideZanzibar(lat, lng){
        return lat >= ZNZ_BOUNDS.minLat && lat <= ZNZ_BOUNDS.maxLat
            && lng >= ZNZ_BOUNDS.minLng && lng <= ZNZ_BOUNDS.maxLng;
    }

    function setPicked(lat, lng){
        pickedLat = Number(lat.toFixed(6));
        pickedLng = Number(lng.toFixed(6));

        const el = document.getElementById('pickedCoords');
        if (el) el.innerText = `${pickedLat}, ${pickedLng}`;

        if (zMarker) zMarker.setLatLng([pickedLat, pickedLng]);
        else zMarker = L.marker([pickedLat, pickedLng]).addTo(zMap);

        zMap.panTo([pickedLat, pickedLng]);
    }

    function applyPickedLocation(){
        if (pickedLat === null || pickedLng === null){
            alert("Please click on the map to select a location.");
            return;
        }
        @this.call('setGps', pickedLat, pickedLng);

        const modalEl = document.getElementById('mapModal');
        let modal = bootstrap.Modal.getInstance(modalEl);
        if (!modal) modal = new bootstrap.Modal(modalEl);
        modal.hide();
    }

    function useCurrentLocation(centerMap = false){
        if (!navigator.geolocation) return alert("Geolocation not supported.");

        navigator.geolocation.getCurrentPosition(
            (pos) => {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;

                if (!isInsideZanzibar(lat, lng)){
                    alert("Your current location seems outside Zanzibar. Please pick a point within Zanzibar on the map.");
                    if (centerMap && zMap) zMap.setView([-6.1659, 39.2026], 9);
                    return;
                }

                setPicked(lat, lng);

                if (!centerMap) {
                    @this.call('setGps', Number(lat.toFixed(6)), Number(lng.toFixed(6)));
                }
            },
            () => alert("Failed to get location. Allow location permission."),
            { enableHighAccuracy: true, timeout: 15000 }
        );
    }

    document.addEventListener('shown.bs.modal', function (event) {
        if (event.target.id !== 'mapModal') return;

        setTimeout(() => {
            if (!zMap) {
                zMap = L.map('zanzibarMap').setView([-6.1659, 39.2026], 9);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 18,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(zMap);

                zMap.on('click', function(e){
                    const lat = e.latlng.lat;
                    const lng = e.latlng.lng;

                    if (!isInsideZanzibar(lat, lng)){
                        alert("Please select a location within Zanzibar.");
                        return;
                    }
                    setPicked(lat, lng);
                });
            }

            const lwLat = @this.get('gps_lat');
            const lwLng = @this.get('gps_lng');

            if (lwLat && lwLng) {
                setPicked(parseFloat(lwLat), parseFloat(lwLng));
            } else {
                const el = document.getElementById('pickedCoords');
                if (el) el.innerText = 'No point selected';
                pickedLat = pickedLng = null;
                if (zMarker) { zMap.removeLayer(zMarker); zMarker = null; }
                zMap.setView([-6.1659, 39.2026], 9);
            }

            zMap.invalidateSize();
        }, 150);
    });
</script>
