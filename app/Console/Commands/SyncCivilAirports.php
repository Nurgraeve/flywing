<?php

namespace App\Console\Commands;

use App\Contracts\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SyncCivilAirports extends Command
{
    private const DEFAULT_JETA_PRICE = 1.05;

    protected $signature = 'flywing:sync-civil-airports
                            {--truncate : Empty the airports table before import}
                            {--source=https://ourairports.com/data : Base URL for the CSV source}';

    protected $description = 'Sync real-world civilian airports and aerodromes into the airports table';

    private const BATCH_SIZE = 500;

    private array $militaryTerms = [
        ' military',
        'military ',
        'air base',
        'airbase',
        'air force',
        'army airfield',
        'army heliport',
        'naval air station',
        'naval air facility',
        'naval support',
        'marine corps',
        'base aerienne',
        'base aerea',
        'base aeronavale',
        'base aeronaval',
        'militair',
        'luftwaffe',
        'defence',
        'defense',
        ' usaf',
        ' raf ',
        ' afb',
        ' nas ',
    ];

    public function handle()
    {
        $baseUrl = rtrim((string) $this->option('source'), '/');

        $airportsPath = storage_path('app/import_airports.csv');
        $countriesPath = storage_path('app/import_countries.csv');
        $regionsPath = storage_path('app/import_regions.csv');
        $runwaysPath = storage_path('app/import_runways.csv');

        $this->info('Downloading source files...');
        $this->downloadCsv($baseUrl.'/airports.csv', $airportsPath);
        $this->downloadCsv($baseUrl.'/countries.csv', $countriesPath);
        $this->downloadCsv($baseUrl.'/regions.csv', $regionsPath);
        $this->downloadCsv($baseUrl.'/runways.csv', $runwaysPath);

        $countries = $this->loadKeyMap($countriesPath, 'code', 'name');
        $regions = $this->loadKeyMap($regionsPath, 'code', 'name');
        $runwayStats = $this->loadRunwayStats($runwaysPath);
        $existing = DB::table('airports')
            ->select(
                'id',
                'hub',
                'timezone',
                'scheduled_service',
                'max_runway_length_ft',
                'runway_surface_group',
                'ground_handling_cost',
                'fuel_100ll_cost',
                'fuel_jeta_cost',
                'fuel_mogas_cost'
            )
            ->get()
            ->keyBy('id');

        if ($this->option('truncate')) {
            DB::table('airports')->truncate();
            $existing = collect();
            $this->info('Airports table truncated');
        }

        $stats = [
            'processed' => 0,
            'imported' => 0,
            'skipped_type' => 0,
            'skipped_code' => 0,
            'skipped_military' => 0,
            'skipped_name' => 0,
        ];

        $handle = fopen($airportsPath, 'rb');
        if ($handle === false) {
            $this->error('Unable to open airports CSV');
            return self::FAILURE;
        }

        $headers = fgetcsv($handle);
        if ($headers === false) {
            fclose($handle);
            $this->error('Airports CSV is empty');
            return self::FAILURE;
        }

        $headers = array_map(
            static fn ($value) => trim((string) $value, "\" \t\n\r\0\x0B"),
            $headers
        );

        $batch = [];

        while (($row = fgetcsv($handle)) !== false) {
            if (\count($row) !== \count($headers)) {
                continue;
            }

            $record = array_combine($headers, $row);
            if (!is_array($record)) {
                continue;
            }

            $stats['processed']++;

            if (!$this->isAllowedType((string) ($record['type'] ?? ''))) {
                $stats['skipped_type']++;
                continue;
            }

            $name = $this->limitString(trim((string) ($record['name'] ?? '')), 100);
            if ($name === '') {
                $stats['skipped_name']++;
                continue;
            }

            $code = $this->resolveAirportCode($record);
            if ($code === null) {
                $stats['skipped_code']++;
                continue;
            }

            if ($this->isMilitary($record)) {
                $stats['skipped_military']++;
                continue;
            }

            $countryCode = strtoupper(trim((string) ($record['iso_country'] ?? '')));
            $regionCode = strtoupper(trim((string) ($record['iso_region'] ?? '')));
            $municipality = trim((string) ($record['municipality'] ?? ''));
            $regionName = $regions[$regionCode] ?? null;
            $countryName = $countries[$countryCode] ?? $countryCode ?: null;
            $location = $this->limitString(implode(', ', array_filter([$municipality, $regionName])), 100);
            $existingRow = $existing[$code] ?? null;
            $runway = $runwayStats[(string) ($record['id'] ?? '')] ?? null;
            $jetA = $this->resolveJetAFuelCost($countryName, $existingRow);
            $fuelProfile = $this->resolveFuelProfile($record, $countryName, $jetA);
            $ghCost = $this->resolveGroundHandlingCost($record, $jetA);

            $batch[] = [
                'id' => $code,
                'iata' => $this->nullableString($record['iata_code'] ?? null, 5),
                'icao' => $code,
                'airport_type' => $this->nullableString($record['type'] ?? null, 30),
                'name' => $name,
                'location' => $location !== '' ? $location : null,
                'country' => $this->nullableString($countryName, 64),
                'timezone' => $existingRow->timezone ?? null,
                'scheduled_service' => strtolower(trim((string) ($record['scheduled_service'] ?? 'no'))) === 'yes',
                'max_runway_length_ft' => $runway['max_runway_length_ft'] ?? ($existingRow->max_runway_length_ft ?? null),
                'runway_surface_group' => $runway['runway_surface_group'] ?? ($existingRow->runway_surface_group ?? null),
                'hub' => (bool) ($existingRow->hub ?? false),
                'notes' => $this->buildNotes($record, $regionName, $jetA, $fuelProfile, $ghCost, $runway),
                'lat' => $this->normalizeCoordinate($record['latitude_deg'] ?? null),
                'lon' => $this->normalizeCoordinate($record['longitude_deg'] ?? null),
                'ground_handling_cost' => $ghCost,
                'fuel_100ll_cost' => $fuelProfile['avgas'],
                'fuel_jeta_cost' => $jetA,
                'fuel_mogas_cost' => $fuelProfile['mogas'],
            ];

            if (\count($batch) >= self::BATCH_SIZE) {
                $stats['imported'] += $this->flushBatch($batch);
                $batch = [];
                $this->line('Processed '.$stats['processed'].' rows...');
            }
        }

        fclose($handle);

        if (!empty($batch)) {
            $stats['imported'] += $this->flushBatch($batch);
        }

        $total = DB::table('airports')->count();

        $this->info('Civil airport sync complete');
        $this->line('Processed: '.$stats['processed']);
        $this->line('Imported or updated: '.$stats['imported']);
        $this->line('Skipped by type: '.$stats['skipped_type']);
        $this->line('Skipped by code: '.$stats['skipped_code']);
        $this->line('Skipped as military: '.$stats['skipped_military']);
        $this->line('Skipped by name: '.$stats['skipped_name']);
        $this->line('Airports total in DB: '.$total);

        return self::SUCCESS;
    }

    private function downloadCsv(string $url, string $target): void
    {
        $response = Http::timeout(180)
            ->withoutVerifying()
            ->withUserAgent('Flywing Airport Sync')
            ->get($url);

        if (!$response->successful()) {
            throw new \RuntimeException('Unable to download '.$url.' (HTTP '.$response->status().')');
        }

        file_put_contents($target, $response->body());
    }

    private function loadKeyMap(string $path, string $keyColumn, string $valueColumn): array
    {
        $map = [];
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            return $map;
        }

        $headers = fgetcsv($handle);
        if ($headers === false) {
            fclose($handle);
            return $map;
        }

        $headers = array_map(
            static fn ($value) => trim((string) $value, "\" \t\n\r\0\x0B"),
            $headers
        );

        while (($row = fgetcsv($handle)) !== false) {
            if (\count($row) !== \count($headers)) {
                continue;
            }

            $record = array_combine($headers, $row);
            if (!is_array($record)) {
                continue;
            }

            $key = strtoupper(trim((string) ($record[$keyColumn] ?? '')));
            $value = trim((string) ($record[$valueColumn] ?? ''));
            if ($key !== '' && $value !== '') {
                $map[$key] = $value;
            }
        }

        fclose($handle);

        return $map;
    }

    private function isAllowedType(string $type): bool
    {
        return in_array($type, ['large_airport', 'medium_airport', 'small_airport'], true);
    }

    private function resolveAirportCode(array $record): ?string
    {
        $candidates = [
            $record['gps_code'] ?? null,
            $record['icao_code'] ?? null,
            $record['ident'] ?? null,
            $record['local_code'] ?? null,
        ];

        foreach ($candidates as $candidate) {
            $code = strtoupper(trim((string) $candidate));
            $code = preg_replace('/[^A-Z0-9]/', '', $code) ?? '';
            if ($code !== '' && strlen($code) >= 2 && strlen($code) <= 5) {
                return $code;
            }
        }

        return null;
    }

    private function isMilitary(array $record): bool
    {
        $haystack = strtolower(trim(
            (string) ($record['name'] ?? '').' '.(string) ($record['keywords'] ?? '')
        ));

        foreach ($this->militaryTerms as $term) {
            if (str_contains($haystack, $term)) {
                return true;
            }
        }

        if (preg_match('/\b(raf|afb|nas|mcas|rnas)\b/', $haystack) === 1) {
            return true;
        }

        return false;
    }

    private function buildNotes(array $record, ?string $regionName, float $jetA, array $fuelProfile, float $ghCost, ?array $runway = null): ?string
    {
        $parts = [
            'Source: OurAirports',
            'Type: '.trim((string) ($record['type'] ?? '')),
            'JetA baseline 2026-03-09: '.number_format($jetA, 3, '.', '').' USD/L',
            '100LL model: '.number_format($fuelProfile['avgas'], 3, '.', '').' USD/L',
            'MOGAS model: '.number_format($fuelProfile['mogas'], 3, '.', '').' USD/L',
            'GH model: '.number_format($ghCost, 2, '.', '').' USD',
        ];

        if (!empty($runway['max_runway_length_ft'])) {
            $parts[] = 'Max runway: '.(int) $runway['max_runway_length_ft'].' ft';
        }
        if (!empty($runway['runway_surface_group'])) {
            $parts[] = 'Runway surface: '.$runway['runway_surface_group'];
        }

        $municipality = trim((string) ($record['municipality'] ?? ''));
        if ($municipality !== '') {
            $parts[] = 'Municipality: '.$municipality;
        }

        if (!empty($regionName)) {
            $parts[] = 'Region: '.$regionName;
        }

        $scheduledService = trim((string) ($record['scheduled_service'] ?? ''));
        if ($scheduledService !== '') {
            $parts[] = 'Scheduled service: '.$scheduledService;
        }

        $wiki = trim((string) ($record['wikipedia_link'] ?? ''));
        if ($wiki !== '') {
            $parts[] = 'Wiki: '.$wiki;
        }

        return implode(' | ', $parts);
    }

    private function resolveJetAFuelCost(?string $countryName, ?object $existingRow): float
    {
        $normalized = $this->normalizeCountryName($countryName);
        $prices = $this->jetAPricesByCountry();

        if (isset($prices[$normalized])) {
            return $prices[$normalized];
        }

        $existing = (float) ($existingRow->fuel_jeta_cost ?? 0);
        if ($existing > 0) {
            return $existing;
        }

        return self::DEFAULT_JETA_PRICE;
    }

    private function resolveFuelProfile(array $record, ?string $countryName, float $jetA): array
    {
        $airportType = (string) ($record['type'] ?? '');
        $country = $this->normalizeCountryName($countryName);
        $scheduled = strtolower(trim((string) ($record['scheduled_service'] ?? 'no'))) === 'yes';
        $hasIata = trim((string) ($record['iata_code'] ?? '')) !== '';

        $avgasCountries = $this->avgasCountries();
        $mogasCountries = $this->mogasCountries();

        $hasAvgas = false;
        if ($airportType === 'small_airport') {
            $hasAvgas = true;
        } elseif ($airportType === 'medium_airport') {
            $hasAvgas = isset($avgasCountries[$country]) || !$scheduled || !$hasIata;
        }

        $hasMogas = $airportType === 'small_airport' && isset($mogasCountries[$country]);

        $avgas = 0.0;
        $mogas = 0.0;

        if ($hasAvgas) {
            $avgasMultiplier = $airportType === 'medium_airport' ? 1.48 : 1.36;
            $avgas = round(max(0.72, ($jetA * $avgasMultiplier) + 0.14), 4);
        }

        if ($hasMogas) {
            $mogas = round(max(0.62, ($jetA * 0.92) + 0.05), 4);
        }

        return [
            'avgas' => $avgas,
            'mogas' => $mogas,
        ];
    }

    private function resolveGroundHandlingCost(array $record, float $jetA): float
    {
        $airportType = (string) ($record['type'] ?? '');
        $scheduled = strtolower(trim((string) ($record['scheduled_service'] ?? 'no'))) === 'yes';
        $hasIata = trim((string) ($record['iata_code'] ?? '')) !== '';

        $base = match ($airportType) {
            'large_airport' => 1450.0,
            'medium_airport' => $scheduled ? 260.0 : 180.0,
            default => ($scheduled || $hasIata) ? 68.0 : 32.0,
        };

        $countryFactor = pow(max(0.20, $jetA) / self::DEFAULT_JETA_PRICE, 0.65);
        $countryFactor = min(2.25, max(0.55, $countryFactor));

        if ($scheduled) {
            $base *= 1.12;
        }

        if ($hasIata) {
            $base *= 1.05;
        }

        return round($base * $countryFactor, 2);
    }

    private function loadRunwayStats(string $path): array
    {
        $stats = [];
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            return $stats;
        }

        $headers = fgetcsv($handle);
        if ($headers === false) {
            fclose($handle);
            return $stats;
        }

        $headers = array_map(
            static fn ($value) => trim((string) $value, "\" \t\n\r\0\x0B"),
            $headers
        );

        while (($row = fgetcsv($handle)) !== false) {
            if (\count($row) !== \count($headers)) {
                continue;
            }

            $record = array_combine($headers, $row);
            if (!is_array($record)) {
                continue;
            }

            if ((string) ($record['closed'] ?? '0') === '1') {
                continue;
            }

            $airportRef = trim((string) ($record['airport_ref'] ?? ''));
            if ($airportRef === '') {
                continue;
            }

            $lengthFt = (int) round((float) ($record['length_ft'] ?? 0));
            $surface = strtoupper(trim((string) ($record['surface'] ?? '')));
            $surfaceGroup = $this->classifyRunwaySurface($surface);

            $current = $stats[$airportRef] ?? [
                'max_runway_length_ft' => 0,
                'runway_surface_group' => null,
                'surface_priority' => 0,
            ];

            if ($lengthFt > (int) $current['max_runway_length_ft']) {
                $current['max_runway_length_ft'] = $lengthFt;
            }

            $priority = $this->runwaySurfacePriority($surfaceGroup);
            if ($priority > (int) $current['surface_priority']) {
                $current['runway_surface_group'] = $surfaceGroup;
                $current['surface_priority'] = $priority;
            }

            $stats[$airportRef] = $current;
        }

        fclose($handle);

        return $stats;
    }

    private function classifyRunwaySurface(string $surface): string
    {
        if ($surface === '') {
            return 'unknown';
        }

        $hardTerms = ['ASP', 'ASPH', 'BIT', 'CON', 'CONC', 'PEM', 'PAVED', 'TAR', 'MAC', 'CLA'];
        $waterTerms = ['WATER', 'SEA', 'LAKE'];

        foreach ($waterTerms as $term) {
            if (str_contains($surface, $term)) {
                return 'water';
            }
        }

        foreach ($hardTerms as $term) {
            if (str_contains($surface, $term)) {
                return 'hard';
            }
        }

        return 'soft';
    }

    private function runwaySurfacePriority(?string $surfaceGroup): int
    {
        return match ($surfaceGroup) {
            'hard' => 3,
            'soft' => 2,
            'water' => 1,
            default => 0,
        };
    }

    private function normalizeCountryName(?string $value): string
    {
        $value = Str::ascii((string) $value);
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', ' ', $value) ?? '';

        return trim($value);
    }

    private function jetAPricesByCountry(): array
    {
        return [
            'iran' => 0.003,
            'egypt' => 0.337,
            'kuwait' => 0.374,
            'saudi arabia' => 0.424,
            'bahrain' => 0.424,
            'india' => 0.508,
            'cameroon' => 0.620,
            'sri lanka' => 0.627,
            'trinidad and tobago' => 0.663,
            'guyana' => 0.741,
            'barbados' => 0.759,
            'fiji' => 0.768,
            'jordan' => 0.776,
            'japan' => 0.780,
            'gabon' => 0.798,
            'saint lucia' => 0.810,
            'st lucia' => 0.810,
            'honduras' => 0.811,
            'bolivia' => 0.816,
            'curacao' => 0.836,
            'madagascar' => 0.842,
            'grenada' => 0.851,
            'nigeria' => 0.897,
            'bangladesh' => 0.914,
            'south africa' => 0.933,
            'ethiopia' => 0.934,
            'nepal' => 0.966,
            'dominica' => 0.984,
            'south korea' => 1.023,
            'korea south' => 1.023,
            'dominican republic' => 1.038,
            'mozambique' => 1.046,
            'chile' => 1.058,
            'aruba' => 1.068,
            'zambia' => 1.085,
            'malawi' => 1.100,
            'tanzania' => 1.129,
            'belize' => 1.133,
            'pakistan' => 1.141,
            'togo' => 1.155,
            'kenya' => 1.175,
            'jamaica' => 1.183,
            'cyprus' => 1.195,
            'haiti' => 1.238,
            'central african republic' => 1.241,
            'vietnam' => 1.246,
            'viet nam' => 1.246,
            'bosnia and herzegovina' => 1.249,
            'cote d ivoire' => 1.252,
            'ivory coast' => 1.252,
            'guatemala' => 1.274,
            'nicaragua' => 1.312,
            'democratic republic of the congo' => 1.322,
            'uruguay' => 1.373,
            'burundi' => 1.388,
            'taiwan' => 1.421,
            'sierra leone' => 1.424,
            'cape verde' => 1.447,
            'mayotte' => 1.463,
            'philippines' => 1.468,
            'benin' => 1.512,
            'belgium' => 1.839,
            'turkey' => 1.888,
            'wallis and futuna' => 1.914,
            'seychelles' => 2.252,
        ];
    }

    private function avgasCountries(): array
    {
        return array_fill_keys([
            'united states',
            'canada',
            'australia',
            'new zealand',
            'united kingdom',
            'ireland',
            'france',
            'belgium',
            'netherlands',
            'luxembourg',
            'germany',
            'switzerland',
            'austria',
            'spain',
            'portugal',
            'italy',
            'sweden',
            'norway',
            'finland',
            'denmark',
            'iceland',
            'poland',
            'czech republic',
            'hungary',
            'south africa',
            'namibia',
            'botswana',
            'japan',
            'chile',
            'argentina',
            'mexico',
            'brazil',
            'colombia',
            'peru',
            'ecuador',
            'costa rica',
            'honduras',
            'belize',
            'guatemala',
            'panama',
        ], true);
    }

    private function mogasCountries(): array
    {
        return array_fill_keys([
            'france',
            'belgium',
            'netherlands',
            'luxembourg',
            'germany',
            'switzerland',
            'austria',
            'czech republic',
            'poland',
            'hungary',
            'italy',
            'spain',
            'portugal',
            'sweden',
            'norway',
            'finland',
            'denmark',
            'united kingdom',
            'ireland',
        ], true);
    }

    private function normalizeCoordinate($value): float
    {
        return round((float) $value, 5);
    }

    private function nullableString($value, int $maxLength): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        return $this->limitString($value, $maxLength);
    }

    private function limitString(string $value, int $maxLength): string
    {
        if (mb_strlen($value) <= $maxLength) {
            return $value;
        }

        return mb_substr($value, 0, $maxLength);
    }

    private function flushBatch(array $batch): int
    {
        DB::table('airports')->upsert(
            $batch,
            ['id'],
            [
                'iata',
                'icao',
                'airport_type',
                'name',
                'location',
                'country',
                'timezone',
                'scheduled_service',
                'max_runway_length_ft',
                'runway_surface_group',
                'hub',
                'notes',
                'lat',
                'lon',
                'ground_handling_cost',
                'fuel_100ll_cost',
                'fuel_jeta_cost',
                'fuel_mogas_cost',
            ]
        );

        return \count($batch);
    }
}
