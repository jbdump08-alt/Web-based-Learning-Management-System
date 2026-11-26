<?php

namespace App\Support;

use Illuminate\Support\Str;

class CourseCompetencies
{
    private const DEFINITIONS = [
        'BARISTANCII' => [
            ['key' => 'prepare-espresso', 'label' => '1. Prepare espresso', 'type' => 'COMPETENCY', 'level' => 'basic'],
            ['key' => 'texture-milk', 'label' => '2. Texture milk', 'type' => 'COMPETENCY', 'level' => 'basic'],
            ['key' => 'prepare-coffee-beverages', 'label' => '3. Prepare and serve coffee beverages', 'type' => 'COMPETENCY', 'level' => 'common'],
            ['key' => 'maintain-machine-equipment', 'label' => '4. Perform basic maintenance of machine and equipment', 'type' => 'COMPETENCY', 'level' => 'core'],
            ['key' => 'cashiering-general-control', 'label' => '5. Perform basic cashiering and general control procedures', 'type' => 'COMPETENCY', 'level' => 'core'],
        ],
        'BARTENDINGNCII' => [
            ['key' => 'clean-bar-area', 'label' => '1. Clean bar area', 'type' => 'COMPETENCY', 'level' => 'introduction'],
            ['key' => 'operate-bar', 'label' => '2. Operate bar', 'type' => 'COMPETENCY', 'level' => 'basic'],
            ['key' => 'prepare-mix-cocktails', 'label' => '3. Prepare and mix cocktails and non-alcoholic drinks', 'type' => 'COMPETENCY', 'level' => 'common'],
            ['key' => 'provide-wine-service', 'label' => '4. Provide basic wine service', 'type' => 'COMPETENCY', 'level' => 'core'],
        ],
        'FOODANDBEVERAGE' => [
            ['key' => 'prepare-dining-area', 'label' => '1. Prepare dining room/restaurant area for service', 'type' => 'COMPETENCY', 'level' => 'core'],
            ['key' => 'provide-food-beverage-service', 'label' => '2. Provide food and beverage services to guests', 'type' => 'COMPETENCY', 'level' => 'core'],
            ['key' => 'close-dining-area', 'label' => '3. Close dining room/restaurant area after service', 'type' => 'COMPETENCY', 'level' => 'core'],
            ['key' => 'provide-room-service', 'label' => '4. Provide room service', 'type' => 'COMPETENCY', 'level' => 'core'],
        ],
    ];

    public static function qualificationKey(?string $title): ?string
    {
        $normalized = Str::upper(preg_replace('/\s+/', '', $title ?? ''));

        foreach (array_keys(self::DEFINITIONS) as $key) {
            if ($normalized === $key || ($key === 'FOODANDBEVERAGE' && str_contains($normalized, $key))) {
                return $key;
            }
        }

        return null;
    }

    public static function forQualification(?string $title): array
    {
        $key = self::qualificationKey($title);

        return $key === null ? [] : self::DEFINITIONS[$key];
    }

    public static function find(?string $title, ?string $competencyKey): ?array
    {
        foreach (self::forQualification($title) as $definition) {
            if ($definition['key'] === $competencyKey) {
                return $definition;
            }
        }

        return null;
    }

    public static function defaultFor(?string $title, ?string $type = null): ?array
    {
        $type = match ($type) {
            'INTRODUCTION' => 'introduction',
            'BASIC COMPETENCIES' => 'basic',
            'COMMON COMPETENCIES' => 'common',
            'CORE COMPETENCIES' => 'core',
            default => $type,
        };

        foreach (self::forQualification($title) as $definition) {
            if ($definition['type'] === $type || $definition['level'] === $type) {
                return $definition;
            }
        }

        return self::forQualification($title)[0] ?? null;
    }
}
