<?php

use App\Contracts\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up()
    {
        $this->modifyColumn('airports', 'id', 'VARCHAR(5) NOT NULL');
        $this->modifyColumn('airports', 'icao', 'VARCHAR(5) NOT NULL');
        $this->modifyColumn('airports', 'iata', 'VARCHAR(5) NULL');

        $this->modifyColumn('flights', 'dpt_airport_id', 'VARCHAR(5) NOT NULL');
        $this->modifyColumn('flights', 'arr_airport_id', 'VARCHAR(5) NOT NULL');
        $this->modifyColumn('flights', 'alt_airport_id', 'VARCHAR(5) NULL');

        $this->modifyColumn('pireps', 'dpt_airport_id', 'VARCHAR(5) NOT NULL');
        $this->modifyColumn('pireps', 'arr_airport_id', 'VARCHAR(5) NOT NULL');
        $this->modifyColumn('pireps', 'alt_airport_id', 'VARCHAR(5) NULL');

        $this->modifyColumn('fw_commerce_fuel_quotes', 'airport_id', 'VARCHAR(5) NULL');
        $this->modifyColumn('fw_commerce_fuel_purchases', 'airport_id', 'VARCHAR(5) NULL');

        $this->modifyColumn('fw_dispatch_briefings', 'departure_airport_id', 'VARCHAR(5) NULL');
        $this->modifyColumn('fw_dispatch_briefings', 'arrival_airport_id', 'VARCHAR(5) NULL');

        $this->modifyColumn('fw_tour_legs', 'departure_airport_id', 'VARCHAR(5) NULL');
        $this->modifyColumn('fw_tour_legs', 'arrival_airport_id', 'VARCHAR(5) NULL');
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
