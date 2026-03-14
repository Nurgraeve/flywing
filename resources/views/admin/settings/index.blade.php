@extends('admin.app')

@section('title', 'Settings')

@section('css')
  .st-shell { display: grid; gap: 16px; }
  .st-hero {
    overflow: hidden;
    border: 1px solid rgba(109, 209, 240, 0.28);
    background:
      radial-gradient(520px 220px at -5% 0, rgba(109, 209, 240, 0.18), transparent 68%),
      radial-gradient(460px 220px at 105% 0, rgba(241, 207, 110, 0.16), transparent 70%),
      linear-gradient(135deg, #122443 0%, #183053 100%);
    color: #eef5fd;
  }
  .st-hero .content { padding: 22px 24px; }
  .st-badge {
    display: inline-flex;
    align-items: center;
    min-height: 30px;
    padding: 4px 12px;
    border-radius: 999px;
    background: linear-gradient(90deg, #6dd1f0, #f1cf6e);
    color: #0f2c4a;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.1em;
    text-transform: uppercase;
  }
  .st-hero h2 { margin: 14px 0 8px; color: #ffffff; font-size: 34px; line-height: 1.05; }
  .st-hero p { margin: 0; color: rgba(238, 245, 253, 0.82); line-height: 1.7; }
  .st-hero-meta {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
    margin-top: 16px;
  }
  .st-hero-meta__item {
    padding: 14px 16px;
    border-radius: 14px;
    border: 1px solid rgba(255, 255, 255, 0.12);
    background: rgba(7, 17, 34, 0.26);
  }
  .st-hero-meta__item span {
    display: block;
    color: rgba(238, 245, 253, 0.7);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
  }
  .st-hero-meta__item strong {
    display: block;
    margin-top: 6px;
    color: #ffffff;
    font-size: 28px;
    line-height: 1;
  }

  .st-toolbar {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    gap: 14px;
    align-items: center;
    padding: 16px;
    border: 1px solid var(--fw-border);
    border-radius: 14px;
    background: linear-gradient(180deg, #ffffff 0%, #f9fbfe 100%);
  }
  .st-search-wrap {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    gap: 10px;
    align-items: center;
  }
  .st-search-note {
    color: #6a7f98;
    font-size: 12px;
    line-height: 1.55;
  }
  .st-jump {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    justify-content: flex-end;
  }
  .st-jump a {
    display: inline-flex;
    align-items: center;
    min-height: 32px;
    padding: 6px 12px;
    border-radius: 999px;
    border: 1px solid var(--fw-border);
    background: #ffffff;
    color: #355674;
    font-size: 12px;
    font-weight: 700;
  }
  .st-jump a:hover,
  .st-jump a:focus {
    color: #102e4d;
    background: linear-gradient(90deg, rgba(109, 209, 240, 0.18), rgba(241, 207, 110, 0.18));
  }

  .st-group-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
  }
  .st-group-card {
    padding: 16px;
    border-radius: 14px;
    border: 1px solid var(--fw-border);
    background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    box-shadow: var(--fw-shadow-soft);
  }
  .st-group-card__name {
    display: block;
    margin-bottom: 8px;
    color: #16253a;
    font-size: 18px;
    font-weight: 800;
  }
  .st-group-card__count {
    display: inline-flex;
    align-items: center;
    min-height: 24px;
    padding: 2px 10px;
    border-radius: 999px;
    background: #edf6ff;
    color: #2e6888;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.04em;
    text-transform: uppercase;
  }
  .st-group-card__desc {
    margin-top: 10px;
    color: #6d8098;
    line-height: 1.6;
    min-height: 70px;
  }
  .st-group-card__link {
    margin-top: 12px;
    display: inline-flex;
    color: #1f6383;
    font-weight: 700;
  }

  .st-section {
    scroll-margin-top: 90px;
  }
  .st-section .content { padding: 18px 18px 20px; }
  .st-section-head {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 14px;
  }
  .st-section-head h3 { margin: 0; color: #16253a; font-size: 24px; }
  .st-section-head p { margin: 5px 0 0; color: #667b95; max-width: 760px; line-height: 1.6; }
  .st-section-meta {
    display: inline-flex;
    align-items: center;
    min-height: 30px;
    padding: 4px 12px;
    border-radius: 999px;
    background: #edf6ff;
    color: #2e6888;
    font-size: 12px;
    font-weight: 700;
  }

  .st-settings-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
  }
  .st-setting {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(220px, 320px);
    gap: 16px;
    align-items: start;
    padding: 16px;
    border-radius: 14px;
    border: 1px solid var(--fw-border);
    background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
  }
  .st-setting__name {
    display: block;
    color: #16253a;
    font-size: 16px;
    font-weight: 800;
    line-height: 1.3;
  }
  .st-setting__key {
    display: inline-flex;
    align-items: center;
    min-height: 22px;
    margin-top: 8px;
    padding: 2px 8px;
    border-radius: 999px;
    background: #edf2f8;
    color: #5a7087;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.03em;
  }
  .st-setting__desc {
    margin-top: 10px;
    color: #6d8099;
    line-height: 1.65;
  }
  .st-setting__control {
    display: grid;
    gap: 8px;
    justify-items: stretch;
  }
  .st-setting__type {
    color: #7b8ea6;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
  }
  .st-switch {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    min-height: 40px;
    padding: 8px 12px;
    border-radius: 12px;
    border: 1px solid var(--fw-border);
    background: #f8fbff;
    color: #35516d;
    font-weight: 700;
  }
  .st-switch input[type="checkbox"] { transform: scale(1.1); }

  .st-empty {
    padding: 18px;
    border: 1px dashed #c6d9eb;
    border-radius: 14px;
    background: #f8fbff;
    color: #6c819a;
    text-align: center;
  }

  .st-savebar {
    position: sticky;
    bottom: 10px;
    z-index: 15;
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    gap: 14px;
    align-items: center;
    padding: 14px 16px;
    border: 1px solid var(--fw-border);
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.94);
    box-shadow: 0 18px 40px rgba(16, 24, 40, 0.12);
    backdrop-filter: blur(12px);
  }
  .st-savebar__title {
    display: block;
    color: #16253a;
    font-weight: 800;
  }
  .st-savebar__note {
    display: block;
    margin-top: 4px;
    color: #6e829b;
    line-height: 1.55;
  }
  .st-savebar__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
  }

  @media (max-width: 1400px) {
    .st-group-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
  }
  @media (max-width: 1200px) {
    .st-group-grid,
    .st-settings-grid { grid-template-columns: 1fr; }
    .st-setting { grid-template-columns: 1fr; }
    .st-toolbar { grid-template-columns: 1fr; }
    .st-jump { justify-content: flex-start; }
    .st-hero-meta { grid-template-columns: 1fr; }
  }
  @media (max-width: 900px) {
    .st-section-head,
    .st-savebar {
      grid-template-columns: 1fr;
      align-items: start;
    }
    .st-section-head {
      display: flex;
      flex-direction: column;
      align-items: start;
    }
    .st-search-wrap { grid-template-columns: 1fr; }
  }
@endsection

@section('content')
  @php
    $groupMeta = [
      'general' => ['label' => 'General', 'desc' => 'Identite du site, theme actif, date de depart, email admin et options de base de la plateforme.'],
      'units' => ['label' => 'Units', 'desc' => 'Toutes les unites d affichage: devise, distance, poids, vitesse, altitude, carburant et temperature.'],
      'pilots' => ['label' => 'Pilots', 'desc' => 'Regles d inscription et de progression pilote: validation auto, hubs, heures transferees et restrictions compagnie.'],
      'flights' => ['label' => 'Flights', 'desc' => 'Reglages de remplissage et de variation commerciale utilises sur les vols.'],
      'bids' => ['label' => 'Bids', 'desc' => 'Comportement des reservations de vol: multi-bids, expiration et verrouillage de vol.'],
      'pireps' => ['label' => 'PIREPs', 'desc' => 'Validation des rapports de vol, restrictions avion/rang et comportement carburant.'],
      'acars' => ['label' => 'ACARS', 'desc' => 'Carte live, centre de carte, zoom et frequence de rafraichissement ACARS.'],
      'simbrief' => ['label' => 'SimBrief', 'desc' => 'Connexion SimBrief, restrictions OFP, poids passagers/bagages et comportement callsign.'],
      'airports' => ['label' => 'Airports', 'desc' => 'Valeurs par defaut de handling et couts carburant pour les aeroports.'],
      'notifications' => ['label' => 'Notifications', 'desc' => 'Emails systeme et webhooks Discord publics/prives pour PIREPs, awards et news.'],
      'captcha' => ['label' => 'Captcha', 'desc' => 'Activation et cles hCaptcha pour proteger inscription et formulaires publics.'],
    ];

    $groupOrder = ['general', 'units', 'pilots', 'flights', 'bids', 'pireps', 'acars', 'simbrief', 'airports', 'notifications', 'captcha'];

    $orderedKeys = collect($groupOrder)
      ->filter(fn ($key) => $grouped_settings->has($key))
      ->merge($grouped_settings->keys()->filter(fn ($key) => !in_array($key, $groupOrder, true)));

    $orderedGroups = $orderedKeys->mapWithKeys(fn ($key) => [$key => $grouped_settings->get($key)]);
    $totalSettings = $orderedGroups->flatten(1)->count();
  @endphp

  <div class="st-shell">
    <div class="card st-hero">
      <div class="content">
        <span class="st-badge">Operations Console</span>
        <h2>Reglages plateforme</h2>
        <p>
          Cette page centralise les reglages phpVMS qui impactent la VA. Le but ici est simple :
          trouver rapidement le bon groupe, comprendre ce que change chaque option, puis sauvegarder sans se perdre dans une table brute.
        </p>

        <div class="st-hero-meta">
          <div class="st-hero-meta__item">
            <span>Groupes</span>
            <strong>{{ $orderedGroups->count() }}</strong>
          </div>
          <div class="st-hero-meta__item">
            <span>Reglages visibles</span>
            <strong>{{ $totalSettings }}</strong>
          </div>
          <div class="st-hero-meta__item">
            <span>Sauvegarde</span>
            <strong>Manuelle</strong>
          </div>
        </div>
      </div>
    </div>

    <div class="st-toolbar">
      <div class="st-search-wrap">
        <input id="js-settings-search" type="text" class="form-control" placeholder="Rechercher un reglage, un groupe ou un mot cle">
        <button id="js-settings-clear" type="button" class="btn btn-default">Vider</button>
      </div>
      <div class="st-search-note">
        Utilise la recherche pour filtrer par nom, description, groupe ou cle technique.
      </div>
    </div>

    <div class="st-group-grid">
      @foreach($orderedGroups as $group => $settings)
        @php
          $meta = $groupMeta[$group] ?? ['label' => ucfirst($group), 'desc' => 'Groupe de reglages phpVMS.'];
        @endphp
        <div class="st-group-card">
          <span class="st-group-card__name">{{ $meta['label'] }}</span>
          <span class="st-group-card__count">{{ $settings->count() }} reglage(s)</span>
          <div class="st-group-card__desc">{{ $meta['desc'] }}</div>
          <a class="st-group-card__link" href="#group-{{ $group }}">Ouvrir le groupe</a>
        </div>
      @endforeach
    </div>

    <form method="post" action="{{ route('admin.settings.update') }}">
      @csrf

      <div class="st-jump">
        @foreach($orderedGroups as $group => $settings)
          @php
            $meta = $groupMeta[$group] ?? ['label' => ucfirst($group)];
          @endphp
          <a href="#group-{{ $group }}">{{ $meta['label'] }}</a>
        @endforeach
      </div>

      @foreach($orderedGroups as $group => $settings)
        @php
          $meta = $groupMeta[$group] ?? ['label' => ucfirst($group), 'desc' => 'Groupe de reglages phpVMS.'];
        @endphp
        <div id="group-{{ $group }}" class="card st-section border-blue-bottom js-setting-group" data-group-name="{{ strtolower($meta['label'].' '.$group) }}">
          <div class="content">
            <div class="st-section-head">
              <div>
                <h3>{{ $meta['label'] }}</h3>
                <p>{{ $meta['desc'] }}</p>
              </div>
              <span class="st-section-meta">{{ $settings->count() }} reglage(s)</span>
            </div>

            <div class="st-settings-grid">
              @foreach($settings as $setting)
                @php
                  $type = strtolower((string) $setting->type);
                  $boolValue = in_array(strtolower((string) $setting->value), ['1', 'true', 'yes', 'on'], true);
                  $searchBlob = strtolower($meta['label'].' '.$group.' '.$setting->name.' '.$setting->description.' '.$setting->id.' '.$setting->key);
                @endphp

                <div class="st-setting js-setting-item" data-search="{{ $searchBlob }}">
                  <div>
                    <span class="st-setting__name">{{ $setting->name }}</span>
                    <span class="st-setting__key">{{ $setting->id }}</span>
                    <div class="st-setting__desc">
                      {{ $setting->description ?: 'Aucune description fournie pour ce reglage.' }}
                    </div>
                  </div>

                  <div class="st-setting__control">
                    <span class="st-setting__type">{{ $type ?: 'text' }}</span>

                    @if($type === 'date')
                      <input type="text" name="{{ $setting->id }}" value="{{ $setting->value }}" class="form-control js-setting-date">
                    @elseif($type === 'boolean' || $type === 'bool')
                      <label class="st-switch">
                        <input type="hidden" name="{{ $setting->id }}" value="0">
                        <input type="checkbox" name="{{ $setting->id }}" value="1" {{ $boolValue ? 'checked' : '' }}>
                        <span>{{ $boolValue ? 'Active' : 'Inactif' }}</span>
                      </label>
                    @elseif($type === 'int')
                      <input type="number" name="{{ $setting->id }}" value="{{ $setting->value }}" class="form-control">
                    @elseif($type === 'number')
                      <input type="number" name="{{ $setting->id }}" value="{{ $setting->value }}" class="form-control" step="0.01">
                    @elseif($type === 'select')
                      @if($setting->id === 'general_theme')
                        {{ Form::select($setting->id, list_to_assoc($themes), $setting->value, ['class' => 'select2', 'style' => 'width:100%;']) }}
                      @elseif($setting->id === 'units_currency')
                        {{ Form::select($setting->id, $currencies, $setting->value, ['class' => 'select2', 'style' => 'width:100%;']) }}
                      @else
                        {{ Form::select($setting->id, list_to_assoc(explode(',', $setting->options)), $setting->value, ['class' => 'select2', 'style' => 'width:100%;']) }}
                      @endif
                    @else
                      <input type="text" name="{{ $setting->id }}" value="{{ $setting->value }}" class="form-control">
                    @endif
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      @endforeach

      <div class="st-savebar">
        <div>
          <span class="st-savebar__title">Sauvegarde des reglages</span>
          <span class="st-savebar__note">Les modifications ne sont prises en compte qu apres validation du formulaire. Sauvegarde une fois tes changements termines.</span>
        </div>
        <div class="st-savebar__actions">
          <a href="{{ url('/admin/dashboard') }}" class="btn btn-default">Retour admin</a>
          <button type="submit" class="btn btn-success">Enregistrer les reglages</button>
        </div>
      </div>
    </form>
  </div>
@endsection

@section('scripts')
  <script>
    $(document).ready(function () {
      $('.js-setting-date').datetimepicker({
        format: 'YYYY-MM-DD'
      });

      $(document).on('change', '.st-switch input[type="checkbox"]', function () {
        const label = $(this).closest('.st-switch').find('span');
        label.text($(this).is(':checked') ? 'Active' : 'Inactif');
      });

      const filterSettings = () => {
        const query = ($('#js-settings-search').val() || '').toLowerCase().trim();

        $('.js-setting-group').each(function () {
          const $group = $(this);
          let visibleCount = 0;

          $group.find('.js-setting-item').each(function () {
            const $item = $(this);
            const haystack = $item.data('search');
            const match = query === '' || haystack.indexOf(query) !== -1;
            $item.toggle(match);
            if (match) {
              visibleCount++;
            }
          });

          $group.toggle(visibleCount > 0 || query === '');
        });
      };

      $('#js-settings-search').on('input', filterSettings);

      $('#js-settings-clear').on('click', function () {
        $('#js-settings-search').val('');
        filterSettings();
      });
    });
  </script>
@endsection
