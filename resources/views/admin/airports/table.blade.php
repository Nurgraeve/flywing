<div id="airports_table_wrapper" class="table-responsive">
  <table class="table table-hover" id="airports-table">
    <thead>
      <tr>
        <th>Code</th>
        <th>Aeroport</th>
        <th>Zone</th>
        <th>Exploitation</th>
        <th style="text-align:center;">GH Cost</th>
        <th style="text-align:center;">JetA</th>
        <th style="text-align:center;">100LL</th>
        <th style="text-align:center;">MOGAS</th>
        <th>Source / modele</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      @foreach($airports as $airport)
        <tr>
          <td>
            <a class="ax-code" href="{{ route('admin.airports.edit', [$airport->id]) }}">{{ $airport->icao }}</a>
            <span class="ax-sub">{{ $airport->iata ?: 'Sans IATA' }}</span>
          </td>
          <td>
            <strong>{{ $airport->name }}</strong>
            <span class="ax-sub">{{ $airport->airport_type ? str_replace('_', ' ', $airport->airport_type) : 'Type terrain non renseigne' }}</span>
            <span class="ax-sub">{{ $airport->timezone ?: 'Timezone non renseignee' }}</span>
          </td>
          <td>
            {{ $airport->location ?: 'Localisation non renseignee' }}
            <span class="ax-sub">{{ $airport->country ?: 'Pays non renseigne' }}</span>
          </td>
          <td>
            @if($airport->hub === true)
              <span class="ax-bool ax-bool--hub">Hub</span>
            @else
              <span class="ax-bool ax-bool--live">Reseau</span>
            @endif
            <span class="ax-sub">Finance: actif</span>
            <span class="ax-sub">Commerce: synchro auto carburant</span>
          </td>
          <td class="ax-price" style="text-align:center;">
            <a class="inline" href="#" data-pk="{{ $airport->id }}" data-name="ground_handling_cost">{{ number_format((float) $airport->ground_handling_cost, 2, '.', '') }}</a>
            <span class="ax-sub">USD escale</span>
          </td>
          <td class="ax-price" style="text-align:center;">
            <a class="inline" href="#" data-pk="{{ $airport->id }}" data-name="fuel_jeta_cost">{{ number_format((float) $airport->fuel_jeta_cost, 4, '.', '') }}</a>
            <span class="ax-sub">USD/L</span>
          </td>
          <td class="ax-price" style="text-align:center;">
            <a class="inline" href="#" data-pk="{{ $airport->id }}" data-name="fuel_100ll_cost">{{ number_format((float) $airport->fuel_100ll_cost, 4, '.', '') }}</a>
            <span class="ax-sub">USD/L</span>
          </td>
          <td class="ax-price" style="text-align:center;">
            <a class="inline" href="#" data-pk="{{ $airport->id }}" data-name="fuel_mogas_cost">{{ number_format((float) $airport->fuel_mogas_cost, 4, '.', '') }}</a>
            <span class="ax-sub">USD/L</span>
          </td>
          <td class="ax-source">
            @if(filled($airport->notes))
              <span class="ax-bool ax-bool--manual">Modele reseau</span>
              <span class="ax-sub">{{ \Illuminate\Support\Str::limit($airport->notes, 180) }}</span>
            @else
              <span class="ax-sub">Aucune note source</span>
            @endif
          </td>
          <td>
            <div class="ax-actions">
              {{ Form::open(['route' => ['admin.airports.destroy', $airport->id], 'method' => 'delete']) }}
                <a href="{{ route('admin.airports.edit', [$airport->id]) }}" class="btn btn-sm btn-success btn-icon">
                  <i class="fas fa-pencil-alt"></i>
                </a>
                {{ Form::button('<i class="fa fa-times"></i>', ['type' => 'submit', 'class' => 'btn btn-sm btn-danger btn-icon', 'onclick' => "return confirm('Are you sure?')"]) }}
              {{ Form::close() }}
            </div>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
