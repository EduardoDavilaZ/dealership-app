<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Color extends Model
{
    protected $fillable = ['name', 'code'];

    public static function getColors(): Collection
    {
        return self::select('id', 'name', 'code')->get();
    }
}
