
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Event & Workshop')</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }

        .navbar-event {
            background-color: #960000;
        }

        .btn-maroon {
            background-color: #960000;
            color: white;
            border: none;
        }

        .btn-maroon:hover {
            background-color: #700000;
            color: white;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark navbar-event">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                Event & Workshop
            </a>
        </div>
    </nav>

    <main class="container py-5">
        @yield('content')
    </main>

</body>
</html>
