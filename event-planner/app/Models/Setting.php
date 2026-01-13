<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getValue(string $key, $default = null)
    {
        $record = static::where('key', $key)->first();
        if (!$record) return $default;
        $val = $record->value;
        // Try to decode JSON values
        $decoded = json_decode($val, true);
        return json_last_error() === JSON_ERROR_NONE ? $decoded : $val;
    }

    public static function setValue(string $key, $value)
    {
        $save = is_scalar($value) ? (string) $value : json_encode($value);
        return static::updateOrCreate(['key' => $key], ['value' => $save]);
    }
}
