<div>
    <div>
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col p-0">
                    <h3>Concept Note</h3>
                </div>
                <div class="col">
                    <a href="{{ route('concept-note-list') }}"  class="btn btn-sm btn-primary float-end">
                        <span class="fa fa-step-backward me-2"></span> Back
                    </a>
                </div>
            </div>
        </div>
    </div>


      </div>
      <!-- Container-fluid starts-->
      <div class="container-fluid">
        <div class="row">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title mt-4" id="modal-view-concept-note-label">Concept Note Details</h5>
                    <div class="modal-footer">
                        @can('print concept note')
                            <button wire:click="printReport" class="btn btn-secondary float-end mt-4">
                                <i class="fa fa-print"></i> Print
                            </button>
                            {{-- <button type="button" class="btn  btn-secondary" data-bs-dismiss="modal"><i class="fa fa-print"></i>Print</button> --}}
                        @endcan

                    </div>
                    {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
                </div>
                <div class="modal-body" style="padding-left:2%;">
                    <!-- Dynamic Concept Note Details -->
                    <h2>1. General Details</h2>
                    @if($conceptNote)
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th>Project Class</th>
                                    <td>{{ $conceptNote->class }}</td>
                                </tr>
                                <tr>
                                    <th>Project Name</th>
                                    <td>{{ $conceptNote->projectname }}</td>
                                </tr>
                                <tr>
                                    <th>Project Code</th>
                                    <td>{{ $conceptNote->project_code }}</td>
                                </tr>
                                <!-- <tr>
                                    <th>Total Cost (TZS)</th>
                                    <td>{{ number_format($total_project_cost, 2) }}</td>
                                </tr> -->
                                <tr>
                                    <th>Total Cost</th>
                                    <td>
                                        {{-- Totals per currency --}}
                                        @forelse($totalsByCurrency as $cur => $sum)
                                            <div>
                                                <strong>{{ $cur }}:</strong> {{ number_format((float)$sum, 2) }}
                                            </div>
                                        @empty
                                            <span class="text-muted">N/A</span>
                                        @endforelse

                                        {{-- Optional: show breakdown table --}}
                                        @if(count($financeRows))
                                            <div class="mt-2 table-responsive">
                                                <table class="table table-sm table-bordered mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Modality</th>
                                                            <th>Currency</th>
                                                            <th class="text-end">Cost</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($financeRows as $i => $f)
                                                            <tr>
                                                                <td>{{ $i+1 }}</td>
                                                                <td>{{ $f->financing_modality }}</td>
                                                                <td>{{ $f->currency_type }}</td>
                                                                <td class="text-end">{{ number_format((float)$f->total_project_cost, 2) }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>Time Frame</th>
                                    <td>
                                        {{ date('d-m-Y', strtotime($conceptNote->startdate)) }} - {{ date('d-m-Y', strtotime($conceptNote->enddate)) }}

                                    </td>
                                </tr>
                                <tr>
                                    <th>Region</th>
                                    <td>
                                        <ul>
                                            @foreach ($this->conceptNote->projectLocations as $location)
                                                <li>{{ $location->location_name }} - {{ $location->location_level }}</li> <!-- Adjust these fields based on your actual location attributes -->
                                            @endforeach
                                        </ul>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Main Sector</th>
                                    <td>{{ $sector_name }}</td>
                                </tr>
                                <tr>
                                    <th>Outcome</th>
                                    <td>{{ $outcome }}</td>
                                </tr>

                                <tr>
                                    <th>Sector Policy and Plan</th>
                                    <td>{{ $conceptNote->contribution_sector }}</td>
                                </tr>
                                <tr>
                                    <th>Responsible Officer</th>
                                    <td>{{ $responsible_officer }}</td>
                                </tr>
                                <tr>
                                    <th>Administrative Unit</th>
                                    <td>{{ $administrative_unit }}</td>
                                </tr>
                            </tbody>
                        </table>
                         <br />
                        <h2>Project Background</h2>
                        <p style="text-align:justify;">{{ $project_background }}</p>
                        <br />
                        <h2>Project Justification</h2>
                        <p style="text-align:justify;">{{ $project_justification }}</p>
                        <br />
                        <h2>Proposed Outcomes</h2>
                        <p style="text-align:justify;">{{ $proposed_outcomes }}</p>
                        <br />
                        <h2>Project Outline</h2>
                        <br />
                        <p style="text-align:justify;"><strong>Overall Approach:</strong> {{ $project_outline_approach }}</p>
                        <br />
                        <p style="text-align:justify;"><strong>Outputs:</strong> {{ $project_outline_outputs }}</p>
                        <br />
                        <p style="text-align:justify;"><strong>Inputs:</strong> {{ $project_outline_inputs }}</p>
                        <br />
                        <p style="text-align:justify;"><strong>Sustainability & Risks:</strong> {{ $project_outline_sustainabilityRisk }}</p>

                        <h2>Tentative Financing Arrangement</h2>
                            @forelse($financeRows as $f)
                                <div class="border rounded p-2 mb-2">
                                    <p><strong>Source of Fund(s):</strong> {{ $f->financing_modality }} ({{ $f->currency_type }})</p>
                                    {!! $f->tentative_financing_arrangement !!}
                                </div>
                            @empty
                                <p class="text-muted">No financing records.</p>
                            @endforelse


                    @else
                        <p>Loading concept note details...</p>
                    @endif
                </div>

            </div>
        </div>
      </div> {{-- Knowing others is intelligence; knowing yourself is true wisdom. --}}
</div>

<script>
    document.addEventListener('livewire:load', function () {
        window.livewire.on('printReport', function () {
            window.print();
        });
    });
</script>
