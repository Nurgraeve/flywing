<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('airports')) {
            return;
        }

        if (!Schema::hasColumn('airports', 'airport_type')) {
            Schema::table('airports', function (Blueprint $table) {
                $table->string('airport_type', 30)->nullable()->after('icao')->index();
            });
        }

        DB::table('airports')
            ->where(function ($query) {
                $query->whereNull('airport_type')->orWhere('airport_type', '');
            })
            ->where('notes', 'like', '%Type: large_airport%')
            ->update(['airport_type' => 'large_airport']);

        DB::table('airports')
            ->where(function ($query) {
                $query->whereNull('airport_type')->orWhere('airport_type', '');
            })
            ->where('notes', 'like', '%Type: medium_airport%')
            ->update(['airport_type' => 'medium_airport']);

        DB::table('airports')
            ->where(function ($query) {
                $query->whereNull('airport_type')->orWhere('airport_type', '');
            })
            ->where('notes', 'like', '%Type: small_airport%')
            ->update(['airport_type' => 'small_airport']);
    }

    public function down(): void
    {
        if (!Schema::hasTable('airports') || !Schema::hasColumn('airports', 'airport_type')) {
            return;
        }

        Schema::table('airports', function (Blueprint $table) {
            $table->dropColumn('airport_type');
        });
    }
};
