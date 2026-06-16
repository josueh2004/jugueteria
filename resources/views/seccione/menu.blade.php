<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" class="logo" onerror="this.src='https://placehold.co/200x60/FF6B6B/white?text=Juguetería'">
            Juguetería Feliz
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                {{-- Enlaces principales --}}
                <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">🏠 Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('juguetes.ninos') }}">🧸 Niños</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('juguetes.ninas') }}">🎀 Niñas</a></li>

                {{-- CARRITO DE COMPRAS (solo para NO ADMINISTRADORES) --}}
                @auth
                @if(Auth::user()->idperfil != 1)
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('carrito.index') }}">
                        🛒 Carrito
                        @php
                            $carrito = session()->get('carrito', []);
                            $totalItems = array_sum(array_column($carrito, 'cantidad'));
                        @endphp
                        @if($totalItems > 0)
                            <span class="badge bg-danger rounded-pill">{{ $totalItems }}</span>
                        @endif
                    </a>
                </li>
                @endif
                @endauth

               {{-- BUSCADOR --}}
<li class="nav-item">
    <a class="nav-link" href="#" id="btnBuscar" role="button">
        🔍
    </a>
</li>
                {{-- Menú según el rol del usuario --}}
                @auth
                    @if(Auth::user()->idperfil == 1)
                        {{-- ADMINISTRADOR: ve todo --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">📋 Mantenimiento</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('perfiles.index') }}">👥 Perfiles</a></li>
                                <li><a class="dropdown-item" href="{{ route('usuarios.index') }}">👤 Usuarios</a></li>
                                <li><a class="dropdown-item" href="{{ route('clientes.index') }}">📇 Clientes</a></li>
                                <li><a class="dropdown-item" href="{{ route('pedidos.index') }}">📦 Pedidos</a></li>
                                <li><a class="dropdown-item" href="{{ route('facturas.index') }}">🧾 Facturas</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('juguetes.admin') }}">🧸 Admin Juguetes</a></li>
                                <li><a class="dropdown-item" href="{{ route('reportes.index') }}">📊 Reportes</a></li>
                                <li><a class="dropdown-item" href="{{ route('pdf.facturas') }}">📄 Reporte PDF</a></li>
                            </ul>
                        </li>

                    @elseif(Auth::user()->idperfil == 3)
                        {{-- VENDEDOR: solo clientes, pedidos, facturas --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">📋 Ventas</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('clientes.index') }}">📇 Clientes</a></li>
                                <li><a class="dropdown-item" href="{{ route('pedidos.index') }}">📦 Pedidos</a></li>
                                <li><a class="dropdown-item" href="{{ route('facturas.index') }}">🧾 Facturas</a></li>
                            </ul>
                        </li>

                    @elseif(Auth::user()->idperfil == 4)
                        {{-- SUPERVISOR: solo reportes --}}
                        <li class="nav-item"><a class="nav-link" href="{{ route('reportes.index') }}">📊 Reportes</a></li>
                    @endif
                @endauth

                {{-- Dropdown del usuario (Aquí van Acerca de y Mis Facturas) --}}
                @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        👤 {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        {{-- Acerca de --}}
                        <li><a class="dropdown-item" href="{{ url('/acerca') }}">📖 Acerca de</a></li>
                        
                        {{-- Mis Facturas (solo para clientes) --}}
                        @if(Auth::user()->idperfil == 5)
                            <li><a class="dropdown-item" href="{{ route('facturas.index') }}">🧾 Mis Facturas</a></li>
                        @endif
                        
                        @if(Auth::user()->idperfil == 1)
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">📊 Dashboard</a></li>
                            <li><hr class="dropdown-divider"></li>
                        @endif
                        
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">🚪 Cerrar Sesión</button>
                            </form>
                        </li>
                    </ul>
                </li>
                @else
                {{-- Usuario NO logueado --}}
                <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">🔐 Iniciar Sesión</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">📝 Registrarse</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>