<!DOCTYPE html>
<html lang="fa" dir="rtl" class="scroll-thumb-blue-500 scroll-thin scroll-track-blue-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-vazir">
    @include('layouts.partials.navbar')
    @yield('content')

    <!-- jQuery -->
    <script src="{{ asset('assets/js/jquery.js') }}"></script>
    <!-- Script -->
    <script src="{{ asset('assets/js/dashboard.js') }}"></script>
    <script src="{{ asset('assets/js/script.js') }}"></script>
</body>

</html>