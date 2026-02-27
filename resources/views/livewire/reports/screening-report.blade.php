<!DOCTYPE html>
<html>
<head>
    <title>Screening Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        h2, h3 { margin-top: 20px; }
    </style>
</head>
<body>

    <div style="text-align: center;">
        <img src="{{ public_path('assets/images/zpc_logo.png') }}" height="60">
        <h2>Zanzibar Integrated Planning System (ZiPS)</h2>
        <h3>Screening Report</h3>
        <p><strong>Concept Note ID:</strong> {{ $conceptNote->id }}</p>
    </div>

    <h3>1. Project Details</h3>
    <table>
        <tr><th>Project Name</th><td>{{ $conceptNote->projectname }}</td></tr>
        <tr><th>Project Code</th><td>{{ $conceptNote->project_code }}</td></tr>
        <tr><th>Sector</th><td>{{ $conceptNote->sector->name ?? '-' }}</td></tr>
        <tr><th>Submitted By</th><td>{{ $conceptNote->user->name ?? '-' }}</td></tr>
        <tr><th>Time Frame</th><td>{{ $conceptNote->startdate }} - {{ $conceptNote->enddate }}</td></tr>
        <tr><th>Outcome</th><td>{{ $conceptNote->outcome }}</td></tr>
    </table>

    <h3>2. Screening Results</h3>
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
                    <td>{{ $answers[$question->id] ?? '-' }}</td>
                    <td>{{ $comments[$question->id] ?? '-' }}</td>
                    <td>{{ $scores[$question->id] ?? 0 }}</td>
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
        <p>Scan to verify this report</p>
        <img src="{{ $qrPath }}" width="120">
    </div>

</body>
</html>
