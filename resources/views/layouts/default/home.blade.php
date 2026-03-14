@extends('app')

@section('title', 'Flywing Airline')

@section('scripts_head')
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Sora:wght@300;400;500;600;700&display=swap" rel="stylesheet">
@endsection

@section('css')
  <style>
    :root {
      --fw-bg-0: #0d0f13;
      --fw-bg-1: #151920;
      --fw-bg-2: #1f252f;
      --fw-panel: rgba(20, 25, 33, 0.88);
      --fw-panel-soft: rgba(26, 33, 43, 0.78);
      --fw-line: rgba(255, 255, 255, 0.14);
      --fw-line-strong: rgba(255, 255, 255, 0.24);
      --fw-text: #edf2f8;
      --fw-muted: #b8c3d1;
      --fw-gold: #f1cf6e;
      --fw-gold-2: #e0bd5a;
      --fw-cyan: #6dd1f0;
      --fw-cyan-2: #42b8dc;
      --fw-shadow: 0 22px 46px rgba(0, 0, 0, 0.34);
    }

    body {
      background:
        radial-gradient(circle at 4% -2%, rgba(241, 207, 110, 0.2), transparent 35%),
        radial-gradient(circle at 95% 8%, rgba(109, 209, 240, 0.16), transparent 33%),
        linear-gradient(165deg, var(--fw-bg-0) 0%, var(--fw-bg-1) 46%, var(--fw-bg-2) 100%);
      color: var(--fw-text);
    }

    .wrapper,
    .container-fluid {
      background: transparent !important;
    }

    .navbar.navbar-expand-lg {
      background: rgba(9, 11, 15, 0.9) !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.18);
      backdrop-filter: blur(5px);
    }

    .navbar-brand img {
      width: 128px !important;
      filter: saturate(0.92) contrast(1.05);
    }

    .navbar .navbar-nav .nav-link,
    .navbar .navbar-nav .dropdown-toggle {
      color: #d8e0ea !important;
      transition: color 0.2s ease;
    }

    .navbar .navbar-nav .nav-link:hover,
    .navbar .navbar-nav .dropdown-toggle:hover {
      color: var(--fw-gold) !important;
    }

    .footer.footer-default {
      background: rgba(10, 12, 16, 0.85);
      border-top: 1px solid rgba(255, 255, 255, 0.16);
    }

    .footer .copyright {
      color: #c0cada;
    }

    .footer .copyright a {
      color: var(--fw-gold);
    }

    .va-home {
      position: relative;
      overflow: hidden;
      font-family: "Sora", sans-serif;
      padding: 0.7rem 0 2.2rem;
      isolation: isolate;
    }

    .va-home::before {
      content: "";
      position: absolute;
      inset: 0;
      background:
        repeating-linear-gradient(
          -14deg,
          rgba(255, 255, 255, 0.022) 0,
          rgba(255, 255, 255, 0.022) 1px,
          transparent 1px,
          transparent 22px
        );
      opacity: 0.34;
      pointer-events: none;
      z-index: 0;
    }

    .va-shell {
      position: relative;
      z-index: 1;
      max-width: 1280px;
      margin: 0 auto;
    }

    .va-hero {
      display: grid;
      grid-template-columns: minmax(0, 1.18fr) minmax(0, 0.82fr);
      gap: 1rem;
      border: 1px solid var(--fw-line);
      border-radius: 24px;
      background:
        linear-gradient(122deg, rgba(241, 207, 110, 0.08), transparent 30%, rgba(109, 209, 240, 0.07)),
        linear-gradient(180deg, var(--fw-panel), var(--fw-panel-soft));
      box-shadow: var(--fw-shadow);
      padding: clamp(1.2rem, 3vw, 2.4rem);
    }

    .va-hero-main {
      position: relative;
      padding-right: 0.4rem;
    }

    .va-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 34px;
      padding: 0.42rem 1.04rem;
      border-radius: 999px;
      font-family: "Space Grotesk", sans-serif;
      font-size: 0.74rem;
      font-weight: 700;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: #112a45;
      background: linear-gradient(90deg, var(--fw-cyan) 0%, var(--fw-gold) 100%);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.22);
    }

    .va-title {
      margin: 0.95rem 0 0.9rem;
      font-family: "Space Grotesk", sans-serif;
      font-size: clamp(2.05rem, 4.1vw, 3.55rem);
      line-height: 1.03;
      letter-spacing: -0.028em;
      max-width: 14ch;
      text-wrap: balance;
      color: var(--fw-text);
    }

    .va-lead {
      margin: 0 0 1.28rem;
      max-width: 60ch;
      color: var(--fw-muted);
      font-size: 1.02rem;
      line-height: 1.62;
    }

    .va-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 0.72rem;
      margin-bottom: 0.95rem;
    }

    .va-btn {
      position: relative;
      overflow: hidden;
      border-radius: 12px;
      border: 1px solid transparent;
      padding: 0.78rem 1.26rem;
      font-family: "Space Grotesk", sans-serif;
      font-size: 0.88rem;
      font-weight: 700;
      letter-spacing: 0.02em;
      text-decoration: none !important;
      transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease, color 0.25s ease;
    }

    .va-btn::after {
      content: "";
      position: absolute;
      inset: 0;
      transform: translateX(-120%);
      background: linear-gradient(110deg, transparent 25%, rgba(255, 255, 255, 0.26) 50%, transparent 75%);
      transition: transform 0.6s ease;
      pointer-events: none;
    }

    .va-btn:hover::after {
      transform: translateX(120%);
    }

    .va-btn-main {
      color: #10233c;
      background: linear-gradient(95deg, var(--fw-gold), #ffe396);
      box-shadow: 0 14px 28px rgba(241, 207, 110, 0.2);
    }

    .va-btn-main:hover {
      color: #10233c;
      transform: translateY(-2px);
      box-shadow: 0 18px 34px rgba(241, 207, 110, 0.26);
    }

    .va-btn-alt {
      color: #dce8f5;
      border-color: rgba(255, 255, 255, 0.24);
      background: rgba(255, 255, 255, 0.05);
    }

    .va-btn-alt:hover {
      color: #ffffff;
      border-color: var(--fw-cyan);
      transform: translateY(-2px);
    }

    .va-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 0.56rem;
    }

    .va-tags span {
      display: inline-flex;
      align-items: center;
      border-radius: 999px;
      border: 1px solid rgba(255, 255, 255, 0.2);
      background: rgba(255, 255, 255, 0.04);
      color: #d5dfec;
      padding: 0.35rem 0.75rem;
      font-size: 0.76rem;
      line-height: 1;
    }

    .va-panel {
      border-radius: 18px;
      border: 1px solid var(--fw-line);
      background: rgba(10, 13, 19, 0.48);
      padding: 1.08rem 1.1rem;
    }

    .va-panel h2 {
      margin: 0 0 0.8rem;
      font-family: "Space Grotesk", sans-serif;
      font-size: 1.02rem;
      color: #f0f5fb;
    }

    .va-panel ul {
      margin: 0;
      padding: 0;
      list-style: none;
      display: grid;
      gap: 0.58rem;
    }

    .va-panel li {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.85rem;
      padding-bottom: 0.45rem;
      border-bottom: 1px dashed rgba(255, 255, 255, 0.2);
      color: #d6e0ec;
      font-size: 0.95rem;
    }

    .va-panel li:last-child {
      border-bottom: 0;
      padding-bottom: 0;
    }

    .va-pill {
      border-radius: 999px;
      padding: 0.26rem 0.64rem;
      font-size: 0.66rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: #112a45;
      background: linear-gradient(90deg, var(--fw-cyan), #a4e8fa);
      white-space: nowrap;
    }

    .va-section {
      margin-top: 1.02rem;
    }

    .va-section-title {
      margin: 0 0 0.68rem;
      font-family: "Space Grotesk", sans-serif;
      font-size: clamp(1.32rem, 2vw, 1.72rem);
      color: #f1f6fd;
      letter-spacing: -0.02em;
    }

    .va-grid {
      display: grid;
      gap: 0.8rem;
    }

    .va-grid.three {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .va-card {
      border-radius: 15px;
      border: 1px solid var(--fw-line);
      background: rgba(19, 24, 31, 0.84);
      padding: 0.95rem 0.95rem 0.9rem;
      transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .va-card:hover {
      transform: translateY(-3px);
      border-color: rgba(241, 207, 110, 0.44);
      box-shadow: 0 14px 28px rgba(0, 0, 0, 0.24);
    }

    .va-card h3 {
      margin: 0 0 0.35rem;
      font-family: "Space Grotesk", sans-serif;
      font-size: 1rem;
      color: #edf4fb;
    }

    .va-card p {
      margin: 0;
      color: var(--fw-muted);
      line-height: 1.56;
      font-size: 0.95rem;
    }

    .va-step {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 1.64rem;
      height: 1.64rem;
      border-radius: 50%;
      margin-bottom: 0.6rem;
      border: 1px solid rgba(241, 207, 110, 0.45);
      background: rgba(241, 207, 110, 0.14);
      color: #ffeab4;
      font-family: "Space Grotesk", sans-serif;
      font-size: 0.82rem;
      font-weight: 700;
    }

    .va-final {
      margin-top: 1.1rem;
      border-radius: 18px;
      border: 1px solid rgba(241, 207, 110, 0.42);
      background:
        linear-gradient(105deg, rgba(241, 207, 110, 0.13), rgba(109, 209, 240, 0.1)),
        rgba(16, 21, 28, 0.9);
      padding: 1.08rem 1.15rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      box-shadow: var(--fw-shadow);
    }

    .va-final h2 {
      margin: 0 0 0.34rem;
      font-family: "Space Grotesk", sans-serif;
      font-size: clamp(1.16rem, 2.5vw, 1.62rem);
      color: #fff1c4;
    }

    .va-final p {
      margin: 0;
      color: #d8e2ef;
    }

    .va-reveal {
      opacity: 0;
      transform: translateY(24px);
      transition: opacity 0.6s cubic-bezier(.2, .6, .2, 1), transform 0.6s cubic-bezier(.2, .6, .2, 1);
    }

    .va-reveal.is-visible {
      opacity: 1;
      transform: translateY(0);
    }

    .va-delay-1 { transition-delay: 0.08s; }
    .va-delay-2 { transition-delay: 0.16s; }
    .va-delay-3 { transition-delay: 0.24s; }

    @media (max-width: 1200px) {
      .va-grid.three {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 980px) {
      .va-hero {
        grid-template-columns: 1fr;
      }

      .va-final {
        flex-direction: column;
        align-items: flex-start;
      }
    }

    @media (max-width: 720px) {
      .container-fluid {
        width: calc(100% - 22px) !important;
      }

      .va-grid.three {
        grid-template-columns: 1fr;
      }

      .va-title {
        max-width: none;
      }

      .va-final .va-actions {
        width: 100%;
      }

      .va-final .va-btn {
        flex: 1 1 auto;
        text-align: center;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      .va-reveal {
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
      }
    }
  </style>
@endsection

@section('content')
  <section class="va-home">
    <div class="va-shell">
      <header class="va-hero va-reveal">
        <div class="va-hero-main">
          <span class="va-badge">Flywing Airline</span>
          <h1 class="va-title">Une VA serieuse pour voler en reseau, proprement</h1>
          <p class="va-lead">
            Flywing Airline est orientee operation reelle IVAO/VATSIM: briefing, suivi ACARS, depot PIREP et progression pilote.
            Le but est simple: du vol propre, une base claire et une equipe active.
          </p>

          <div class="va-actions">
            <a href="{{ url('/register') }}" class="va-btn va-btn-main">Rejoindre la VA</a>
            <a href="{{ route('frontend.livemap.index') }}" class="va-btn va-btn-alt">Voir la carte des vols</a>
          </div>

          <div class="va-tags">
            <span>IVAO</span>
            <span>VATSIM</span>
            <span>MSFS / X-Plane / P3D</span>
            <span>IFR & VFR</span>
          </div>
        </div>

        <aside class="va-panel va-reveal va-delay-1">
          <h2>Ce que tu as chez Flywing Airline</h2>
          <ul>
            <li><span>Preparation vol et briefing operationnel</span><span class="va-pill">Dispatch</span></li>
            <li><span>Suivi live des vols via ACARS</span><span class="va-pill">Tracking</span></li>
            <li><span>Depot et validation des PIREP</span><span class="va-pill">PIREP</span></li>
            <li><span>Progression pilote sur la duree</span><span class="va-pill">Training</span></li>
          </ul>
        </aside>
      </header>

      <section class="va-section va-reveal va-delay-1">
        <h2 class="va-section-title">Pourquoi voler avec nous</h2>
        <div class="va-grid three">
          <article class="va-card">
            <h3>Operations claires</h3>
            <p>Procedure simple, outils lisibles, et un cadre stable pour voler regulierement sans confusion.</p>
          </article>
          <article class="va-card">
            <h3>Niveau simulation</h3>
            <p>Focus sur le realisme utile: preparation serieuse, execution propre, debrief concret.</p>
          </article>
          <article class="va-card">
            <h3>Esprit equipage</h3>
            <p>La VA avance en equipe: entraide, disponibilite et progression collective des pilotes.</p>
          </article>
        </div>
      </section>

      <section class="va-section va-reveal va-delay-2">
        <h2 class="va-section-title">Comment demarrer</h2>
        <div class="va-grid three">
          <article class="va-card">
            <span class="va-step">1</span>
            <h3>Inscription</h3>
            <p>Creation du compte pilote puis acces direct a la plateforme Flywing Airline.</p>
          </article>
          <article class="va-card">
            <span class="va-step">2</span>
            <h3>Preparation</h3>
            <p>Choix du vol, briefing, setup simulateur et verification des outils avant depart.</p>
          </article>
          <article class="va-card">
            <span class="va-step">3</span>
            <h3>Vol + rapport</h3>
            <p>Vol reseau, depot PIREP, puis suivi de ta progression dans ton espace pilote.</p>
          </article>
        </div>
      </section>

      <section class="va-final va-reveal va-delay-3">
        <div>
          <h2>Pret pour ton premier vol Flywing Airline ?</h2>
          <p>Inscris-toi et commence tes operations directement depuis ton espace pilote.</p>
        </div>
        <div class="va-actions" style="margin: 0;">
          <a href="{{ url('/register') }}" class="va-btn va-btn-main">S'inscrire</a>
          <a href="{{ url('/login') }}" class="va-btn va-btn-alt">Se connecter</a>
        </div>
      </section>
    </div>
  </section>
@endsection

@section('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const revealItems = document.querySelectorAll('.va-reveal');
      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) {
            return;
          }
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        });
      }, { threshold: 0.14 });

      revealItems.forEach((item) => observer.observe(item));
    });
  </script>
@endsection
