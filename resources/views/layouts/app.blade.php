<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mountview</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="wrapper d-flex">
        @include('partials.sidebar')
        <div class="main-content flex-fill p-4">
            @yield('content')
        </div>
    </div>
</body>
</html>
