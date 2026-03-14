@extends('admin.app')
@section('title', 'Airports')

@section('actions')
  <li>
    <a href="{{ route('admin.airports.recalculate_economics') }}" onclick="event.preventDefault(); document.getElementById('airports-recalculate-form').submit();">
      <i class="ti-reload"></i>Recalculer les couts
    </a>
  </li>
  <li><a href="{{ route('admin.airports.export') }}"><i class="ti-download"></i>Export CSV</a></li>
  <li><a href="{{ route('admin.airports.import') }}"><i class="ti-upload"></i>Import CSV</a></li>
  <li><a href="{{ route('admin.airports.create') }}"><i class="ti-plus"></i>Ajouter un aeroport</a></li>
@endsection

@section('css')
  .ax-hero{overflow:hidden;border:1px solid rgba(109,209,240,.26);background:radial-gradient(500px 220px at -5% 0,rgba(109,209,240,.22),transparent 68%),radial-gradient(420px 220px at 105% 0,rgba(241,207,110,.16),transparent 72%),linear-gradient(135deg,#122443 0%,#1a3057 100%);color:#eef5fd}
  .ax-hero .content{padding:22px}
  .ax-badge{display:inline-flex;align-items:center;min-height:28px;padding:4px 12px;border-radius:999px;background:linear-gradient(90deg,#6dd1f0,#f1cf6e);color:#0f2c4a;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
  .ax-hero h2{margin:14px 0 8px;color:#fff;font-size:34px;line-height:1.08}
  .ax-hero p{margin:0;color:rgba(238,245,253,.82);line-height:1.65;font-size:15px}
  .ax-hero__actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:16px}
  .ax-hero__side{padding:16px;border-radius:14px;border:1px solid rgba(255,255,255,.12);background:rgba(9,20,39,.28)}
  .ax-hero__side span{display:block;color:rgba(238,245,253,.68);font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
  .ax-hero__side strong{display:block;margin-top:6px;color:#fff;font-size:30px;line-height:1}
  .ax-kpi{padding:16px;border:1px solid var(--fw-border);border-radius:14px;background:linear-gradient(180deg,#fff 0%,#f8fbff 100%);box-shadow:var(--fw-shadow-soft);height:100%}
  .ax-kpi span{display:block;color:#647893;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
  .ax-kpi strong{display:block;margin-top:8px;color:#172844;font-size:28px;line-height:1}
  .ax-kpi small{display:block;margin-top:8px;color:#7b8ea7;line-height:1.55}
  .ax-note{padding:16px 18px;border:1px solid #d8e4f1;border-radius:14px;background:linear-gradient(180deg,#fff 0%,#f8fbff 100%);color:#60748e;line-height:1.65}
  .ax-note strong{color:#172844}
  .ax-toolbar{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px}
  .ax-toolbar__meta{display:flex;flex-wrap:wrap;gap:8px}
  .ax-pill{display:inline-flex;align-items:center;min-height:28px;padding:4px 12px;border-radius:999px;background:#edf6ff;color:#2e6989;font-size:12px;font-weight:700}
  .ax-card{border:1px solid var(--fw-border);border-radius:18px;background:linear-gradient(180deg,#fff 0%,#fbfdff 100%);box-shadow:var(--fw-shadow-soft)}
  .ax-card .content{padding:20px}
  .ax-search{display:flex;flex-wrap:wrap;align-items:end;gap:12px}
  .ax-search .form-group{margin:0}
  .ax-search label{display:block;margin-bottom:6px;color:#617691;font-size:12px;font-weight:800;letter-spacing:.06em;text-transform:uppercase}
  .ax-search__help{color:#7b8ea7;font-size:13px;line-height:1.6}
  #airports-table{margin-bottom:0}
  #airports-table th{font-size:12px;letter-spacing:.04em;text-transform:uppercase;color:#68809d}
  #airports-table td{font-size:14px;vertical-align:middle}
  .ax-code{display:block;font-weight:800;color:#172844}
  .ax-sub{display:block;margin-top:4px;color:#7c8fa7;font-size:12px;line-height:1.5}
  .ax-bool{display:inline-flex;align-items:center;min-height:24px;padding:3px 10px;border-radius:999px;font-size:11px;font-weight:800;letter-spacing:.04em;text-transform:uppercase}
  .ax-bool--hub{background:#ddf5e8;color:#176c48}
  .ax-bool--live{background:#edf6ff;color:#276784}
  .ax-bool--manual{background:#fff0cd;color:#a06309}
  .ax-price a.inline{font-weight:800}
  .ax-price .ax-sub{margin-top:2px}
  .ax-source{max-width:320px}
  .ax-actions{display:flex;flex-wrap:wrap;justify-content:flex-end;gap:6px}
@endsection

@section('content')
  <form id="airports-recalculate-form" method="post" action="{{ route('admin.airports.recalculate_economics') }}" style="display:none;">
    @csrf
  </form>

  <div class="card ax-hero">
    <div class="content">
      <div class="row">
        <div class="col-md-8">
          <span class="ax-badge">Flywing Airline</span>
          <h2>Base aeroport et couts operations</h2>
          <p>Cette page tient la reference aeroport de la compagnie. Les valeurs <strong>GH Cost</strong> et <strong>fuel</strong> servent a la finance phpVMS, alimentent les quotes carburant de <strong>Commerce</strong> et donnent le contexte logistique pour les modules operations.</p>
          <div class="ax-hero__actions">
            <a class="btn btn-warning" href="{{ route('admin.airports.recalculate_economics') }}" onclick="event.preventDefault(); document.getElementById('airports-recalculate-form').submit();">Reimporter et recalculer</a>
            <a class="btn btn-default" href="{{ route('admin.airports.export') }}">Exporter la table</a>
            <a class="btn btn-info" href="{{ route('admin.airports.create') }}">Ajouter un aeroport manuel</a>
          </div>
        </div>
        <div class="col-md-4">
          <div class="row">
            <div class="col-sm-4 col-md-12">
              <div class="ax-hero__side">
                <span>Aeroports en base</span>
                <strong>{{ number_format($summary['total']) }}</strong>
              </div>
            </div>
            <div class="col-sm-4 col-md-12" style="margin-top:10px;">
              <div class="ax-hero__side">
                <span>Quotes Commerce actives</span>
                <strong>{{ number_format($summary['commerce_quotes_active']) }}</strong>
              </div>
            </div>
            <div class="col-sm-4 col-md-12" style="margin-top:10px;">
              <div class="ax-hero__side">
                <span>Hubs declares</span>
                <strong>{{ number_format($summary['hubs']) }}</strong>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row" style="margin-top:14px;">
    <div class="col-md-3">
      <div class="ax-kpi">
        <span>Jet A1 disponible</span>
        <strong>{{ number_format($summary['with_jeta']) }}</strong>
        <small>Moyenne reseau: {{ number_format((float) $summary['avg_jeta'], 4, '.', ' ') }} USD/L</small>
      </div>
    </div>
    <div class="col-md-3">
      <div class="ax-kpi">
        <span>100LL disponible</span>
        <strong>{{ number_format($summary['with_avgas']) }}</strong>
        <small>Modele aviation generale sur terrains compatibles.</small>
      </div>
    </div>
    <div class="col-md-3">
      <div class="ax-kpi">
        <span>MOGAS disponible</span>
        <strong>{{ number_format($summary['with_mogas']) }}</strong>
        <small>Reserve aux plateformes GA plausibles.</small>
      </div>
    </div>
    <div class="col-md-3">
      <div class="ax-kpi">
        <span>GH Cost moyen</span>
        <strong>{{ number_format((float) $summary['avg_ground_handling'], 2, '.', ' ') }}</strong>
        <small>Base reseau en USD par escale.</small>
      </div>
    </div>
  </div>

  <div class="ax-note" style="margin-top:14px;">
    <strong>Lecture metier :</strong> `GH Cost` couvre la manutention aeroportuaire de base, `JetA`, `100LL` et `MOGAS` sont les prix unitaires aeroport. Quand tu modifies un carburant ici, la quote correspondante de <strong>FlywingCommerce</strong> est resynchronisee automatiquement. La finance phpVMS lit deja ces champs directement au traitement des PIREP.
  </div>

  <div class="card ax-card" style="margin-top:14px;">
    <div class="content">
      @include('admin.airports.search')
    </div>
  </div>

  <div class="card ax-card border-blue-bottom" style="margin-top:14px;">
    <div class="content">
      <div class="ax-toolbar">
        <div>
          <h3 style="margin:0;color:#16253a;">Table aeroport</h3>
          <p style="margin:6px 0 0;color:#657a94;line-height:1.6;">Edition rapide des couts operations, lecture immediate du hub, du carburant disponible et de la source de calcul.</p>
        </div>
        <div class="ax-toolbar__meta">
          @if($summary['lowest_jeta'])
            <span class="ax-pill">JetA mini: {{ $summary['lowest_jeta']->icao }} {{ number_format((float) $summary['lowest_jeta']->fuel_jeta_cost, 4) }}</span>
          @endif
          @if($summary['highest_jeta'])
            <span class="ax-pill">JetA max: {{ $summary['highest_jeta']->icao }} {{ number_format((float) $summary['highest_jeta']->fuel_jeta_cost, 4) }}</span>
          @endif
          <span class="ax-pill">Quotes Commerce: {{ number_format($summary['commerce_quotes_total']) }}</span>
        </div>
      </div>

      @include('admin.airports.table')
    </div>
  </div>

  <div class="row" style="margin-top:14px;">
    <div class="col-12 text-center">
      {{ $airports->links('admin.pagination.default') }}
    </div>
  </div>
@endsection

@include('admin.airports.script')
