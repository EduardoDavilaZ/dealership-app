@extends('app')

@section('page')
    <main class="container py-4">
        <h2 class="display-6 text-center">Añadir color</h2>

        <form class="form-group w-50 mx-auto" id="form-color">
            @csrf

            <label class="form-label mt-2">Nombre:</label>
            <input type="text" name="name" class="form-control my-2" id="name" value="{{ old('name') }}">

            <label class="form-label mt-2">Código hexadecimal:</label>
            <input type="text" name="code" class="form-control my-2" id="code" minlength="7" maxlength="7" placeholder="#FFFFFF" value="{{ old('code') }}">

            <div id="color-preview" class="my-4 p-3 border text-center">
                Color
            </div>

            <button class="form-control bg-dark text-light mb-4" type="submit">
                Guardar
            </button>
        </form>
    </main>

    <a href="{{ route('home') }}" type="button" class="btn btn-dark fs-5 mx-4 my-4">
        <i class="bi bi-arrow-left-circle"></i> Volver
    </a>
@endsection


@push('scripts')
    <script src="{{ asset('js/colors/create.js') }}"></script>
@endpush

@push('styles')
    <script src="{{ asset('css/colors/create.css') }}"></script>
@endpush
