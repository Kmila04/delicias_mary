<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Las Delicias de Mary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #faf6f1; }
        .navbar-delicias { background: #2b1f1a; }
        .btn-delicias { background: #b5432a; border-color: #b5432a; color: #fff; }
        .btn-delicias:hover { background: #973520; border-color: #973520; color: #fff; }
        @media print { body { background: #fff; } }
    </style>
    @stack('head')
        <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#2b1f1a">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Delicias">
</head>
<body>
    @php $rol = session('rol'); @endphp

    <!-- Barra superior (la única que existe en todo el proyecto) -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-delicias d-print-none">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-semibold" href="{{ route('inicio') }}">Las Delicias de Mary</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu-principal"
                    aria-controls="menu-principal" aria-expanded="false" aria-label="Abrir menú">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu-principal">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('inicio') ? 'active' : '' }}" href="{{ route('inicio') }}">Inicio</a>
                    </li>

                    @if ($rol === 'ADMINISTRADOR')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}" href="{{ route('usuarios.index') }}">Usuarios</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('menu.*') ? 'active' : '' }}" href="{{ route('menu.index') }}">Menú y precios</a>
                        </li>
                    @endif

                    @if ($rol === 'ADMINISTRADOR' || $rol === 'MESERO')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('mesas.*', 'pedidos.*') ? 'active' : '' }}" href="{{ route('mesas.index') }}">Mesas</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('reservas.*') ? 'active' : '' }}" href="{{ route('reservas.index') }}">Reservas</a>
                        </li>
                    @endif

                    @if ($rol === 'ADMINISTRADOR')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('caja.*') ? 'active' : '' }}" href="{{ route('caja.index') }}">Caja</a>
                        </li>
                    @endif

                    @if ($rol === 'COCINERO')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('cocina.*') ? 'active' : '' }}" href="{{ route('cocina.index') }}">Cocina</a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <span class="nav-link text-white-50">{{ session('nombre') }} · {{ ucfirst(strtolower($rol)) }}</span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-light">Cerrar sesión</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Máscara de dinero: los campos con data-moneda muestran 2.000 mientras se escribe
        // y se envían al servidor sin puntos (2000), que es lo que validan los controladores.
        window.moneda = (() => {
            const miles = (digitos) => digitos.replace(/^0+(?=\d)/, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            const digitos = (texto) => String(texto ?? '').replace(/\D/g, '');

            // Valor que llega del servidor: puede venir con decimales (15000.00) o ya sin ellos
            const inicial = (texto) => {
                const v = String(texto ?? '').trim();
                const decimal = v.match(/^(\d+)[.,](\d{1,2})$/);
                return decimal ? String(Math.round(parseFloat(decimal[1] + '.' + decimal[2]))) : digitos(v);
            };

            const formatear = (campo) => {
                const antes = campo.value;
                const cursor = campo.selectionStart ?? antes.length;
                const aLaDerecha = digitos(antes.slice(cursor)).length;   // dígitos después del cursor
                const nuevo = miles(digitos(antes));
                campo.value = nuevo;
                if (document.activeElement === campo) {
                    let pos = nuevo.length, vistos = 0;
                    while (pos > 0 && vistos < aLaDerecha) {
                        pos--;
                        if (/\d/.test(nuevo[pos])) vistos++;
                    }
                    campo.setSelectionRange(pos, pos);
                }
            };

            const valor = (campo) => parseInt(digitos(campo.value), 10) || 0;
            const poner = (campo, numero) => { campo.value = miles(String(Math.round(numero))); };

            document.querySelectorAll('input[data-moneda]').forEach((campo) => {
                campo.value = miles(inicial(campo.value));
                campo.addEventListener('input', () => formatear(campo));
            });

            // Al enviar, el servidor recibe solo dígitos; si el envío se cancela, se vuelve a mostrar con puntos
            document.addEventListener('submit', (evento) => {
                const campos = evento.target.querySelectorAll('input[data-moneda]');
                campos.forEach((campo) => { campo.value = digitos(campo.value); });
                setTimeout(() => campos.forEach((campo) => { campo.value = miles(campo.value); }), 0);
            }, true);

            // Al volver con el botón Atrás del navegador
            window.addEventListener('pageshow', () => {
                document.querySelectorAll('input[data-moneda]').forEach((campo) => { campo.value = miles(digitos(campo.value)); });
            });

            return { valor, poner };
        })();
    </script>
    @stack('scripts')
        <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js'));
        }
    </script>
</body>
</html>