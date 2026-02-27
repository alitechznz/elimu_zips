<table width="100%" style="font-size: 10pt; padding-top: 5px; style="border: none !important;"">
    <tr style="border: none !important;">
        <td width="33%"><img src="{{ $qrCode }}" height="60"  style="border: none !important;"/></td>
        <td width="34%" align="center" style="border: none !important;">Page {PAGENO} of {nbpg}</td>
        <td width="33%" align="right" style="border: none !important;">Printed: {{ \Carbon\Carbon::now()->format('d M Y, H:i') }}</td>
    </tr>
</table>
