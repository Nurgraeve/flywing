<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8"/>
  <link rel="apple-touch-icon" sizes="76x76" href="{{ public_asset('/assets/frontend/img/apple-icon.png') }}">
  <link rel="icon" type="image/png" href="{{ public_asset('/assets/frontend/img/favicon.png') }}">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"/>
  <title>@yield('title') - {{ config('app.name') }}</title>
  <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no'
        name='viewport'/>
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet"/>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css"/>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Sora:wght@500;600;700&display=swap" rel="stylesheet">
  <link href="{{ public_asset('/assets/frontend/css/bootstrap.min.css') }}" rel="stylesheet"/>
  <link href="{{ public_mix('/assets/frontend/css/now-ui-kit.css') }}" rel="stylesheet"/>
  <link href="{{ public_asset('/assets/frontend/css/styles.css') }}" rel="stylesheet"/>
  <style>
    body.login-page {
      background:
        radial-gradient(700px 280px at -10% -5%, rgba(109, 209, 240, 0.22), transparent 62%),
        radial-gradient(780px 280px at 110% -10%, rgba(241, 207, 110, 0.18), transparent 62%),
        linear-gradient(145deg, #071228 0%, #0f254b 48%, #163462 100%);
      font-family: "Manrope", "Sora", "Montserrat", sans-serif;
      color: #e3edf9;
    }

    .page-header {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 24px 0;
    }

    .card.card-login.card-plain {
      background: rgba(6, 15, 34, 0.72);
      border: 1px solid rgba(109, 209, 240, 0.32);
      border-radius: 16px;
      box-shadow: 0 24px 56px rgba(2, 8, 22, 0.52);
      padding: 10px 8px 12px;
    }

    .card.card-login .header .logo-container img {
      border-radius: 12px;
      border: 1px solid rgba(109, 209, 240, 0.28);
      background: rgba(255, 255, 255, 0.95) !important;
    }

    .card.card-login .input-group.input-lg .form-control {
      background: rgba(246, 250, 255, 0.96);
      border: 1px solid #b3cce4;
      color: #152843;
      font-weight: 600;
    }

    .card.card-login .input-group-text {
      background: rgba(6, 15, 34, 0.88);
      border-color: rgba(140, 168, 200, 0.52);
      color: #87d4ef;
    }

    .card.card-login .btn.btn-primary {
      border: none;
      background: linear-gradient(92deg, #6dd1f0 0%, #f1cf6e 100%);
      color: #0f2946;
      font-weight: 800;
      letter-spacing: 0.01em;
    }

    .card.card-login .btn.btn-primary:hover,
    .card.card-login .btn.btn-primary:focus {
      filter: brightness(1.04);
      transform: translateY(-1px);
    }

    .card.card-login .link {
      color: #9fe1f8;
      font-weight: 600;
    }

    .card.card-login .link:hover,
    .card.card-login .link:focus {
      color: #f7d97f;
      text-decoration: none;
    }

    .copyright,
    .copyright a {
      color: rgba(227, 237, 249, 0.88);
    }
  </style>
  @yield('css')
</head>

<body class="login-page">
<!-- Navbar -->

<!-- End Navbar -->
<div class="page-header">

  <div class="container">
    @yield('content')
  </div>
  <footer class="footer">
    <div class="container">
      <div class="copyright">
        &copy;
        <script>
          document.write(new Date().getFullYear())
        </script>
        , powered by
        <a href="http://www.phpvms.net" target="_blank">phpvms</a>. Now-UI by
        <a href="https://www.creative-tim.com" target="_blank">Creative Tim</a>
      </div>
    </div>
  </footer>
</div>
</body>

<script src="{{ public_asset('/assets/global/js/jquery.js') }}" type="text/javascript"></script>

@yield('scripts')

</html>
