<?php

use App\Models\LearningModule;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_module_topics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_module_id')->constrained('learning_modules')->cascadeOnDelete();
            $table->string('title');
            $table->string('type')->default('lesson');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        LearningModule::query()->each(function (LearningModule $module): void {
            foreach (['Getting started with bar tools', 'Overview of basic bar tools', 'Workplace safety and bar setup'] as $index => $title) {
                $module->topics()->create([
                    'title' => $index === 2 ? $module->name : $title,
                    'type' => $index === 0 ? 'video' : ($index === 1 ? 'quiz' : 'lesson'),
                    'sort_order' => $index,
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_module_topics');
    }
};
