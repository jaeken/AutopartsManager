<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>AutoParts Manager</title>

    <link rel="stylesheet"
          href="{{ asset('css/bootstrap.min.css') }}">
</head>

<body>

<nav class="navbar navbar-dark bg-dark">

    <a class="navbar-brand" href="/">
        AutoParts Manager
    </a>

    <div>
        <a class="btn btn-outline-light" href="/parts">
            Parts
        </a>

        <a class="btn btn-outline-light" href="/categories">
            Categories
        </a>
    </div>

</nav>

<div class="container mt-4">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

</div>

</body>
</html>