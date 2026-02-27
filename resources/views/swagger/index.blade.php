<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ZiPS API Documentation</title>

    <link rel="stylesheet" href="{{ asset('swagger-ui/dist/swagger-ui.css') }}">

    <style>
        body {
            margin: 0;
            background: #f4f6f9;
        }
        .topbar-wrapper img {
            content: url('{{ asset("assets/img/zips-logo.png") }}');
            width: 120px;
        }
    </style>
</head>
<body>

<div id="swagger-ui"></div>

<script src="{{ asset('swagger-ui/dist/swagger-ui-bundle.js') }}"></script>
<script src="{{ asset('swagger-ui/dist/swagger-ui-standalone-preset.js') }}"></script>

<script>
    window.onload = function () {
        SwaggerUIBundle({
            url: "{{ url('/api-docs/zips.yaml') }}",
            dom_id: '#swagger-ui',
            deepLinking: true,
            presets: [
                SwaggerUIBundle.presets.apis,
                SwaggerUIStandalonePreset
            ],
            layout: "BaseLayout",
            oauth2RedirectUrl: "{{ url('/api/oauth2-callback') }}"
        });
    }
</script>

</body>
</html>
