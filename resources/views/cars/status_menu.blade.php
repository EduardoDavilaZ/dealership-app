@extends('cars.home')

@section('status_menu')
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('cars.used*') ? 'active fw-bold border-bottom border-1' : 'text-secondary' }}"
                        href="{{ route('cars.used') }}">
                        Coche de ocasión
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('cars.new*') ? 'active fw-bold border-bottom border-1' : 'text-secondary' }}"
                        href="{{ route('cars.new') }}">
                        Coche nuevo
                    </a>
                </li>
            </ul>
        </div>
    </nav>
@endsection
