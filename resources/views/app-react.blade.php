<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title inertia>{{ config('app.name', 'ChatHub') }}</title>

    <!-- React Flow Styles -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@xyflow/react@12.3.4/dist/style.css">

    @vite(['resources/css/app.css', 'resources/js/app-react.jsx'])
    @inertiaHead
</head>
<body class="antialiased">
    @inertia
</body>
</html>
