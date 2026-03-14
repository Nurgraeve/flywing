<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AirportEconomicsService
{
    public function summary(): array
    {
        $empty = [
            'total' => 0,
            'hubs' => 0,
            'with_jeta' => 0,
            'with_avgas' => 0,
            'with_mogas' => 0,
            'avg_ground_handling' => 0.0,
            'avg_jeta' => 0.0,
            'highest_jeta' => null,
            'lowest_jeta' => null,
            'commerce_quotes_total' => 0,
            'commerce_quotes_active' => 0,
        ];

        if (!Schema::hasTable('airports')) {
            return $empty;
        }

        $stats = DB::table('airports')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN hub = 1 THEN 1 ELSE 0 END) as hubs')
            ->selectRaw('SUM(CASE WHEN COALESCE(fuel_jeta_cost, 0) > 0 THEN 1 ELSE 0 END) as with_jeta')
            ->selectRaw('SUM(CASE WHEN COALESCE(fuel_100ll_cost, 0) > 0 THEN 1 ELSE 0 END) as with_avgas')
            ->selectRaw('SUM(CASE WHEN COALESCE(fuel_mogas_cost, 0) > 0 THEN 1 ELSE 0 END) as with_mogas')
            ->selectRaw('AVG(COALESCE(ground_handling_cost, 0)) as avg_ground_handling')
            ->selectRaw('AVG(NULLIF(fuel_jeta_cost, 0)) as avg_jeta')
            ->first();

        $highestJetA = DB::table('airports')
            ->select('icao', 'country', 'fuel_jeta_cost')
            ->where('fuel_jeta_cost', '>', 0)
            ->orderByDesc('fuel_jeta_cost')
            ->first();

        $lowestJetA = DB::table('airports')
            ->select('icao', 'country', 'fuel_jeta_cost')
            ->where('fuel_jeta_cost', '>', 0)
            ->orderBy('fuel_jeta_cost')
            ->first();

        $quoteStats = (object) ['total' => 0, 'active' => 0];
        if (Schema::hasTable('fw_commerce_fuel_quotes')) {
            $quoteStats = DB::table('fw_commerce_fuel_quotes')
                ->selectRaw('COUNT(*) as total')
                ->selectRaw('SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active')
                ->first();
        }

        return [
            'total' => (int) ($stats->total ?? 0),
            'hubs' => (int) ($stats->hubs ?? 0),
            'with_jeta' => (int) ($stats->with_jeta ?? 0),
            'with_avgas' => (int) ($stats->with_avgas ?? 0),
            'with_mogas' => (int) ($stats->with_mogas ?? 0),
            'avg_ground_handling' => round((float) ($stats->avg_ground_handling ?? 0), 2),
            'avg_jeta' => round((float) ($stats->avg_jeta ?? 0), 4),
            'highest_jeta' => $highestJetA,
            'lowest_jeta' => $lowestJetA,
            'commerce_quotes_total' => (int) ($quoteStats->total ?? 0),
            'commerce_quotes_active' => (int) ($quoteStats->active ?? 0),
        ];
    }

    public function recalculateAirports(bool $truncate = false): array
    {
        @set_time_limit(0);

        $parameters = [];
        if ($truncate) {
            $parameters['--truncate'] = true;
        }

        Artisan::call('flywing:sync-civil-airports', $parameters);

        return [
            'output' => trim(Artisan::output()),
            'summary' => $this->summary(),
        ];
    }

    public function syncCommerceFuelQuotes(?string $airportId = null): array
    {
        if (!Schema::hasTable('fw_commerce_fuel_quotes') || !Schema::hasTable('airports')) {
            return [
                'enabled' => false,
                'created' => 0,
                'updated' => 0,
                'disabled' => 0,
            ];
        }

        $query = DB::table('airports')
            ->select('id', 'fuel_jeta_cost', 'fuel_100ll_cost', 'fuel_mogas_cost')
            ->orderBy('id');

        if (!empty($airportId)) {
            $query->where('id', strtoupper(trim($airportId)));
        }

        $created = 0;
        $updated = 0;
        $disabled = 0;
        $now = now();

        foreach ($query->cursor() as $airport) {
            $prices = [
                'jet_a1' => (float) ($airport->fuel_jeta_cost ?? 0),
                'avgas' => (float) ($airport->fuel_100ll_cost ?? 0),
                'mogas' => (float) ($airport->fuel_mogas_cost ?? 0),
            ];

            foreach ($prices as $fuelType => $price) {
                $baseQuery = DB::table('fw_commerce_fuel_quotes')
                    ->where('airport_id', strtoupper((string) $airport->id))
                    ->where('fuel_type', $fuelType);

                $existing = (clone $baseQuery)->first();

                if ($price <= 0) {
                    if ($existing) {
                        $disabled += $baseQuery->update([
                            'is_active' => 0,
                            'updated_at' => $now,
                        ]);
                    }

                    continue;
                }

                if ($existing) {
                    $baseQuery->update([
                        'unit' => 'liters',
                        'price_per_unit' => $price,
                        'is_active' => 1,
                        'updated_at' => $now,
                    ]);
                    $updated++;
                    continue;
                }

                DB::table('fw_commerce_fuel_quotes')->insert([
                    'airport_id' => strtoupper((string) $airport->id),
                    'fuel_type' => $fuelType,
                    'unit' => 'liters',
                    'price_per_unit' => $price,
                    'is_active' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $created++;
            }
        }

        return [
            'enabled' => true,
            'created' => $created,
            'updated' => $updated,
            'disabled' => $disabled,
        ];
    }
}
