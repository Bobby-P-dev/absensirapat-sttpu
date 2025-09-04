<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased bg-gray-100">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">

        <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-md overflow-hidden sm:rounded-lg">


            <div class="flex justify-center mb-4">
                <a href="/login">
                    <img src="{{ asset('images/sttpujkt.png') }}" alt="Logo Kampus" class="w-40 h-40">
                </a>
            </div>
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-gray-800">Portal Administrator</h1>
                <p class="mt-1 text-gray-600">Silakan masuk untuk melanjutkan.</p>
            </div>

            {{-- Di sinilah form login/register dari Breeze akan muncul --}}
            {{ $slot }}
        </div>
    </div>
</body>

</html>