<div class="row">
  <div class="col-md-9">
    {{ Form::open(['route' => 'admin.airports.index', 'method' => 'GET', 'class' => 'ax-search']) }}
      <div class="form-group">
        {{ Form::label('search', 'Code / nom / ville') }}
        {{ Form::text('search', $filters['search'] ?? '', ['class' => 'form-control', 'placeholder' => 'Ex: LFPG, Bruxelles, JFK']) }}
      </div>

      <div class="form-group">
        {{ Form::label('country', 'Pays') }}
        <select name="country" class="form-control">
          <option value="">Tous</option>
          @foreach($countries as $country)
            <option value="{{ $country }}" {{ ($filters['country'] ?? '') === $country ? 'selected' : '' }}>{{ $country }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        {{ Form::label('hub', 'Hub') }}
        <select name="hub" class="form-control">
          <option value="">Tous</option>
          <option value="1" {{ (string) ($filters['hub'] ?? '') === '1' ? 'selected' : '' }}>Hub</option>
          <option value="0" {{ (string) ($filters['hub'] ?? '') === '0' ? 'selected' : '' }}>Hors hub</option>
        </select>
      </div>

      <div class="form-group">
        {{ Form::label('fuel', 'Carburant dispo') }}
        <select name="fuel" class="form-control">
          <option value="">Tous</option>
          <option value="jet_a1" {{ ($filters['fuel'] ?? '') === 'jet_a1' ? 'selected' : '' }}>Jet A1</option>
          <option value="avgas" {{ ($filters['fuel'] ?? '') === 'avgas' ? 'selected' : '' }}>100LL</option>
          <option value="mogas" {{ ($filters['fuel'] ?? '') === 'mogas' ? 'selected' : '' }}>MOGAS</option>
        </select>
      </div>

      <div class="form-group">
        {{ Form::label('airport_type', 'Type terrain') }}
        <select name="airport_type" class="form-control">
          <option value="">Tous</option>
          <option value="large_airport" {{ ($filters['airport_type'] ?? '') === 'large_airport' ? 'selected' : '' }}>Grand aeroport</option>
          <option value="medium_airport" {{ ($filters['airport_type'] ?? '') === 'medium_airport' ? 'selected' : '' }}>Aeroport moyen</option>
          <option value="small_airport" {{ ($filters['airport_type'] ?? '') === 'small_airport' ? 'selected' : '' }}>Aerodrome / small field</option>
        </select>
      </div>

      <div class="form-group">
        <button class="btn btn-info" type="submit">Rechercher</button>
      </div>

      <div class="form-group">
        <a class="btn btn-default" href="{{ route('admin.airports.index') }}">Reinitialiser</a>
      </div>
    {{ Form::close() }}
  </div>
  <div class="col-md-3">
    <div class="ax-search__help">
      Filtres admin par pays, hub, carburant disponible et type de terrain. L'edition inline sur le tableau modifie directement les prix a l'aeroport et resynchronise automatiquement les quotes carburant de `Commerce`.
    </div>
  </div>
</div>
