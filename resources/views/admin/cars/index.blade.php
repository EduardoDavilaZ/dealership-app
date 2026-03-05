@extends('layouts.app')
@section('page')
    <main class="container py-4">
        <h2 class="display-6 text-center">Listado de coches</h2>

        <ul class="d-flex gap-2 align-items-center list-unstyled">
            <li>
                <a href="{{ route('car.create') }}" id="btn-create" class="btn btn-dark text-nowrap">
                    <i class="bi bi-plus-square"></i> Añadir
                </a>
            </li>

            <li>
                <button id="active-all" class="btn btn-dark text-nowrap">
                    <i class="bi bi-star-fill"></i> Activar todos
                </button>
            </li>

            <li>
                <button id="delete-first" class="btn btn-dark text-nowrap">
                    <i class="bi bi-trash text-danger"></i> Eliminar primero
                </button>
            </li>

            <li>
                <button id="delete-last" class="btn btn-dark text-nowrap">
                    <i class="bi bi-trash text-danger"></i> Eliminar último
                </button>
            </li>
        </ul>

        @isset ($cars)
            <table class="table text-center">
                <thead>
                    <tr class="thead">
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Año</th>
                        <th>Color</th>
                        <th>Precio</th>
                        <th>Modificar</th>
                        <th>Eliminar</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($cars as $car)
                    <tr>
                        <td>{{ $car->make->name }}</td>
                        <td>{{ $car->model->name }}</td>
                        <td>{{ $car->year }}</td>
                        <td>{{ $car->color->name }}</td>
                        <td>€{{ $car->price }}</td>
                        <td>
                            <button type="button" class="btn-edit" data-car-id="{{ $car->id }}">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                        </td>
                        <td>
                            <button type="button" class="btn-destroy" data-car-id="{{ $car->id }}">
                                <i class="bi bi-trash text-danger"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endisset

        <a href="{{ route('home') }}" type="button" class="btn btn-dark fs-5 mx-4 my-4">
            <i class="bi bi-arrow-left-circle"></i> Volver
        </a>
    </main>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/cars/index.css') }}">
@endpush

@push('scripts')
    {{-- <script src="{{ asset('js/admin/cars/index_jquery.js') }}"></script> --}}
    <script src="{{ asset('js/admin/cars/index.js') }}"></script>
@endpush
