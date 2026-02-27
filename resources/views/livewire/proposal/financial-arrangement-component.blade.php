<div>
    <form class="row g-3 needs-validation" novalidate>

        <div class="col-xxl-12">
            <div class="card-wrapper border rounded-3 checkbox-checked">
                <h3 class="sub-title">Select your Financing Modality</h3>

                <div class="radio-form">
                    @php
                        $options = [
                            'SMZ Central' => 'Zanzibar Government (SMZ Central)',
                            'SMZ LGAs' => 'Zanzibar Government (SMZ LGAs)',
                            'SMZ & Donor Loan' => 'Zanzibar Government & Donor (DP)-Loan',
                            'SMZ & Donor Grant' => 'Zanzibar Government & Donor (DP)- Grant',
                            'Donor Grant' => "Donors’ Funds (Grant)",
                            'Donor Loan' => "Donors’ Funds (Loan)",
                            'Investment' => 'Private Sector Investment',
                            'PPP' => 'Public-Private Partnership (PPP)',
                            'NGO' => 'Private Foundations (NGO)',
                        ];
                    @endphp

                    @foreach($options as $val => $label)
                        @php $id = 'fin_' . \Illuminate\Support\Str::slug($val, '_'); @endphp
                        <div class="form-check">
                            <input
                                class="form-check-input"
                                id="{{ $id }}"
                                type="radio"
                                value="{{ $val }}"
                                name="financingModality"
                                wire:model="financingModality"
                            >
                            <label class="form-check-label" for="{{ $id }}">{{ $label }}</label>
                        </div>
                    @endforeach

                    @error('financingModality')
                        <div class="mt-1 text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <select wire:model="currency_type" class="form-select @error('currency_type') is-invalid @enderror">
                <option value="">--- Select Currency ---</option>
                <option value="TZS">TZS</option>
                <option value="Dollar">Dollar ($)</option>
            </select>
            @error('currency_type')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        {{-- Total Project Cost --}}
        <div class="col-xxl-12 col-sm-12">
            <label class="form-label" for="totalProjectCostInput">
                Total Project Cost <span class="txt-danger">*</span>
            </label>

            <input
                class="form-control @error('totalProjectCost') is-invalid @enderror"
                id="totalProjectCostInput"
                type="text"
                inputmode="numeric"
                placeholder="Enter Total Project Cost"
                value="{{ $totalProjectCost }}"
            >

            @error('totalProjectCost')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        {{-- CKEditor textarea (wire:ignore is MUST) --}}
        <div class="col-12" wire:ignore>
            <label class="form-label" for="tentativeEditor">Tentative Financing Arrangement <span class="txt-danger">*</span></label>

            <textarea
                class="form-control"
                id="tentativeEditor"
                rows="8"
                placeholder="State and justify the proposed budget... (350 words maximum)" style="border:2px solid black !important;"
            >{!! $tentativeFinancingArrangement !!}</textarea>
        </div>

        @error('tentativeFinancingArrangement')
            <div class="col-12">
                <span class="text-danger">{{ $message }}</span>
            </div>
        @enderror

        <div class="col-12 text-end">
            {{-- IMPORTANT: not submit, we trigger Livewire manually after syncing CKEditor --}}
            <button type="button" class="btn btn-primary" id="btnSaveFinance">
                <i class="fa fa-save"></i>
                {{ $editFinanceId ? 'Update' : 'Save' }}
            </button>

            @if($editFinanceId)
                <button type="button" class="btn btn-secondary" wire:click="resetFinanceForm">
                    Cancel Edit
                </button>
            @endif

            @if($type == "National Concept Note")
                <button type="button" class="btn btn-info" wire:click="ConceptFinish">Finish</button>
            @endif
        </div>

        {{-- LIST TABLE --}}
        <div class="col-12">
            <div class="card mt-3">
                <div class="card-header">
                    <strong>Financing Records</strong>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th style="width:55px;">#</th>
                                <th>Modality</th>
                                <th style="width:110px;">Currency</th>
                                <th style="width:170px;">Total Cost</th>
                                <th>Tentative Arrangement</th>
                                <th style="width:160px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($financeRows as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $row->financing_modality }}</td>
                                    <td>{{ $row->currency_type }}</td>
                                    <td class="text-end">
                                        {{ number_format((int)$row->total_project_cost) }}
                                    </td>
                                    <td>
                                        {!! \Illuminate\Support\Str::limit(strip_tags($row->tentative_financing_arrangement), 120) !!}
                                    </td>
                                    <td class="text-nowrap">
                                        <button type="button"
                                            class="btn btn-sm btn-warning"
                                            wire:click="editFinance({{ $row->id }})">
                                            <i class="fa fa-edit"></i> Edit
                                        </button>

                                        <button type="button"
                                            class="btn btn-sm btn-danger"
                                            wire:click="deleteFinance({{ $row->id }})"
                                            onclick="return confirm('Delete this finance record?')">
                                            <i class="fa fa-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        No financing record added yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </form>
</div>

@push('scripts')
    <script src="{{ asset('assets/js/editor/ckeditor/ckeditor.js') }}"></script>

    <script>
        document.addEventListener('livewire:init', () => {
            const componentId = @json($this->getId());
            const component = () => window.Livewire?.find(componentId);

            const editorId = 'tentativeEditor';
            const moneyInput = () => document.getElementById('totalProjectCostInput');

            // ===== Money formatter =====
            const formatMoney = (val) => {
                val = (val || '').toString().replace(/\D/g, '');
                if (!val) return '';
                return parseInt(val, 10).toLocaleString('en-US');
            };

            const bindMoney = () => {
                const el = moneyInput();
                if (!el) return;

                // Always format current value after Livewire render
                el.value = formatMoney(el.value);

                if (el.dataset.bound) return;
                el.dataset.bound = "1";

                el.addEventListener('input', (e) => {
                    e.target.value = formatMoney(e.target.value);
                }, { passive: true });
            };

            // ===== CKEditor init =====
            const initEditor = () => {
                const el = document.getElementById(editorId);
                if (!el || !window.CKEDITOR) return;

                if (!CKEDITOR.instances[editorId]) {
                    CKEDITOR.replace(editorId);
                }
            };

            // When editing a row, we must set editor content after Livewire updates
            const syncEditorFromTextarea = () => {
                if (window.CKEDITOR && CKEDITOR.instances[editorId]) {
                    const txt = document.getElementById(editorId)?.value ?? '';
                    CKEDITOR.instances[editorId].setData(txt);
                }
            };

            initEditor();
            bindMoney();

            // ===== Save Button =====
            const btn = document.getElementById('btnSaveFinance');
            if (btn && !btn.dataset.bound) {
                btn.dataset.bound = "1";

                btn.addEventListener('click', async () => {
                    const c = component();
                    if (!c) return;

                    // get editor html
                    let html = '';
                    if (window.CKEDITOR && CKEDITOR.instances[editorId]) {
                        html = CKEDITOR.instances[editorId].getData();
                    } else {
                        html = document.getElementById(editorId)?.value || '';
                    }

                    const cost = moneyInput()?.value || '';

                    c.set('tentativeFinancingArrangement', html);
                    c.set('totalProjectCost', cost);

                    c.call('SaveProjectFinance');
                });
            }

            // keep everything alive after Livewire DOM updates
            Livewire.hook('message.processed', () => {
                initEditor();
                bindMoney();
                syncEditorFromTextarea();
            });
        });
    </script>
@endpush
