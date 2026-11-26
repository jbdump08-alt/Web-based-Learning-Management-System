<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const LEGACY_TYPES = [
        'clean-bar-area' => 'INTRODUCTION',
        'prepare-espresso' => 'BASIC COMPETENCIES',
        'texture-milk' => 'BASIC COMPETENCIES',
        'operate-bar' => 'BASIC COMPETENCIES',
        'prepare-coffee-beverages' => 'COMMON COMPETENCIES',
        'prepare-mix-cocktails' => 'COMMON COMPETENCIES',
        'maintain-machine-equipment' => 'CORE COMPETENCIES',
        'cashiering-general-control' => 'CORE COMPETENCIES',
        'provide-wine-service' => 'CORE COMPETENCIES',
        'prepare-dining-area' => 'CORE COMPETENCIES',
        'provide-food-beverage-service' => 'CORE COMPETENCIES',
        'close-dining-area' => 'CORE COMPETENCIES',
        'provide-room-service' => 'CORE COMPETENCIES',
    ];

    public function up(): void
    {
        DB::table('learning_modules')
            ->whereNotNull('competency_key')
            ->update(['type' => 'COMPETENCY']);
    }

    public function down(): void
    {
        foreach (self::LEGACY_TYPES as $competencyKey => $legacyType) {
            DB::table('learning_modules')
                ->where('competency_key', $competencyKey)
                ->where('type', 'COMPETENCY')
                ->update(['type' => $legacyType]);
        }
    }
};
