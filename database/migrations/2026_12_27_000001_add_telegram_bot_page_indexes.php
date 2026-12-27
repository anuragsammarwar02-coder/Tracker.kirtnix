<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (config('database.default') === 'sqlite') {
            try {
                DB::statement('PRAGMA busy_timeout = 30000;');
            } catch (\Throwable $e) {
                // Ignore if unsupported
            }
        }

        $indexes = [
            ['telegram_events', 'idx_tg_events_bot_id_pk', 'telegram_bot_id, id'],
            ['telegram_events', 'idx_tg_events_bot_type_time', 'telegram_bot_id, event_type, event_time'],
            ['telegram_events', 'idx_tg_events_bot_time', 'telegram_bot_id, event_time'],
        ];

        foreach ($indexes as [$table, $indexName, $columns]) {
            if (Schema::hasTable($table)) {
                try {
                    DB::statement("CREATE INDEX IF NOT EXISTS {$indexName} ON {$table} ({$columns});");
                } catch (\Throwable $e) {
                    // Ignore if already exists or unsupported
                }
            }
        }

        if (config('database.default') === 'sqlite' && Schema::hasTable('telegram_events')) {
            try {
                DB::statement('ANALYZE telegram_events;');
            } catch (\Throwable $e) {
                // Ignore
            }
        }
    }

    public function down(): void
    {
        foreach (['idx_tg_events_bot_id_pk', 'idx_tg_events_bot_type_time', 'idx_tg_events_bot_time'] as $indexName) {
            try {
                DB::statement("DROP INDEX IF EXISTS {$indexName};");
            } catch (\Throwable $e) {
                // Ignore
            }
        }
    }
};
