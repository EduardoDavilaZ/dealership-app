@extends('layouts.app')

@section('page')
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

    <main class="container-fluid d-flex justify-content-end align-items-center text-light">
        <div class="container text-light text-end p-4">
            <h2 class="m-0">Bienvenido al concesionario</h2>
        </div>
    </main>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
@endpush
