<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Institute Management')</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f8fafc;
            color: #1e293b;
            line-height: 1.5;
        }
        nav {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        nav .nav-links,
        nav .nav-user {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        nav a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
        }
        nav a:hover {
            text-decoration: underline;
        }
        nav span {
            font-size: 14px;
            color: #475569;
            font-weight: 600;
        }
        nav button {
            padding: 6px 12px;
            background: #ef4444;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
        }
        main {
            max-width: 900px;
            margin: 28px auto;
            padding: 0 20px;
        }
        h1 {
            margin: 0 0 16px;
            font-size: 24px;
        }
        h2 {
            margin: 0 0 8px;
            font-size: 18px;
        }
        a {
            color: #2563eb;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 16px;
        }
        form > div {
            margin-bottom: 14px;
        }
        label {
            display: inline-block;
            margin-bottom: 4px;
            font-size: 14px;
            font-weight: 600;
        }
        .form-group {
            margin-bottom: 14px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="date"],
        input[type="search"],
        textarea {
            width: 100%;
            max-width: 480px;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            font-size: 14px;
        }
        #student-pagination {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 16px;
        }
        #student-pagination button {
            padding: 6px 14px;
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        #student-pagination button:hover:not(:disabled) {
            background: #1d4ed8;
        }
        #student-pagination button:disabled {
            background: #cbd5e1;
            color: #64748b;
            cursor: not-allowed;
        }
        #student-page {
            font-size: 14px;
            font-weight: 600;
            color: #475569;
        }
        button[type="submit"] {
            padding: 8px 16px;
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        button[type="submit"]:hover {
            background: #1d4ed8;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            margin-top: 12px;
        }
        th, td {
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            text-align: left;
            font-size: 14px;
        }
        th {
            background: #f1f5f9;
            font-weight: 600;
        }
        hr {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 18px 0;
        }
        footer {
            max-width: 900px;
            margin: 24px auto;
            padding: 0 20px;
            color: #64748b;
            font-size: 13px;
        }
    </style>
</head>

<body>
    <x-navbar />

    <main>
        @if (session('success'))
            <div class="alert-success"><strong>{{ session('success') }}</strong></div>
        @endif

        @yield('content')
    </main>

    <hr>

    <footer>
        <p>Institute Management &copy; 2026</p>
    </footer>
</body>

</html>
