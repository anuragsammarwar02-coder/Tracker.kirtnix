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
            ['telegram_events', 'idx_tg_events_bot_update', 'telegram_bot_id, update_id'],
            ['telegram_events', 'idx_tg_events_update_id', 'update_id'],
            ['telegram_channels', 'idx_tg_channels_bot_chat', 'telegram_bot_id, telegram_chat_id'],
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

        // Refresh SQLite planner stats so composite & high-cardinality indexes (update_id, cta_click_id) are always chosen
        if (config('database.default') === 'sqlite') {
            foreach (['telegram_events', 'cta_clicks', 'telegram_invites', 'conversions'] as $table) {
                if (Schema::hasTable($table)) {
                    try {
                        DB::statement("ANALYZE {$table};");
                    } catch (\Throwable $e) {
                        // Ignore
                    }
                }
            }
        }
    }

    public function down(): void
    {
        foreach (['idx_tg_events_bot_update', 'idx_tg_events_update_id', 'idx_tg_channels_bot_chat'] as $indexName) {
            try {
                DB::statement("DROP INDEX IF EXISTS {$indexName};");
            } catch (\Throwable $e) {
                // Ignore
            }
        }
    }
};
