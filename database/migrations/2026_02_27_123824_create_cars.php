<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $car) {
            $car->smallIncrements('id');

            $car->tinyInteger('id_make')    ->unsigned();
            $car->smallInteger('id_model')  ->unsigned();
            $car->year('year')              ->nullable();
            $car->tinyInteger('id_color')   ->unsigned();

            $car->decimal('price', 8, 2);
            $car->boolean('has_offer')      ->default(0);
            $car->boolean('is_new')         ->default(0);

            $car->timestamps();

            $car->foreign('id_make')    ->references('id')  ->on('makes');
            $car->foreign('id_model')   ->references('id')  ->on('models');
            $car->foreign('id_color')   ->references('id')  ->on('colors');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
