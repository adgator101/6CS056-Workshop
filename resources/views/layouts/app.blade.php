<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Contact Management')</title>
</head>

<body>
    <x-navigation />

    <hr>

    <main>
        @if (session('success'))
            <p><strong>{{ session('success') }}</strong></p>
        @endif

        @if (session('error'))
            <p style="color: red;"><strong>{{ session('error') }}</strong></p>
        @endif

        @yield('content')
    </main>

    <hr>

    <footer>
        <p>Contact Management &copy; 2026</p>
    </footer>
</body>

</html>
