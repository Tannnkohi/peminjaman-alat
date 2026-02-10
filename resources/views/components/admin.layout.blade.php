<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin - Dashboard</title>

    {{-- SLOT HEAD DARI DASHBOARD --}}
    {{ $head ?? '' }}

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100">
    
    {{-- ISI HALAMAN --}}
    {{ $slot }}

</body>
</html>
