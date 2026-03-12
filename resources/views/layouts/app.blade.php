<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard RW 12</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

    @include('layouts.navigation')

    <div class="container mt-4">

        @isset($header)
            <div class="mb-4">
                <h2 class="fw-bold">
                    {{ $header }}
                </h2>
            </div>
        @endisset

        @yield('content')

    </div>

</body>
</html>