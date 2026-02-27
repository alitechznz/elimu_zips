<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Concept Note Report</title>
    <style>
        body { font-family: 'Times New Roman', serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <main>

        <div style="text-align: center;">
            <img src="{{ public_path('assets/images/SMZ_preview.png') }}" style="width:30%;">
            <h4 style="font-family: 'Times New Roman', serif;">DOCUMENT TYPE: 	<span style="font-style: italic;">PROJECT CONCEPT NOTE DOCUMENT</span></h4>
            <h4 style="font-family: 'Times New Roman', serif;">DRAFT DATE: 		<span style="font-style: italic;">{{ $conceptNote->updated_at->format('d-m-Y H:i:s') }}</span></h4>
        </div>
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
                <tr>
                    <th>Total Cost</th>
                    <td>
                        @forelse($totalsByCurrency as $cur => $sum)
                            <div><strong>{{ $cur }}:</strong> {{ number_format((float)$sum, 2) }}</div>
                        @empty
                            <span>N/A</span>
                        @endforelse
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

                            @foreach ($projectLocations as $location)
                                <li>{{ $location->location_name }} - {{ $location->location_level }}</li>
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
        <h2>2. Project Background</h2>
        <p style="text-align:justify;">{!! $project_background !!}</p>
        <br />
        <h2>3. Project Justification</h2>
        <p style="text-align:justify;">{!! $project_justification !!}</p>
        <br />
        <h2>4. Proposed Outcomes</h2>
        <p style="text-align:justify;">{!! $proposed_outcomes !!}</p>
        <br />
        <h2>5. Project Outline</h2>
        <p style="text-align:justify;"><strong>5.1 Overall Approach:</strong> {!! $project_outline_approach !!}</p>
        <br />
        <p style="text-align:justify;"><strong>5.2 Outputs:</strong> {!! $project_outline_outputs !!}</p>
        <br />
        <p style="text-align:justify;"><strong>5.3 Inputs:</strong> {!! $project_outline_inputs !!}</p>
        <br />
        <p style="text-align:justify;"><strong>5.4 Sustainability & Risks:</strong> {!! $project_outline_sustainabilityRisk !!}</p>

        <h2>6. Financing Details</h2>

        @if(count($financeRows))
            <table>
                <thead>
                    <tr>
                        <th style="width:5%;">#</th>
                        <th style="width:45%;">Modality</th>
                        <th style="width:15%;">Currency</th>
                        <th style="width:35%; text-align:right;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($financeRows as $i => $f)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $f->financing_modality }}</td>
                            <td>{{ $f->currency_type }}</td>
                            <td style="text-align:right;">{{ number_format((float)$f->total_project_cost, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <br>

            <h3>Totals by Currency</h3>
            <table>
                <thead>
                    <tr>
                        <th style="width:30%;">Currency</th>
                        <th style="width:70%; text-align:right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($totalsByCurrency as $cur => $sum)
                        <tr>
                            <td>{{ $cur }}</td>
                            <td style="text-align:right;">{{ number_format((float)$sum, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <br>

        <h3>Tentative Financing Arrangement</h3>
            @foreach($financeRows as $f)
                <p><strong>{{ $f->financing_modality }}</strong> ({{ $f->currency_type }})</p>
                {!! $f->tentative_financing_arrangement !!}
                <hr>
            @endforeach
        @else
            <p>No financing records.</p>
        @endif



        @else
            <p>Loading concept note details...</p>
        @endif

        <!-- More sections can be added similarly -->
    </main>
</body>
</html>
