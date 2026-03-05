<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Make extends Model
{
    protected $fillable = ['name'];

    public static function getMakes(): Collection
    {
        return self::select('id', 'name')->get();
    }
}
