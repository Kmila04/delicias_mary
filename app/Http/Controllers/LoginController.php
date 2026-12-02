<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class LoginController extends Controller
{
    /**
     * Mostrar el formulario de inicio de sesión.
     */
    public function create()
    {
        if (session('id_usuario')) {
            return redirect()->route('inicio');
        }
        return view('auth.login');
    }

    /**
     * Validar usuario y contraseña (RF-01).
     */
    public function store(Request $request)
    {
        $request->validate([
            'usuario'    => 'required',
            'contrasena' => 'required',
        ]);

        $usuario = Usuario::with('rol')->where('usuario', trim($request->usuario))->first();

        // El usuario no existe
        if (! $usuario) {
            return back()->withErrors(['usuario' => 'Usuario o contraseña incorrectos.'])->withInput();
        }

        // Cuenta desactivada por el administrador
        if (! $usuario->activo) {
            return back()->withErrors(['usuario' => 'Esta cuenta está desactivada. Comunícate con el administrador.'])->withInput();
        }

        // Cuenta bloqueada por 5 intentos fallidos
        if ($usuario->bloqueado) {
            return back()->withErrors(['usuario' => 'Cuenta bloqueada por intentos fallidos. Pide al administrador que la desbloquee.'])->withInput();
        }

        // Contraseña incorrecta: se suma un intento y a los 5 se bloquea
        if (! Hash::check($request->contrasena, $usuario->contrasena_hash)) {
            $usuario->intentos_fallidos = $usuario->intentos_fallidos + 1;

            if ($usuario->intentos_fallidos >= 5) {
                $usuario->bloqueado = true;
                $usuario->save();
                return back()->withErrors(['usuario' => 'Cuenta bloqueada por 5 intentos fallidos. Pide al administrador que la desbloquee.'])->withInput();
            }

            $usuario->save();
            $quedan = 5 - $usuario->intentos_fallidos;
            return back()->withErrors(['usuario' => "Usuario o contraseña incorrectos. Te quedan {$quedan} intentos."])->withInput();
        }

        // Datos correctos: se reinician los intentos y se guarda la sesión
        $usuario->intentos_fallidos = 0;
        $usuario->save();

        $request->session()->regenerate();
        session([
            'id_usuario' => $usuario->id_usuario,
            'nombre'     => $usuario->nombre,
            'rol'        => $usuario->rol->nombre,
        ]);

        return redirect()->route('inicio');
    }

    /**
     * Página de inicio según el rol.
     */
        public function inicio()
    {
        if (! session('id_usuario')) {
            return redirect()->route('login');
        }

        // Datos del panel, solo para el administrador
        $datos = [];
        if (session('rol') === 'ADMINISTRADOR') {
            $mesas = Mesa::where('activa', true);

            $datos = [
                'mesasDisponibles' => (clone $mesas)->where('estado', 'DISPONIBLE')->count(),
                'mesasOcupadas'    => (clone $mesas)->where('estado', 'OCUPADA')->count(),
                'mesasReservadas'  => (clone $mesas)->where('estado', 'RESERVADA')->count(),
                'pedidosEnCurso'   => Pedido::whereIn('estado', Mesa::ESTADOS_EN_CURSO)->count(),
                'usuariosActivos'  => Usuario::where('activo', true)->count(),
            ];
        }

        // Datos del panel del mesero
        if (session('rol') === 'MESERO') {
            $mesas = Mesa::where('activa', true);

            $datos = [
                'mesasDisponibles' => (clone $mesas)->where('estado', 'DISPONIBLE')->count(),
                'mesasOcupadas'    => (clone $mesas)->where('estado', 'OCUPADA')->count(),
                'mesasReservadas'  => (clone $mesas)->where('estado', 'RESERVADA')->count(),
                // Pedidos que tomó este mesero y que todavía no se han entregado
                'misPedidosActivos' => Pedido::where('id_usuario', session('id_usuario'))
                    ->whereIn('estado', Mesa::ESTADOS_EN_CURSO)
                    ->whereNull('id_pago')
                    ->count(),
                // Pedidos que la cocina ya terminó y esperan ser llevados a la mesa
                'pedidosListos' => Pedido::with('mesa')
                    ->where('estado', 'LISTO')
                    ->whereNull('id_pago')
                    ->orderBy('fecha_hora')
                    ->get(),
                // Reservas de hoy que siguen activas
                'reservasHoy' => Reserva::with('mesa')
                    ->where('estado', 'ACTIVA')
                    ->whereDate('fecha', today())
                    ->orderBy('hora')
                    ->get(),
            ];
        }

        // Datos del panel del cocinero
        if (session('rol') === 'COCINERO') {
            $enCocina = Pedido::whereNull('id_pago');

            $datos = [
                'pedidosPendientes'   => (clone $enCocina)->where('estado', 'PENDIENTE')->count(),
                'pedidosPreparacion'  => (clone $enCocina)->where('estado', 'EN_PREPARACION')->count(),
                'pedidosListos'       => (clone $enCocina)->where('estado', 'LISTO')->count(),
                // Próximos pedidos por preparar, del más viejo al más nuevo
                'proximosPedidos' => Pedido::with(['mesa', 'detalles'])
                    ->whereIn('estado', ['PENDIENTE', 'EN_PREPARACION'])
                    ->whereNull('id_pago')
                    ->orderBy('fecha_hora')
                    ->limit(5)
                    ->get(),
            ];
        }

        return view('inicio', $datos);
    }

    /**
     * Cerrar sesión.
     */
    public function destroy(Request $request)
    {
        $request->session()->flush();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Sesión cerrada.');
    }
}