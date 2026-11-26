<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'key',
        'value',
    ];

    public static function maintenanceMode(): bool
    {
        return self::query()->where('key', 'maintenance_mode')->value('value') === '1';
    }

    public static function setMaintenanceMode(bool $enabled): void
    {
        self::query()->updateOrCreate(
            ['key' => 'maintenance_mode'],
            ['value' => $enabled ? '1' : '0'],
        );
    }
}
