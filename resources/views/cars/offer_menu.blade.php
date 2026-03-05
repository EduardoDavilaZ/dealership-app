@extends('cars.status_menu')

@section('offer_menu')
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link {{ !request()->routeIs('cars.used.no_offer') && !request()->routeIs('cars.new.no_offer') ? 'active fw-bold' : 'text-secondary' }}" href="{{ request()->routeIs('cars.used*') ? route('cars.used.offer') : route('cars.new.offer') }}">
                    Con oferta
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link
                    {{ request()->routeIs('cars.used.no_offer') || request()->routeIs('cars.new.no_offer')
                        ? 'active fw-bold' : 'text-secondary' }}"

                    href="{{ request()->routeIs('cars.used*')
                        ? route('cars.used.no_offer') : route('cars.new.no_offer') }}">
                    Sin oferta
                </a>
            </li>
        </ul>
    </div>
</nav>
@endsection
