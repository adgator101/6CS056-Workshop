<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>@yield('title', 'Institute Management')</title>
</head>

<body class="min-h-screen flex flex-col bg-gray-50 text-gray-900 font-sans antialiased">
    <x-navbar />

    <main class="flex-1 w-full max-w-6xl mx-auto px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <x-alert />

        @yield('content')
    </main>

    <x-footer />
</body>

</html>
