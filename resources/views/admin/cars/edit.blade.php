@extends('layouts.app')

@section('page')
    <main class="container py-4">
        <h2 class="display-6 text-center">Editar coche</h2>

        <form class="form-group w-50 mx-auto" id="editForm"  method="POST">
            @csrf
            @method('PUT')
            <label class="form-label mt-2">Marca: </label>
            <input type="text" id="make" name="make" class="form-control my-2" value="{{ old('make', $car->make->name) }}">
            @error('make')
                <span class="error-msg">{{ $message }}</span>
            @enderror

            <label class="form-label mt-2">Modelo: </label>
            <input type="text" id="model" name="model" class="form-control my-2" value="{{ old('model', $car->model->name) }}">
            @error('model')
                <span class="error-msg">{{ $message }}</span>
            @enderror

            <label class="form-label mt-2">Color: </label>
            <input type="text" id="color" name="color" class="form-control my-2" value="{{ old('color', $car->color->name) }}">
            @error('color')
                <span class="error-msg">{{ $message }}</span>
            @enderror

            <label class="form-label mt-2">Año: </label>
            <input type="number" id="year" name="year" class="form-control my-2" value="{{ old('year', $car->year) }}">
            @error('year')
                <span class="error-msg">{{ $message }}</span>
            @enderror

            <label class="form-label mt-2">Precio: </label>
            <input type="number" id="price" name="price" class="form-control my-2" value="{{ old('price', $car->price) }}">
            @error('price')
                <span class="error-msg">{{ $message }}</span>
            @enderror

            <div class="form-check mt-2 mb-4">
                <input type="checkbox" name="has_offer" value="1" class="form-check-input" id="has_offer"
                    {{ (old('has_offer') ?? $car->has_offer) ? 'checked' : '' }}>
                <label class="form-check-label" for="has_offer"> En oferta</label>
            </div>

            <div class="form-check mt-2 mb-4">
                <input type="checkbox" name="is_new" value="1" class="form-check-input" id="is_new"
                    {{ (old('is_new') ?? $car->is_new) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_new"> De estreno</label>
            </div>

            <button class="form-control bg-dark text-light mb-4" type="submit">Guardar</button>
        </form>

        <a href="{{ route('car.index') }}" type="button" class="btn btn-dark fs-5 mx-4 my-4">
            <i class="bi bi-arrow-left-circle"></i> Volver
        </a>
    </main>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/cars/edit.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/admin/cars/edit.js') }}"></script>
@endpush
