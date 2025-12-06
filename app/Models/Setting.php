<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'description',
    ];

    protected $casts = [
        'value' => 'array',
    ];

    /**
     * Get a setting value by key with default
     *
     * @param string $key
     * @param mixed $default
     * @param string $type
     * @param string $group
     * @param string $description
     * @return mixed
     */
    public static function get($key, $default = null, $type = 'string', $group = 'general', $description = null)
    {
        $setting = static::where('key', $key)->first();
        
        if (!$setting) {
            // Create the setting with default value if it doesn't exist
            static::set($key, $default, $type, $group, $description);
            return $default;
        }

        // Cast the value based on the type
        switch ($setting->type) {
            case 'boolean':
                return filter_var($setting->value, FILTER_VALIDATE_BOOLEAN);
            case 'integer':
                return (int) $setting->value;
            case 'float':
                return (float) $setting->value;
            case 'array':
                return is_array($setting->value) ? $setting->value : json_decode($setting->value, true);
            default:
                return $setting->value;
        }
    }

    /**
     * Set a setting value
     *
     * @param string $key
     * @param mixed $value
     * @param string $type
     * @param string $group
     * @param string $description
     * @return \App\Models\Setting
     */
    public static function set($key, $value, $type = 'string', $group = 'general', $description = null)
    {
        $setting = static::where('key', $key)->first();
        
        if (!$setting) {
            $setting = new static();
            $setting->key = $key;
            $setting->type = $type;
            $setting->group = $group;
            $setting->description = $description;
        }
        
        $setting->value = $value;
        $setting->save();
        
        return $setting;
    }
}