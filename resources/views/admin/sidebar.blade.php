<div class="sidebar" data-background-color="white" data-active-color="info">

  <!--
      Tip 1: you can change the color of the sidebar's background using: data-background-color="white | black"
      Tip 2: you can change the color of the active button using the data-active-color="primary | info | success | warning | danger"
  -->


  <div class="sidebar-wrapper">
    <div class="logo flywing-logo">
      <a href="{{ url('/admin/dashboard') }}" class="flywing-logo__link">
        <span class="flywing-logo__badge">Flywing Airline</span>
        <span class="flywing-logo__sub">Operations Console</span>
      </a>
    </div>

    <ul class="nav">
      @include('admin.menu')
    </ul>

    <br/>

    <div class="row" style="margin-bottom: 20px;">
      <div class="col-xs-12 text-center">
        <a class="small fw-version"
           style="cursor: pointer"
           data-container="body"
           data-toggle="popover"
           data-placement="right"
           data-content="{{$version_full}}">
          version {{ $version }}
        </a>
      </div>
    </div>
  </div>
</div>
