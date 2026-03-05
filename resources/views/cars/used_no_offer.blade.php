@extends('cars.offer_menu')

@section('content')
    <table class="table text-center">
        <tr class="thead-dark">
            <th>Marca</th>
            <th>Modelo</th>
            <th>Color</th>
            <th>Año</th>
            <th>Precio</th>
            <th>En oferta</th>
            <th>Nuevo</th>
        </tr>
        @foreach ($cars as $car)
            <tr>
                <td>{{ $car->make->name }}</td>
                <td>{{ $car->model->name }}</td>
                <td>{{ $car->color->name }}</td>
                <td>{{ $car->year }}</td>
                <td>€{{ $car->price }}</td>
                <td>{{ $car->has_offer }}</td>
                <td>{{ $car->is_new }}</td>
            </tr>
        @endforeach
    </table>
@endsection
