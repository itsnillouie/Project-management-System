<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';

    public static function get($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? (in_array($setting->value, ['true', '1', true]) ? true : (in_array($setting->value, ['false', '0', false]) ? false : $setting->value)) : $default;
    }

    public static function set($key, $value)
    {
        return self::updateOrCreate(
            ['key' => $key],
            ['value' => is_bool($value) ? ($value ? '1' : '0') : $value]
        );
    }
}
