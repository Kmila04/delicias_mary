@extends('layouts.app')

@section('title', 'Inicio')

@section('content')

    <div class="container py-4">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <h1 class="h3 mb-1">Bienvenido, {{ session('nombre') }}</h1>
        <p class="text-muted mb-4">Rol: {{ ucfirst(strtolower(session('rol'))) }}</p>

        <div class="row g-3">
            @if (session('rol') === 'ADMINISTRADOR')
                {{-- Resumen del día --}}
                <div class="col-6 col-lg-3">
                    <div class="card h-100 border-success border-2">
                        <div class="card-body">
                            <div class="text-muted small">Mesas disponibles</div>
                            <div class="display-6 fw-semibold text-success">{{ $mesasDisponibles ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card h-100 border-danger border-2">
                        <div class="card-body">
                            <div class="text-muted small">Mesas ocupadas</div>
                            <div class="display-6 fw-semibold text-danger">{{ $mesasOcupadas ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card h-100 border-warning border-2">
                        <div class="card-body">
                            <div class="text-muted small">Mesas reservadas</div>
                            <div class="display-6 fw-semibold" style="color:#a17a00">{{ $mesasReservadas ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="text-muted small">Pedidos en curso</div>
                            <div class="display-6 fw-semibold">{{ $pedidosEnCurso ?? 0 }}</div>
                        </div>
                    </div>
                </div>

                {{-- Accesos --}}
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h2 class="h5">Mesas y pedidos</h2>
                            <p class="text-muted">Ver el estado de las mesas y supervisar pedidos.</p>
                            <a href="{{ route('mesas.index') }}" class="btn btn-delicias">Ver mesas</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h2 class="h5">Menú y precios</h2>
                            <p class="text-muted">Productos, ingredientes y precios.</p>
                            <a href="{{ route('menu.index') }}" class="btn btn-delicias">Gestionar menú</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h2 class="h5">Usuarios</h2>
                            <p class="text-muted">{{ $usuariosActivos ?? 0 }} activos. Crear, editar y desactivar cuentas.</p>
                            <a href="{{ route('usuarios.index') }}" class="btn btn-delicias">Gestionar usuarios</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 bg-light">
                        <div class="card-body">
                            <h2 class="h5 text-muted">Caja</h2>
                            <p class="text-muted">Cobro y vueltas.</p>
                            <a href="{{ route('caja.index') }}" class="btn btn-delicias">Ir a caja</a>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('rol') === 'MESERO')
                {{-- Resumen del turno --}}
                <div class="col-6 col-lg-3">
                    <div class="card h-100 border-success border-2">
                        <div class="card-body">
                            <div class="text-muted small">Mesas disponibles</div>
                            <div class="display-6 fw-semibold text-success">{{ $mesasDisponibles ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card h-100 border-danger border-2">
                        <div class="card-body">
                            <div class="text-muted small">Mesas ocupadas</div>
                            <div class="display-6 fw-semibold text-danger">{{ $mesasOcupadas ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card h-100 border-warning border-2">
                        <div class="card-body">
                            <div class="text-muted small">Mesas reservadas</div>
                            <div class="display-6 fw-semibold" style="color:#a17a00">{{ $mesasReservadas ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="text-muted small">Mis pedidos sin entregar</div>
                            <div class="display-6 fw-semibold">{{ $misPedidosActivos ?? 0 }}</div>
                        </div>
                    </div>
                </div>

                {{-- Pedidos listos para llevar a la mesa --}}
                <div class="col-lg-6">
                    <div class="card h-100 {{ ($pedidosListos ?? collect())->isNotEmpty() ? 'border-success border-2' : '' }}">
                        <div class="card-body">
                            <h2 class="h5">
                                Listos para entregar
                                <span class="badge text-bg-success">{{ ($pedidosListos ?? collect())->count() }}</span>
                            </h2>
                            @forelse ($pedidosListos ?? [] as $pedido)
                                <div class="d-flex justify-content-between align-items-center border-top py-2">
                                    <span>Pedido N.º {{ $pedido->numero }} · Mesa {{ $pedido->mesa->numero ?? '-' }}</span>
                                    <a href="{{ route('pedidos.index', $pedido->id_mesa) }}" class="btn btn-sm btn-outline-success">Ver mesa</a>
                                </div>
                            @empty
                                <p class="text-muted mb-0">No hay pedidos esperando en la cocina.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Reservas de hoy --}}
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h2 class="h5">
                                Reservas de hoy
                                <span class="badge text-bg-warning">{{ ($reservasHoy ?? collect())->count() }}</span>
                            </h2>
                            @forelse ($reservasHoy ?? [] as $reserva)
                                <div class="d-flex justify-content-between border-top py-2">
                                    <span>{{ $reserva->horaTexto() }} · Mesa {{ $reserva->mesa->numero ?? '-' }}</span>
                                    <span class="text-muted">{{ $reserva->nombre_cliente }} ({{ $reserva->personas }} pers.)</span>
                                </div>
                            @empty
                                <p class="text-muted mb-0">No hay reservas para hoy.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Accesos --}}
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h2 class="h5">Mesas y comandas</h2>
                            <p class="text-muted">Ver las mesas y enviar comandas a la cocina.</p>
                            <a href="{{ route('mesas.index') }}" class="btn btn-delicias">Ir a mesas</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h2 class="h5">Reservas</h2>
                            <p class="text-muted">Ver las próximas reservas y cancelarlas.</p>
                            <a href="{{ route('reservas.index') }}" class="btn btn-delicias">Ver reservas</a>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('rol') === 'COCINERO')
                {{-- Resumen de la cocina --}}
                <div class="col-md-4">
                    <div class="card h-100 border-warning border-2">
                        <div class="card-body">
                            <div class="text-muted small">Nuevos (por empezar)</div>
                            <div class="display-6 fw-semibold" style="color:#a17a00">{{ $pedidosPendientes ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-info border-2">
                        <div class="card-body">
                            <div class="text-muted small">En preparación</div>
                            <div class="display-6 fw-semibold text-info">{{ $pedidosPreparacion ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-success border-2">
                        <div class="card-body">
                            <div class="text-muted small">Listos sin entregar</div>
                            <div class="display-6 fw-semibold text-success">{{ $pedidosListos ?? 0 }}</div>
                        </div>
                    </div>
                </div>


                {{-- Próximos pedidos por preparar --}}
                <div class="col-lg-8">
                    <div class="card h-100">
                        <div class="card-body">
                            <h2 class="h5">Próximos pedidos</h2>
                            @forelse ($proximosPedidos ?? [] as $pedido)
                                @php
                                    $minutos = (int) $pedido->fecha_hora->diffInMinutes(now());
                                    $platos  = $pedido->detalles->where('cancelado', false)->whereNull('id_detalle_padre')->sum('cantidad');
                                @endphp
                                <div class="d-flex justify-content-between align-items-center border-top py-2">
                                    <span>
                                        Pedido N.º {{ $pedido->numero }} · Mesa {{ $pedido->mesa->numero ?? '-' }}
                                        <span class="text-muted">· {{ $platos }} {{ $platos == 1 ? 'producto' : 'productos' }}</span>
                                    </span>
                                    <span>
                                        @if ($pedido->estado === 'PENDIENTE')
                                            <span class="badge text-bg-warning">Nuevo</span>
                                        @else
                                            <span class="badge text-bg-info">En preparación</span>
                                        @endif
                                        <span class="{{ $minutos >= 15 ? 'text-danger fw-semibold' : 'text-muted' }} small ms-2">hace {{ $minutos }} min</span>
                                    </span>
                                </div>
                            @empty
                                <p class="text-muted mb-0">No hay pedidos por preparar.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Acceso --}}
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h2 class="h5">Cocina</h2>
                            <p class="text-muted">Ver los pedidos que llegan, empezarlos y marcarlos como listos.</p>
                            <a href="{{ route('cocina.index') }}" class="btn btn-delicias">Ir a la cocina</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection