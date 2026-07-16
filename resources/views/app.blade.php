<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title inertia>{{ config('app.name', 'ChatHub') }}</title>

    <!-- Vue Flow Styles -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@vue-flow/core@1.41.2/dist/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@vue-flow/core@1.41.2/dist/theme-default.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@vue-flow/controls@1.1.2/dist/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@vue-flow/minimap@1.5.0/dist/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@vue-flow/background@1.3.0/dist/style.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body class="antialiased">
    @inertia
</body>
</html>
