<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveCarRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use App\Models\Car;
use App\Models\Color;
use App\Models\Make;
use App\Models\CarModel;

class CarController extends Controller
{
    public function index(): View
    {
        $cars = Car::getCars();
        return view('admin.cars.index')->with('cars', $cars);
    }

    public function getUsedCarsWithOffer(): View
    {
        $cars = Car::getUsedCarsWithOffer();
        return view('cars.used_offer')->with('cars', $cars);
    }

    public function getUsedCarsWithoutOffer(): View
    {
        $cars = Car::getUsedCarsWithoutOffer();
        return view('cars.used_no_offer')->with('cars', $cars);
    }

    public function getNewCarsWithOffer(): View
    {
        $cars = Car::getNewCarsWithOffer();
        return view('cars.new_offer')->with('cars', $cars);
    }

    public function getNewCarsWithoutOffer(): View
    {
        $cars = Car::getNewCarsWithoutOffer();
        return view('cars.new_no_offer')->with('cars', $cars);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $makes  = Make::getMakes();
        $models = CarModel::getModels();
        $colors = Color::getColors();

        return view('admin.cars.create', [
            'makes'  => $makes,
            'models' => $models,
            'colors' => $colors
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SaveCarRequest $request): JsonResponse
    {
        $car_data = $request->validated();

        return Car::createCar($car_data)
            ? response()->json(['success' => 'Coche creado correctamente.'])
            : response()->json(['error' => 'Error al crear el coche']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        // Si viene por AJAX (desde el botón del CRUD)
        if ($request->ajax()) {
            session(['edit_car_id' => $request->id]);
            return response()->json([
                'redirect' => route('car.edit.post')
            ]);
        }

        // Si NO es ajax, significa que es el redirect
        $id = session('edit_car_id');

        if (!$id) {
            return redirect()->route('cars.index');
        }

        $car = Car::getCar($id);

        return view('admin.cars.edit')->with('car', $car);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SaveCarRequest $request)
    {
        $id = session('edit_car_id');

        if (!$id) {
            return response()->json(['error' => 'ID no encontrado'], 400);
        }

        $car_data = $request->validated();

        return Car::updateCar($id, $car_data)
            ? response()->json(['success' => 'Coche actualizado correctamente.'])
            : response()->json(['error' => 'Error al actualizar el coche.']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Request $request): JsonResponse
    {
        return Car::dropCar($request->id)
            ? response()->json(['success' => 'Coche eliminado correctamente'])
            : response()->json(['error' => 'Error al eliminar el coche']);
    }
}
