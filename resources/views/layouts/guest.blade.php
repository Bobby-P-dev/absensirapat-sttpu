<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased">

    <div class="fixed inset-0 z-[-1] bg-cover bg-center bg-no-repeat blur-sm"
        style="background-image: url('{{ asset('images/STT-PU.jpg') }}')">
    </div>

    <div class="fixed inset-0 bg-black/50 z-[-1]"></div>

    <div class="relative min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        {{ $slot }}
    </div>

</body>

</html>