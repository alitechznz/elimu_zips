<!DOCTYPE html>
<html>
<head>
    <title>Approved Concept Notes</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f0f0f0; }
        h3, h4 { margin: 0; }
        @media print {
            @page { size: landscape; margin: 15mm; }
        }
    </style>
</head>
<body onload="window.print()">

<h3>ZANZIBAR INTEGRATED PLANNING SYSTEM (ZiPS)</h3>
<h4>Approved Concept Notes</h4>
<hr>

<table>
    <thead>
        <tr>
            <th>SN</th>
            <th>Project Title</th>
            <th>Project Time Frame</th>
            <th>Project Code</th>
            <th>Created Date</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($conceptNotes as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->projectname }}</td>
                <td>
                    {{ optional($item->startdate)->format('d M Y') }} –
                    {{ optional($item->enddate)->format('d M Y') }}
                </td>
                <td>{{ $item->project_code }}</td>
                <td>{{ optional($item->created_at)->format('d M Y') }}</td>
                <td>Approved</td>
            </tr>
        @endforeach
    </tbody>
</table>

<p style="margin-top:15px;">
    Printed on {{ now()->format('d M Y H:i') }}
</p>

</body>
</html>
