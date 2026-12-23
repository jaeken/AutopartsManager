<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | AutoParts Manager</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body>
<header>
    <div class="container d-flex flex-wrap align-items-center justify-content-between">
        <a class="brand" href="{{ route('home') }}"><strong>AutoParts</strong> Manager</a>
        <nav class="nav" aria-label="Main navigation">
            @foreach (['home' => 'Overview', 'parts.index' => 'Parts', 'categories.index' => 'Categories', 'suppliers.index' => 'Suppliers'] as $name => $label)
                <a class="nav-link" href="{{ route($name) }}"
                   @if(request()->routeIs(str_replace(".index", ".*", $name))) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
    </div>
</header>

<main class="container py-4 py-md-5">
    @include('partials.alerts')
    <p class="eyebrow">
        Inventory &nbsp; / &nbsp;
        @if(request()->routeIs('parts.*'))
            Parts
        @elseif(request()->routeIs('suppliers.*'))
            Suppliers
        @elseif(request()->routeIs('categories.*'))
            Categories
        @else
            Sample data
        @endif
    </p>
    <h1 class="mb-4">@yield('title')</h1>
    @yield('content')
</main>
</body>
</html>
