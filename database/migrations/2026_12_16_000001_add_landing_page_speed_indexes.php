<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $indexes = [
            ['landing_page_views', 'idx_lp_views_lp_visitor_created', 'landing_page_id, visitor_id, created_at'],
            ['telegram_invites', 'idx_tg_inv_channel_status_id', 'telegram_channel_id, status, id'],
            ['telegram_invites', 'idx_tg_inv_sess_visitor_status', 'tracking_session_id, visitor_id, status'],
            ['telegram_channels', 'idx_tg_channels_lp_active', 'landing_page_id, is_active'],
            ['telegram_channels', 'idx_tg_channels_client_active_id', 'client_id, is_active, id'],
            ['landing_pages', 'idx_lp_slug_active', 'slug, is_active'],
            ['ctas', 'idx_ctas_token_active', 'tracking_token, is_active'],
            ['tracking_sessions', 'idx_trk_sess_visitor_id', 'visitor_id, id'],
            ['cta_clicks', 'idx_cta_clicks_visitor_lp_created', 'visitor_id, landing_page_id, created_at'],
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
            'idx_lp_views_lp_visitor_created',
            'idx_tg_inv_channel_status_id',
            'idx_tg_inv_sess_visitor_status',
            'idx_tg_channels_lp_active',
            'idx_tg_channels_client_active_id',
            'idx_lp_slug_active',
            'idx_ctas_token_active',
            'idx_trk_sess_visitor_id',
            'idx_cta_clicks_visitor_lp_created',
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
