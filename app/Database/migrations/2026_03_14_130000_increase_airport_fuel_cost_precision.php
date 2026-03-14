<?php

use App\Contracts\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up()
    {
        $this->modifyColumn('airports', 'fuel_100ll_cost', 'DECIMAL(10,4) UNSIGNED NULL DEFAULT 0.0000');
        $this->modifyColumn('airports', 'fuel_jeta_cost', 'DECIMAL(10,4) UNSIGNED NULL DEFAULT 0.0000');
        $this->modifyColumn('airports', 'fuel_mogas_cost', 'DECIMAL(10,4) UNSIGNED NULL DEFAULT 0.0000');
    }

    private function modifyColumn(string $table, string $column, string $definition): void
    {
        if (!Schema::hasTable($table) || !Schema::hasColumn($table, $column)) {
            return;
        }

        DB::statement(sprintf(
            'ALTER TABLE `%s` MODIFY `%s` %s',
            $table,
            $column,
            $definition
        ));
    }
};
