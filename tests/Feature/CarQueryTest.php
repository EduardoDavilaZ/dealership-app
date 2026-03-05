<?php

namespace Tests\Feature;

use App\Models\Car;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CarQueryTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_cars_where_year()
    {
        $cars = Car::
            select('id', 'id_make', 'id_model', 'id_color')
            ->where('year', 2026)
            ->get();

        print_r($cars->toArray());
    }

    public function test_cars_where_year_or_used()
    {
        $cars = Car::
            select('id', 'id_model', 'year', 'is_new')
            ->where('year', 2025)
            ->orWhere('is_new', 0)
            ->get();

        print_r($cars->toArray());
    }

    public function test_cars_wherein_make()
    {
        $cars = Car::
            select('id', 'id_make', 'id_model')
            ->whereIn('id_make', [1, 2, 6])
            ->get();

        print_r($cars->toArray());
    }

    public function test_cars_without_year()
    {
        $cars = Car::
            select('id', 'id_make', 'id_model', 'year')
            ->whereNull('year')
            ->get();

        print_r($cars->toArray());
    }

    public function test_cars_between_price()
    {
        $cars = Car::
            select('id', 'price')
            ->whereBetween('price', [25000, 30000])
            ->get();

        print_r($cars->toArray());
    }

    public function test_cars_orderby_price()
    {
        $cars = Car::
            select('id', 'price')
            ->orderByDesc('price')
            ->take(10)
            ->get();

        print_r($cars->toArray());
    }

    public function test_cars_join_make()
    {
        $cars = Car::
            select('cars.id', 'makes.name', 'cars.price')
            ->join('makes', 'cars.id_make',  'makes.id')
            ->take(10)
            ->get();

        print_r($cars->toArray());
    }

    public function test_cars_prices(){
        $cars = Car::
            select('id', 'price')
            ->where('price', '>', 30000)
            ->pluck('price', 'id');

        print_r($cars->toArray());
    }
}
