<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class CarModel extends Model
{
    protected $table = 'models';
    protected $fillable = ['name'];

    public static function getModels(): Collection
    {
        return self::select('id', 'name')->get();
    }
}
