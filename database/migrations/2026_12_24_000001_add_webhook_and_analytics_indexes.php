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
            // Critical indexes for Telegram webhook matching (eliminates full-table scans on 3GB+ DBs)
            ['telegram_events', 'idx_tg_events_cta_click_id', 'cta_click_id'],
            ['telegram_events', 'idx_tg_events_chan_user_id', 'telegram_channel_id, telegram_user_id, id'],
            ['telegram_events', 'idx_tg_events_chan_invite', 'telegram_channel_id, invite_link'],
            ['cta_clicks', 'idx_cta_clicks_trk_sess_id', 'tracking_session_id, id'],
            ['cta_clicks', 'idx_cta_clicks_client_created', 'client_id, created_at'],
            ['conversions', 'idx_conv_chan_user', 'telegram_channel_id, telegram_user_id'],
            ['telegram_invites', 'idx_tg_inv_link_status', 'invite_link, status'],

            // Covering composite indexes for Dashboard & Analytics date/unique filters
            ['landing_page_views', 'idx_lp_views_client_unique_viewed', 'client_id, is_unique, viewed_at'],
            ['cta_clicks', 'idx_cta_clicks_client_unique_clicked', 'client_id, is_unique, clicked_at'],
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
    }

    public function down(): void
    {
        $indexNames = [
            'idx_tg_events_cta_click_id',
            'idx_tg_events_chan_user_id',
            'idx_tg_events_chan_invite',
            'idx_cta_clicks_trk_sess_id',
            'idx_cta_clicks_client_created',
            'idx_conv_chan_user',
            'idx_tg_inv_link_status',
            'idx_lp_views_client_unique_viewed',
            'idx_cta_clicks_client_unique_clicked',
        ];

        foreach ($indexNames as $indexName) {
            try {
                DB::statement("DROP INDEX IF EXISTS {$indexName};");
            } catch (\Throwable $e) {
                // Ignore
            }
        }
    }
};
