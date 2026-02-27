<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Screening Report</title>
    <style>
        body { font-family: DejaVu Sans; }
        h1, h2, h3 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        .header { text-align: center; margin-bottom: 20px; }
        .summary { margin-top: 20px; }
    </style>
</head>
<body>


    <div style="text-align: center;">
        {{-- <img src="{{ public_path('assets/images/zpc_logo.png') }}" height="60"> --}}
        <img src="{{ public_path('assets/images/smzlogo.jpg') }}" style="width:30%;">

        <h2>Zanzibar Integrated Planning System (ZiPS)</h2>
        <h3>Concept Note Screening Report</h3>
    </div>

    <h4>Project Details</h4>
    <table>
        <tr><th>Project Name</th><td>{{ $conceptNote->projectname }}</td></tr>
        <tr><th>Project Code</th><td>{{ $conceptNote->project_code }}</td></tr>
        <tr><th>Responsible Officer</th><td>{{ $conceptNote->user->name ?? 'N/A' }}</td></tr>
        <tr><th>Sector</th><td>{{ $conceptNote->sector->name ?? 'N/A' }}</td></tr>
        <tr><th>Timeline</th><td>{{ $conceptNote->startdate }} to {{ $conceptNote->enddate }}</td></tr>
    </table>

    <h4>Screening Results</h4>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Question</th>
                <th>Answer</th>
                <th>Comment</th>
                <th>Score</th>
            </tr>
        </thead>
        <tbody>
           @foreach($questions as $index => $question)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $question->title }}</td>
                    <td>
                        {{ isset($answers[$question->id]) 
                            ? ucfirst($answers[$question->id]) 
                            : '-' }}
                    </td>
                    <td>
                        {{ $comments[$question->id] ?? '-' }}
                    </td>
                    <td>
                        {{ isset($scores[$question->id]) 
                            ? number_format($scores[$question->id], 0) 
                            : 0 }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>3. Summary</h3>
    <table>
        <tr><th>Total Questions</th><td>{{ $totalQuestions }}</td></tr>
        <tr><th>Total Yes Answers</th><td>{{ $yesCount }}</td></tr>
        <tr><th>Total Score</th><td>{{ $totalScore }} / {{ $totalPossibleScore }}</td></tr>
        <tr><th>Score Percentage</th><td>{{ $totalPossibleScore > 0 ? round(($totalScore / $totalPossibleScore) * 100, 2) : 0 }}%</td></tr>
    </table>

    <div style="text-align: center; margin-top: 40px;">
        {{-- <p>Scan to verify this report</p> --}}
        {{-- <img src="{{ asset('storage/' . $qrFileName) }}" alt="QR Code"> --}}
        @if(file_exists($qrPath))
            <div style="text-align: center; margin-top: 30px;">
                <p><strong>Scan to Download This Report</strong></p>
                <img src="{{ $qrPath }}" style="width:150px;" alt="QR Code to download PDF">
            </div>
        @endif
        {{-- <img src="{{ $qrPath }}" alt="QR Code" width="120"> --}}
        {{-- <img src="{{ $qrPath }}" width="120"> --}}

    </div>

</body>
</html>
