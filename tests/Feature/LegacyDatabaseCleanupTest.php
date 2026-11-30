<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LegacyDatabaseCleanupTest extends TestCase
{
    use RefreshDatabase;

    public function test_unused_legacy_tables_are_removed_and_active_tables_remain(): void
    {
        foreach (['assignments', 'submissions', 'conversations', 'messages', 'notifications', 'quiz_answer_reviews', 'announcements'] as $table) {
            $this->assertFalse(Schema::hasTable($table), $table . ' should not exist.');
        }

        foreach (['activity_logs', 'instructor_batches', 'quiz_attempts'] as $table) {
            $this->assertTrue(Schema::hasTable($table), $table . ' should remain available.');
        }
    }

    public function test_cleanup_migration_can_be_rolled_back_and_reapplied(): void
    {
        $migration = require database_path('migrations/2026_11_13_000001_drop_unused_legacy_tables.php');
        $migration->down();

        foreach (['assignments', 'submissions', 'conversations', 'messages', 'notifications', 'quiz_answer_reviews'] as $table) {
            $this->assertTrue(Schema::hasTable($table), $table . ' should be restored by rollback.');
        }

        $migration->up();

        foreach (['assignments', 'submissions', 'conversations', 'messages', 'notifications', 'quiz_answer_reviews'] as $table) {
            $this->assertFalse(Schema::hasTable($table), $table . ' should be removed after reapplying cleanup.');
        }
    }
}
