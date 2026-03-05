<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Car extends Model
{
    protected $fillable = [
        'id_make',
        'id_model',
        'id_color',
        'year',
        'price',
        'has_offer',
        'is_new'
    ];
    public static function getCars(): Collection
    {
        return self::select('id', 'id_make', 'id_model', 'id_color', 'year', 'price', 'has_offer', 'is_new')->get();
    }

    public static function getUsedCarsWithOffer(): Collection
    {
        return self::where('is_new', 0)->where('has_offer', 1)->get();
    }
    public static function getUsedCarsWithoutOffer(): Collection
    {
        return self::where('is_new', 0)->where('has_offer', 0)->get();
    }

    public static function getNewCarsWithOffer(): Collection
    {
        return self::where('is_new', 1)->where('has_offer', 1)->get();
    }

    public static function getNewCarsWithoutOffer(): Collection
    {
        return self::where('is_new', 1)->where('has_offer', 0)->get();
    }




    public function make(): BelongsTo
    {
        return $this->belongsTo(Make::class, 'id_make');
    }

    public function model(): BelongsTo
    {
        return $this->belongsTo(CarModel::class, 'id_model');
    }
    public function color(): BelongsTo
    {
        return $this->belongsTo(Color::class, 'id_color');
    }




    public static function updateCar(int $id, array $carData): bool|int
    {
        return self::find($id)->update($carData);
    }

    public static function dropCar(int $id): bool
    {
        $car = Car::find($id);
        if (!$car)  return false;
        return $car->delete();
    }

    public static function getCar(int $id): Car | Collection
    {
        return self::findOrFail($id); // find + abort
    }

    public static function createCar(array $carData): Car
    {
        return self::create($carData);
    }
}
