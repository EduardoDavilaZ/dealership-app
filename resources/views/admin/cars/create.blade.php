@extends('layouts.app')

@section('page')
    <main class="container py-4">
        <h2 class="display-6 text-center">Añadir coche</h2>

        <form class="form-group w-50 mx-auto" id="createForm" method="POST">
            @csrf {{-- Evitar 419 Page Expired porque Laravel no recibe token  --}}


            <label class="form-label mt-2">Marca:</label>
            <select name="id_make" id="id_make" class="form-select my-2">
                <option value="">Selecciona una marca</option>
                @foreach($makes as $make)
                    <option value="{{ $make->id }}">
                        {{ $make->name }}
                    </option>
                @endforeach
            </select>


            <label class="form-label mt-2">Modelo:</label>
            <select name="id_model" id="id_model" class="form-select my-2">
                <option value="">Selecciona un modelo</option>
                @foreach($models as $model)
                    <option value="{{ $model->id }}">
                        {{ $model->name }}
                    </option>
                @endforeach
            </select>


            <label class="form-label mt-2">Color:</label>
            <select name="id_color" id="id_color" class="form-select my-2">
                <option value="">Selecciona un color</option>
                @foreach($colors as $color)
                    <option value="{{ $color->id }}">
                        {{ $color->name }}
                    </option>
                @endforeach
            </select>


            <label class="form-label mt-2">Año: </label>
            <input type="number" name="year" class="form-control my-2" id="year" value="{{ old('year') }}">


            <label class="form-label mt-2">Precio: </label>
            <input type="number" name="price" class="form-control my-2" id="price" value="{{ old('price') }}">


            <div class="form-check mt-2 mb-4">
                <input type="checkbox" name="has_offer" value="1" class="form-check-input" id="has_offer"
                    {{ old('has_offer') ? 'checked' : '' }}>
                <label class="form-check-label" for="offer"> En oferta</label>
            </div>


            <div class="form-check mt-2 mb-4">
                <input type="checkbox" name="is_new" value="1" class="form-check-input" id="is_new"
                    {{ old('is_new') ? 'checked' : '' }}>
                <label class="form-check-label" for="offer"> De estreno</label>
            </div>


            <button class="form-control bg-dark text-light mb-4" type="submit">Guardar</button>
        </form>

        <a href="{{ route('car.index') }}" type="button" class="btn btn-dark fs-5 mx-4 my-4">
            <i class="bi bi-arrow-left-circle"></i> Volver
        </a>
    </main>
@endsection


@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/cars/create.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/admin/cars/create.js') }}"></script>
@endpush
