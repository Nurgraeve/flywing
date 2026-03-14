<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\Controller;
use App\Http\Controllers\Admin\Traits\Importable;
use App\Http\Requests\CreateAirportRequest;
use App\Http\Requests\UpdateAirportRequest;
use App\Models\Airport;
use App\Models\Enums\ImportExportType;
use App\Models\Expense;
use App\Repositories\AirportRepository;
use App\Services\AirportEconomicsService;
use App\Services\ExportService;
use App\Services\ImportService;
use App\Support\Timezonelist;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;

class AirportController extends Controller
{
    use Importable;

    private AirportRepository $airportRepo;
    private AirportEconomicsService $airportEconomicsService;
    private ImportService $importSvc;

    /**
     * @param AirportRepository $airportRepo
     * @param ImportService     $importSvc
     */
    public function __construct(
        AirportRepository $airportRepo,
        AirportEconomicsService $airportEconomicsService,
        ImportService $importSvc
    ) {
        $this->airportRepo = $airportRepo;
        $this->airportEconomicsService = $airportEconomicsService;
        $this->importSvc = $importSvc;
    }

    /**
     * Display a listing of the Airport.
     *
     * @param Request $request
     *
     * @throws \Prettus\Repository\Exceptions\RepositoryException
     *
     * @return mixed
     */
    public function index(Request $request)
    {
        $query = Airport::query();
        $search = trim((string) $request->get('search', $request->get('icao', '')));
        $country = trim((string) $request->get('country', ''));
        $hub = $request->get('hub');
        $fuel = trim((string) $request->get('fuel', ''));
        $airportType = trim((string) $request->get('airport_type', ''));

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $like = '%'.$search.'%';
                $builder
                    ->where('icao', 'like', $like)
                    ->orWhere('iata', 'like', $like)
                    ->orWhere('name', 'like', $like)
                    ->orWhere('location', 'like', $like)
                    ->orWhere('country', 'like', $like);
            });
        }

        if ($country !== '') {
            $query->where('country', $country);
        }

        if ($hub !== null && $hub !== '') {
            $query->where('hub', (int) $hub === 1);
        }

        if ($fuel !== '') {
            $column = match ($fuel) {
                'jet_a1' => 'fuel_jeta_cost',
                'avgas' => 'fuel_100ll_cost',
                'mogas' => 'fuel_mogas_cost',
                default => null,
            };

            if ($column !== null) {
                $query->where($column, '>', 0);
            }
        }

        if ($airportType !== '' && in_array($airportType, ['large_airport', 'medium_airport', 'small_airport'], true)) {
            $query->where('airport_type', $airportType);
        }

        $airports = $query
            ->orderBy('icao', 'asc')
            ->paginate();
        $airports->appends($request->query());

        $countries = Airport::query()
            ->whereNotNull('country')
            ->where('country', '!=', '')
            ->distinct()
            ->orderBy('country')
            ->pluck('country');

        return view('admin.airports.index', [
            'airports' => $airports,
            'summary' => $this->airportEconomicsService->summary(),
            'countries' => $countries,
            'filters' => [
                'search' => $search,
                'country' => $country,
                'hub' => $hub,
                'fuel' => $fuel,
                'airport_type' => $airportType,
            ],
        ]);
    }

    /**
     * Show the form for creating a new Airport.
     *
     * @return mixed
     */
    public function create()
    {
        return view('admin.airports.create', [
            'timezones' => Timezonelist::toArray(),
        ]);
    }

    /**
     * Store a newly created Airport in storage.
     *
     * @param CreateAirportRequest $request
     *
     * @throws \Prettus\Validator\Exceptions\ValidatorException
     *
     * @return mixed
     */
    public function store(CreateAirportRequest $request)
    {
        $input = $request->all();
        $input['hub'] = get_truth_state($input['hub']);

        $this->airportRepo->create($input);

        Flash::success('Airport saved successfully.');
        return redirect(route('admin.airports.index'));
    }

    /**
     * Display the specified Airport.
     *
     * @param int $id
     *
     * @return mixed
     */
    public function show($id)
    {
        $airport = $this->airportRepo->findWithoutFail($id);

        if (empty($airport)) {
            Flash::error('Airport not found');
            return redirect(route('admin.airports.index'));
        }

        return view('admin.airports.show', [
            'airport' => $airport,
        ]);
    }

    /**
     * Show the form for editing the specified Airport.
     *
     * @param int $id
     *
     * @return mixed
     */
    public function edit($id)
    {
        $airport = $this->airportRepo->findWithoutFail($id);

        if (empty($airport)) {
            Flash::error('Airport not found');
            return redirect(route('admin.airports.index'));
        }

        return view('admin.airports.edit', [
            'timezones' => Timezonelist::toArray(),
            'airport'   => $airport,
        ]);
    }

    /**
     * Update the specified Airport in storage.
     *
     * @param int                  $id
     * @param UpdateAirportRequest $request
     *
     * @throws \Prettus\Validator\Exceptions\ValidatorException
     *
     * @return mixed
     */
    public function update($id, UpdateAirportRequest $request)
    {
        $airport = $this->airportRepo->findWithoutFail($id);

        if (empty($airport)) {
            Flash::error('Airport not found');
            return redirect(route('admin.airports.index'));
        }

        $attrs = $request->all();
        $attrs['hub'] = get_truth_state($attrs['hub']);

        $this->airportRepo->update($attrs, $id);

        Flash::success('Airport updated successfully.');
        return redirect(route('admin.airports.index'));
    }

    /**
     * Remove the specified Airport from storage.
     *
     * @param int $id
     *
     * @return mixed
     */
    public function destroy($id)
    {
        $airport = $this->airportRepo->findWithoutFail($id);

        if (empty($airport)) {
            Flash::error('Airport not found');
            return redirect(route('admin.airports.index'));
        }

        $this->airportRepo->delete($id);

        Flash::success('Airport deleted successfully.');
        return redirect(route('admin.airports.index'));
    }

    /**
     * Run the airport exporter
     *
     * @param Request $request
     *
     * @throws \League\Csv\Exception
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function export(Request $request)
    {
        $exporter = app(ExportService::class);
        $airports = $this->airportRepo->all();

        $path = $exporter->exportAirports($airports);
        return response()
            ->download($path, 'airports.csv', [
                'content-type' => 'text/csv',
            ])
            ->deleteFileAfterSend(true);
    }

    /**
     * @param Request $request
     *
     * @throws \Illuminate\Validation\ValidationException
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function import(Request $request)
    {
        $logs = [
            'success' => [],
            'errors'  => [],
        ];

        if ($request->isMethod('post')) {
            $logs = $this->importFile($request, ImportExportType::AIRPORT);
        }

        return view('admin.airports.import', [
            'logs' => $logs,
        ]);
    }

    /**
     * @param Airport $airport
     *
     * @return mixed
     */
    protected function return_expenses_view(Airport $airport)
    {
        $airport->refresh();
        return view('admin.airports.expenses', [
            'airport' => $airport,
        ]);
    }

    /**
     * Operations for associating ranks to the subfleet
     *
     * @param         $id
     * @param Request $request
     *
     * @throws \Exception
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function expenses($id, Request $request)
    {
        $airport = $this->airportRepo->findWithoutFail($id);
        if (empty($airport)) {
            return $this->return_expenses_view($airport);
        }

        if ($request->isMethod('get')) {
            return $this->return_expenses_view($airport);
        }

        if ($request->isMethod('post')) {
            $expense = new Expense($request->post());
            $expense->ref_model = Airport::class;
            $expense->ref_model_id = $airport->id;
            $expense->save();
        } elseif ($request->isMethod('put')) {
            $expense = Expense::findOrFail($request->input('expense_id'));
            $expense->{$request->name} = $request->value;
            $expense->save();
        } // dissassociate fare from teh aircraft
        elseif ($request->isMethod('delete')) {
            $expense = Expense::findOrFail($request->input('expense_id'));
            $expense->delete();
        }

        return $this->return_expenses_view($airport);
    }

    /**
     * Set fuel prices for this airport
     *
     * @param Request $request
     *
     * @return mixed
     */
    public function fuel(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|string|exists:airports,id',
            'name' => 'required|in:ground_handling_cost,fuel_jeta_cost,fuel_100ll_cost,fuel_mogas_cost',
            'value' => 'nullable|numeric|min:0|max:999999999',
        ]);

        $airport = $this->airportRepo->findWithoutFail($data['id']);
        if (empty($airport)) {
            Flash::error('Airport not found');

            return redirect(route('admin.airports.index'));
        }

        if ($request->isMethod('put')) {
            $airport->{$data['name']} = $data['value'];
        }

        $airport->save();

        if (in_array($data['name'], ['fuel_jeta_cost', 'fuel_100ll_cost', 'fuel_mogas_cost'], true)) {
            $this->airportEconomicsService->syncCommerceFuelQuotes((string) $airport->id);
        }
    }

    public function recalculateEconomics(Request $request)
    {
        try {
            $airportResult = $this->airportEconomicsService->recalculateAirports($request->boolean('truncate', false));
            $quoteResult = $this->airportEconomicsService->syncCommerceFuelQuotes();
        } catch (\Throwable $e) {
            report($e);
            Flash::error('Airport economics sync failed: '.$e->getMessage());

            return redirect(route('admin.airports.index'));
        }

        $summary = $airportResult['summary'];
        $message = 'Airport economics refreshed: '
            .$summary['total'].' airports, '
            .$summary['with_jeta'].' JetA points, '
            .$summary['with_avgas'].' 100LL points, '
            .$summary['with_mogas'].' MOGAS points.';

        if ($quoteResult['enabled']) {
            $message .= ' Commerce fuel quotes: '
                .$quoteResult['created'].' created, '
                .$quoteResult['updated'].' updated, '
                .$quoteResult['disabled'].' disabled.';
        }

        Flash::success($message);

        return redirect(route('admin.airports.index'));
    }
}
