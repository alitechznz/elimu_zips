<div>
    <div>
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-4 p-0">
                        <h3>Project Proposal Form</h3>
                    </div>
                    <div class="col-8">
                        <button class="btn btn-secondary float-end mt-0" onclick="window.print()">Print Proposal</button>
                        <a href="{{ route('proposal-list') }}"  class="btn btn-sm btn-primary float-end">
                            <span class="fa fa-step-backward me-2"></span> Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="container-fluid" style="font-family: Arial, sans-serif; font-size: 14px;">
        <div class="card mt-4 p-4">
             {{-- Header with Logo and Document Info --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    {{-- <img src="{{ public_path('images/logo.png') }}" height="80" alt="Logo"> --}}
                    <img src="{{ public_path('assets/images/smzlogo.jpg') }}" style="width:30%;">
                </div>
                <div class="text-end">
                    <h5 class="mb-0">DOCUMENT TYPE: <strong>PROJECT PROPOSAL</strong></h5>
                    <p class="mb-0">Drafted Date: {{ now()->format('d M Y') }}</p>
                </div>
            </div>

            <h3 class="text-center mb-4"><b>Project Proposal </b></h3>

            <h4 class="mb-3">PROJECT DETAILS</h4>
            <table class="table table-bordered">
                <tbody>
                    <tr><th>Project Title</th><td>{{ $conceptNote->projectname }}</td></tr>
                    <tr><th>Project Code</th><td>{{ $conceptNote->project_code }}</td></tr>
                    <tr><th>Implementing Institution</th><td>{{ $conceptNote->institution->name ?? '-' }}</td></tr>
                    <tr><th>Responsible Officer</th><td>{{ $responsible_officer }}</td></tr>
                    <tr><th>Timeframe</th><td>{{ \Carbon\Carbon::parse($conceptNote->startdate)->format('d M Y') }} – {{ \Carbon\Carbon::parse($conceptNote->enddate)->format('d M Y') }}</td></tr>
                    <tr><th>Total Project Cost</th><td>{{ $total_project_cost }}</td></tr>
                    <tr><th>Financing Modality</th><td>{{ $financing_modality }}</td></tr>
                </tbody>
            </table>

            <h4 class="mt-4">1. Background</h4>
            <p>{!! nl2br(e($project_background)) !!}</p>

            <h4 class="mt-4">2. Justification</h4>
            <p>{!! nl2br(e($project_justification)) !!}</p>

            <h4 class="mt-4">3. Expected Outcomes</h4>
            <p>{!! nl2br(e($proposed_outcomes)) !!}</p>


            <h3 class="mt-4">4. Project Objectives</h3>
            <p>{!! nl2br(e($objectives)) !!}</p>


            <h4 class="mt-4">5. Approach and Implementation Plan</h4>
            <p><strong>Approach:</strong> {!! nl2br(e($project_outline_approach)) !!}</p>
            <p><strong>Inputs:</strong> {!! nl2br(e($project_outline_inputs)) !!}</p>
            <p><strong>Outputs:</strong> {!! nl2br(e($project_outline_outputs)) !!}</p>
            <p><strong>Timeframe and Responsibility:</strong> {!! nl2br(e($project_outline_timeframeResponsibility)) !!}</p>
            <p><strong>Sustainability and Risks:</strong> {!! nl2br(e($project_outline_sustainabilityRisk)) !!}</p>

            <h4 class="mt-4">5. Tentative Financing Arrangement</h4>
            <p>{!! nl2br(e($tentative_financing_arrangement)) !!}</p>

            <!-- <h4 class="mt-4">6. Outcomes, Outputs and Activities</h4>
            @if ($outcomes && $outcomes->count())
                @foreach ($outcomes as $outcome)
                    <div class="mt-3">
                        <strong>Outcome:</strong> {{ $outcome->description ?? '-' }}

                        @php
                            $indicators = collect();
                            foreach ($conceptNote->projectProposalOutputs as $output) {
                                if ($output->project_proposal_outcome_id == $outcome->id && method_exists($output, 'projectProposalIndicators')) {
                                    $indicators = $indicators->merge($output->projectProposalIndicators);
                                }
                            }
                        @endphp

                        @if ($indicators->count())
                            <h5>Indicators</h5>
                            <ul>
                                @foreach ($indicators as $indicator)
                                    @php
                                        $target = $conceptNote->projectProposalIndicatorTargets->where('indicator_id', $indicator->id)->first();
                                    @endphp
                                    <li>
                                        {{ $indicator->description }}
                                        @if ($target)
                                            (Baseline: {{ $target->baseline }}, Target: {{ $target->target }})
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        @if ($conceptNote->projectProposalOutputs && $conceptNote->projectProposalOutputs->count())
                            <h5>Outputs and Activities</h5>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Output</th>
                                        <th>Activity</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($conceptNote->projectProposalOutputs as $output)
                                        @if ($output->project_proposal_outcome_id == $outcome->id)
                                            @foreach ($output->projectProposalActivities as $activity)
                                                <tr>
                                                    <td>{{ $output->description }}</td>
                                                    <td>{{ $activity->description }}</td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                @endforeach
            @else
                <p>No outcomes available.</p>
            @endif -->


            <h4 class="mt-4">6. Outcomes, Outputs and Activities</h4>
            @forelse ($outcomes as $outcome)
                <div class="mt-4">
                    <strong>Outcome:</strong> {{ $outcome->description }}
                    {{-- ================= INDICATORS ================= --}}
                    @php
                        $indicators = collect();
                        foreach ($conceptNote->projectProposalOutputs as $output) {
                            if ($output->project_proposal_outcome_id == $outcome->id) {
                                $indicators = $indicators->merge($output->projectProposalIndicators);
                            }
                        }
                    @endphp

                    @if ($indicators->count())
                        <h5 class="mt-2">Indicators</h5>
                        <ul>
                            @foreach ($indicators as $indicator)
                                @php
                                    $target = $conceptNote->projectProposalIndicatorTargets
                                                ->where('indicator_id', $indicator->id)
                                                ->first();
                                @endphp
                                <li>
                                    {{ $indicator->description }}
                                    @if ($target)
                                        (Baseline: {{ $target->baseline }},
                                        Target: {{ $target->target }})
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    {{-- ================= OUTPUTS & ACTIVITIES ================= --}}
                    <h5 class="mt-3">Outputs and Activities</h5>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th width="40%">Output</th>
                                <th>Activity</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($conceptNote->projectProposalOutputs as $output)
                                @if ($output->project_proposal_outcome_id == $outcome->id)
                                    @forelse ($output->projectProposalActivities as $activity)
                                        <tr>
                                            <td>{{ $output->description }}</td>
                                            <td>{{ $activity->description }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td>{{ $output->description }}</td>
                                            <td class="text-muted">No activities defined</td>
                                        </tr>
                                    @endforelse
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @empty
                <p>No outcomes available.</p>
            @endforelse


            <h4 class="mt-4">7. Logical Framework</h4>
            <p>{!! nl2br(e($logical_framework)) !!}</p>

            <h4 class="mt-4">8. Environmental and Social Safeguards</h4>
            <p>{!! nl2br(e($environmental_safeguards)) !!}</p>

            <h4 class="mt-4">9. Monitoring and Evaluation Plan</h4>
            <p>{!! nl2br(e($monitoring_evaluation_plan)) !!}</p>

            <h4 class="mt-4">10. Annexes</h4>
            <ul>
                <li>Detailed Budget</li>
                <li>Maps or Drawings</li>
                <li>Letters of Commitment</li>
                <li>Any Other Supporting Documents</li>
            </ul>

        </div>
    </div>

</div>
