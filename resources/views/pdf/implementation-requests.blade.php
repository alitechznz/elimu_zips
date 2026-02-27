<!DOCTYPE html>
<html>
<head>
    <title>Implementation Requests</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .logo { width: 80px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    {{-- <div>
        <img src="{{ public_path('logo.png') }}" class="logo" alt="Logo">
        <h2>Implementation Request List</h2>
    </div> --}}
    <div style="text-align: center;">
        <img src="{{ public_path('assets/images/zpc_logo.png') }}" height="60">
        <h2>Zanzibar Integrated Planning System (ZiPS)</h2>
        <h2>Implementation Request List</h2>
        {{-- <p><strong>Concept Note ID:</strong> {{ $conceptNote->id }}</p> --}}
    </div>

    <table>
        <thead>
            <tr>
                <th>SN</th>
                <th>Project Title</th>
                <th>Project Code</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($concepts as $index => $concept)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $concept->projectname }}</td>
                    <td>{{ $concept->project_code }}</td>
                    <td>
                        @php
                            $latestStatus = $concept->decisionFlows->last();
                        @endphp
                        {{ $latestStatus->status ?? 'Created' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
