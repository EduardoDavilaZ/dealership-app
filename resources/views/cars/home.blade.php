@extends('layouts.app')

@section('page')
    @yield('status_menu')
    @yield('offer_menu')

    <main class="container py-4">
        @yield('content')
    </main>

@endsection
