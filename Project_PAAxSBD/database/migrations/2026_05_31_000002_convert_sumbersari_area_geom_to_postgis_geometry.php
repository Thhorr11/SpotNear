<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('CREATE EXTENSION IF NOT EXISTS postgis');

        if (! Schema::hasTable('sumbersari_areas') || ! Schema::hasColumn('sumbersari_areas', 'geom')) {
            return;
        }

        DB::statement(<<<'SQL'
DO $$
DECLARE
    geom_type text;
BEGIN
    SELECT udt_name
    INTO geom_type
    FROM information_schema.columns
    WHERE table_schema = current_schema()
      AND table_name = 'sumbersari_areas'
      AND column_name = 'geom';

    IF geom_type <> 'geometry' THEN
        ALTER TABLE sumbersari_areas
            ALTER COLUMN geom TYPE geometry(Polygon, 4326)
            USING CASE
                WHEN geom IS NULL OR geom = '' THEN NULL
                ELSE ST_SetSRID(ST_GeomFromGeoJSON(geom), 4326)
            END;
    END IF;
END $$;
SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('sumbersari_areas') || ! Schema::hasColumn('sumbersari_areas', 'geom')) {
            return;
        }

        DB::statement(<<<'SQL'
ALTER TABLE sumbersari_areas
    ALTER COLUMN geom TYPE text
    USING CASE
        WHEN geom IS NULL THEN NULL
        ELSE ST_AsGeoJSON(geom)
    END;
SQL);
    }
};
