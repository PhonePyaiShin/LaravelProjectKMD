<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ninja Network</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-light">
    @if (session('success'))
        <div id="flash" class="p-4 text-center bg-success-subtle text-success font-weight-bold">
            {{ session('success') }}
        </div>
    @endif
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
        <div class="container">

            <a class="navbar-brand text-danger fw-bold" href="/">Ninja Network</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link btn-custom me-2 px-3" href="{{ route('ninjas.index') }}">
                            All Ninjas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-custom px-3" href="{{ route('ninjas.create') }}">
                            Create New Ninja!
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>
    <main class="container">
        {{ $slot }}
    </main>
</body>

</html>
