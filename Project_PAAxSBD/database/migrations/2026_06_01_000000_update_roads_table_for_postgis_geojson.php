<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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

        if (! Schema::hasTable('roads')) {
            return;
        }

        Schema::table('roads', function (Blueprint $table) {
            if (! Schema::hasColumn('roads', 'full_id')) {
                $table->string('full_id', 100)->nullable()->unique()->after('id');
            }

            if (! Schema::hasColumn('roads', 'osm_id')) {
                $table->string('osm_id', 100)->nullable()->index()->after('full_id');
            }

            if (! Schema::hasColumn('roads', 'osm_type')) {
                $table->string('osm_type', 50)->nullable()->after('osm_id');
            }

            if (! Schema::hasColumn('roads', 'surface')) {
                $table->string('surface', 100)->nullable()->after('type');
            }

            if (! Schema::hasColumn('roads', 'oneway')) {
                $table->string('oneway', 20)->nullable()->after('surface');
            }
        });

        DB::statement('ALTER TABLE roads ALTER COLUMN name DROP NOT NULL');

        DB::statement(<<<'SQL'
DO $$
DECLARE
    geom_type text;
BEGIN
    SELECT udt_name
    INTO geom_type
    FROM information_schema.columns
    WHERE table_schema = current_schema()
      AND table_name = 'roads'
      AND column_name = 'geom';

    IF geom_type <> 'geometry' THEN
        ALTER TABLE roads
            ALTER COLUMN geom TYPE geometry(MultiLineString, 4326)
            USING CASE
                WHEN geom IS NULL OR geom = '' THEN NULL
                ELSE ST_Multi(ST_SetSRID(ST_GeomFromGeoJSON(geom), 4326))
            END;
    ELSE
        ALTER TABLE roads
            ALTER COLUMN geom TYPE geometry(MultiLineString, 4326)
            USING ST_Multi(ST_SetSRID(geom, 4326));
    END IF;
END $$;
SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('roads')) {
            return;
        }

        DB::statement(<<<'SQL'
ALTER TABLE roads
    ALTER COLUMN geom TYPE text
    USING CASE
        WHEN geom IS NULL THEN NULL
        ELSE ST_AsGeoJSON(geom)
    END;
SQL);

        Schema::table('roads', function (Blueprint $table) {
            if (Schema::hasColumn('roads', 'oneway')) {
                $table->dropColumn('oneway');
            }

            if (Schema::hasColumn('roads', 'surface')) {
                $table->dropColumn('surface');
            }

            if (Schema::hasColumn('roads', 'osm_type')) {
                $table->dropColumn('osm_type');
            }

            if (Schema::hasColumn('roads', 'osm_id')) {
                $table->dropColumn('osm_id');
            }

            if (Schema::hasColumn('roads', 'full_id')) {
                $table->dropColumn('full_id');
            }
        });

        DB::statement('ALTER TABLE roads ALTER COLUMN name SET NOT NULL');
    }
};
