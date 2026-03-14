<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('airports')) {
            return;
        }

        Schema::table('airports', function (Blueprint $table) {
            if (!Schema::hasColumn('airports', 'max_runway_length_ft')) {
                $table->unsignedInteger('max_runway_length_ft')->nullable()->after('airport_type')->index();
            }
            if (!Schema::hasColumn('airports', 'runway_surface_group')) {
                $table->string('runway_surface_group', 20)->nullable()->after('max_runway_length_ft');
            }
            if (!Schema::hasColumn('airports', 'scheduled_service')) {
                $table->boolean('scheduled_service')->default(false)->after('timezone')->index();
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('airports')) {
            return;
        }

        Schema::table('airports', function (Blueprint $table) {
            foreach (['max_runway_length_ft', 'runway_surface_group', 'scheduled_service'] as $column) {
                if (Schema::hasColumn('airports', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
