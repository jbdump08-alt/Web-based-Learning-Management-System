<?php

namespace Tests\Feature;

use App\Models\LearningModule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LearningModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_instructor_can_upload_a_pdf_module(): void
    {
        Storage::fake('public');
        $instructor = User::factory()->create(['role' => 'instructor']);
        $pdf = UploadedFile::fake()->create('lesson-one.pdf', 120, 'application/pdf');

        $response = $this->actingAs($instructor)->post(route('dashboard.instructor.modules.store'), [
            'name' => 'Lesson One',
            'type' => 'beginner',
            'description' => 'Introduction lesson.',
            'module_file' => $pdf,
        ]);

        $response->assertRedirect(route('dashboard.instructor'));
        $module = LearningModule::firstOrFail();
        Storage::disk('public')->assertExists($module->file_path);
        $this->assertSame('lesson-one.pdf', $module->original_filename);
    }

    public function test_module_upload_accepts_only_pdf_files(): void
    {
        Storage::fake('public');
        $instructor = User::factory()->create(['role' => 'instructor']);
        $file = UploadedFile::fake()->create('lesson-one.docx', 120, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        $response = $this->actingAs($instructor)->post(route('dashboard.instructor.modules.store'), [
            'name' => 'Lesson One',
            'type' => 'beginner',
            'description' => 'Introduction lesson.',
            'module_file' => $file,
        ]);

        $response->assertSessionHasErrors('module_file');
        $this->assertDatabaseCount('learning_modules', 0);
    }
}
