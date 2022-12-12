@php
    $isAdmin = Auth::check() && Auth::user()->isAdmin();
    $menu = [
        [
            'route' => 'home',
            'icon' => 'fa-home',
            'text' => 'Inicio',
            'access' => true,
        ],
        [
            'route' => 'users',
            'icon' => 'fa-user',
            'text' => 'Usuarios',
            'access' => $isAdmin,
        ],
        [
            'route' => 'expenses',
            'icon' => 'fa-table-list',
            'text' => 'Servicios de egresos',
            'access' => true,
        ],
        [
            'route' => 'sucursales',
            'icon' => 'fa-building',
            'text' => 'Sucursales',
            'access' => $isAdmin,
        ],
        [
            'route' => 'corte',
            'icon' => 'fa-box-archive',
            'text' => 'Corte de caja',
            'access' => true,
        ],
        [
            'route' => 'payments.search',
            'icon' => 'fa-search',
            'text' => 'Buscar pagos',
            'access' => true,
        ],
        [
            'route' => 'reporte',
            'icon' => 'fa-file-circle-plus',
            'text' => 'Generar reportes',
            'access' => true,
        ],
        [
            'route' => 'payments.list',
            'icon' => 'fa-table-list',
            'text' => 'Lista de pagos',
            'access' => true,
        ],
        [
            'route' => 'payments.record',
            'icon' => 'fa-table-list',
            'text' => 'Registro de pagos',
            'access' => true,
        ],
        [
            'route' => 'presupuesto',
            'icon' => 'fa-calculator',
            'text' => 'Presupuesto',
            'access' => true,
        ],
    ];
@endphp
<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark main-sidebar">
    <a class="d-flex text-white text-decoration-none justify-content-center"
        href="{{ url('/') }}">
        <span class="fs-4">{{ config('app.name', 'Laravel') }}</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        @foreach ($menu as $li )
            @if ($li['access'])
                <li class="nav-item">
                    <a href="{{ route($li['route']) }}" class="nav-link {{ Request::routeIs($li['route']) ? 'active' : 'text-white' }}" aria-current="page">
                        <i class="fa-solid {{$li['icon']}} me-1"></i> {{$li['text']}}
                    </a>
                </li>
            @endif
        @endforeach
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
