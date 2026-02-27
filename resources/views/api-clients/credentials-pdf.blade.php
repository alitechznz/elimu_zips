<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
body {
    font-family: sans-serif;
    font-size: 12px;
}
.header {
    margin-bottom: 15px;
}

hr {
    border: 0;
    border-top: 1px solid #000;
}
.box {
    border: 1px solid #000;
    padding: 10px;
    margin-bottom: 10px;
}
.label {
    font-weight: bold;
    width: 180px;
    display: inline-block;
}
.footer {
    margin-top: 30px;
    font-size: 10px;
    text-align: center;
}
</style>
</head>
<body>

<div class="header">
    <table width="100%">
        <tr>
            <td width="20%">
                <img src="{{ public_path('assets/images/smzlogo.jpg') }}"
                     style="width:120px;">
            </td>
            <td width="80%" align="center">
                <h3 style="margin:0;">REVOLUTIONARY GOVERNMENT OF ZANZIBAR</h3>
                <h4 style="margin:0;">Zanzibar Integrated Planning System (ZiPS)</h4>
            </td>
        </tr>
    </table>
    <hr>
</div>

<div class="box">
    <p><span class="label">Institution Name:</span> {{ $institution->institution_name }}</p>
    <p><span class="label">Institution Code:</span> {{ $institution->institution_code }}</p>
</div>

<div class="box">
    <p><span class="label">Client ID:</span> {{ $oauthClient->id }}</p>
    <p><span class="label">Client Secret:</span> {{ $oauthClient->secret }}</p>
    <p><span class="label">Token URL:</span> https://zips.planningznz.go.tz/oauth/token</p>
</div>

<div class="box">
    <p><span class="label">Scopes:</span>
        {{ implode(', ', $institution->scopes ?? []) ?: 'None' }}
    </p>
    <p><span class="label">Allowed IPs:</span>
        {{ implode(', ', $institution->allowed_ips ?? []) ?: 'All' }}
    </p>
</div>

<div class="box">
    <p><span class="label">Issued Date:</span> {{ now()->format('d M Y') }}</p>
    <p><span class="label">Issued By:</span> Zanzibar Planning Commission</p>
</div>

<div class="footer">
    ⚠ CONFIDENTIAL — Government API Credentials
</div>

</body>
</html>
