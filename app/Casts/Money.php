<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class Money implements CastsAttributes
{
    /**
     * Cast the given value from database (integer/decimal) to float with 2 decimal precision.
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): float
    {
        return round((float) ($value ?? 0), 2);
    }

    /**
     * Prepare the given value for storage in database.
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): float
    {
        return round((float) ($value ?? 0), 2);
    }
}
