<!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.header')
    @stack('styles')
</head>
<body>
    <div class="container-fluid p-4 bg-dark">
        <h1 class="text-center display-3 text-light">Concesionario</h1>
    </div>

    @include('layouts.menu')
    @yield('page')


    @stack('scripts')
</body>
</html>
