<!DOCTYPE html>
<html lang="en">
<head>
    <title>@yield('title', 'Student Portal')</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css"
        rel="stylesheet"
    />
    <style>
        body {
            background-color: #f5f7fb;
        }

        .page-shell {
            max-width: 1080px;
        }
    </style>
</head>
<body class="min-vh-100 d-flex flex-column">

    @include('layouts.navbar')
    <main class="flex-grow-1 py-4 py-md-5">
        <div class="container page-shell">
            @yield('content')
        </div>
    </main>
    @include('layouts.footer')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>
</body>
</html>
