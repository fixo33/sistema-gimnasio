<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark main-sidebar">
    <a class="d-flex text-white text-decoration-none justify-content-center"
        href="{{ url('/') }}">
        <span class="fs-4">{{ config('app.name', 'Laravel') }}</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
      <li class="nav-item">
        <a href="{{ route('home') }}" class="nav-link {{ Request::is('home') ? 'active' : 'text-white' }}" aria-current="page">
          <i class="fa-solid fa-home me-1"></i> Inicio
        </a>
      </li>
      @if(Auth::check() && Auth::user()->isAdmin())
      <li>
        <a href="{{ route('users') }}" class="nav-link {{ Request::is('users') ? 'active' : 'text-white' }}">
            <i class="fa-solid fa-user me-1"></i> Usuarios
        </a>
      </li>
      @endif
      <li>
        <a href="{{ route('expenses') }}" class="nav-link {{ Request::is('expenses') ? 'active' : 'text-white' }}">
          <i class="fa-solid fa-table-list me-1"></i> Servicio de egresos
        </a>
      </li>
      @if(Auth::check() && Auth::user()->isAdmin())
      <li>
        <a href="{{ route('sucursales') }}" class="nav-link {{ Request::is('sucursales') ? 'active' : 'text-white' }}">
          <i class="fa-solid fa-building me-1"></i> Sucursales
        </a>
      </li>
      @endif
      <li>
        <a href="{{ route('corte') }}" class="nav-link {{ Request::is('corte') ? 'active' : 'text-white' }}">
          <i class="fa-solid fa-box-archive me-1"></i> Corte de Caja
        </a>
      </li>
      <li>
        <a href="{{ route('reporte') }}" class="nav-link {{ Request::is('reportes') ? 'active' : 'text-white' }}">
          <i class="fa-solid fa-file-circle-plus me-1"></i> Generar reportes
        </a>
      </li>
      <li>
        <a href="{{ route('payments.list') }}" class="nav-link {{ Request::routeIs('payments.list') ? 'active' : 'text-white' }}">
          <i class="fa-solid fa-table-list me-1"></i> Lista de pagos
        </a>
      </li>
      <li>
        <a href="{{ route('payments.record') }}" class="nav-link {{ Request::routeIs('payments.record') ? 'active' : 'text-white' }}">
          <i class="fa-solid fa-table-list me-1"></i> Registro de pagos
        </a>
      </li>
      <li>
        <a href="{{ route('presupuesto') }}" class="nav-link {{ Request::is('presupuesto') ? 'active' : 'text-white' }}">
          <i class="fa-solid fa-calculator me-1"></i> Presupuesto
        </a>
      </li>
    </ul>
    {{-- <hr>
    <div class="dropdown">
      <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
        <img src="https://github.com/mdo.png" alt="" width="32" height="32" class="rounded-circle me-2">
        <strong>mdo</strong>
      </a>
      <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
        <li><a class="dropdown-item" href="#">New project...</a></li>
        <li><a class="dropdown-item" href="#">Settings</a></li>
        <li><a class="dropdown-item" href="#">Profile</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="#">Sign out</a></li>
      </ul>
    </div> --}}
</div>
