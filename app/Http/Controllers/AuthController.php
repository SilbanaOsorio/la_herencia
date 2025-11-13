<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\TipoEmpleado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'correo' => ['required', 'email'],
            'contrasena' => ['required'],
        ]);

        $credentials = [
            'correo' => $request->correo,
            'password' => $request->contrasena
        ];

        if (Auth::guard('persona')->attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::guard('persona')->user();

            // Redireccionar según el tipo de usuario
            if ($user->empleado) {
                if ($user->empleado->tipoEmpleado && $user->empleado->tipoEmpleado->puesto === 'Administrador') {
                    return redirect()->route('admin.dashboard');
                } else {
                    return redirect()->route('cajero.dashboard');
                }
            } elseif ($user->cliente) {
                return redirect()->route('cliente.dashboard');
            } elseif ($user->repartidor) {
                return redirect()->route('repartidor.dashboard');
            }
        }

        return back()->withErrors([
            'correo' => 'Las credenciales proporcionadas no son válidas.',
        ])->onlyInput('correo');
    }

    /**
     * Show the registration form.
     */
    public function showRegister()
    {
        $tiposEmpleado = TipoEmpleado::all();
        return view('auth.register', compact('tiposEmpleado'));
    }

    /**
     * Handle registration request using stored procedure.
     */
    public function register(Request $request)
    {
        // Validación básica en Laravel
        $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellido_paterno' => ['required', 'string', 'max:100'],
            'apellido_materno' => ['required', 'string', 'max:100'],
            'telefono' => ['required', 'string', 'size:10'],
            'correo' => ['required', 'email', 'max:100'],
            'contrasena' => ['required', 'confirmed', Rules\Password::defaults()],
            'tipo_usuario' => ['required', 'in:cliente,empleado,repartidor'],
            'direccion' => ['required_if:tipo_usuario,cliente', 'string', 'max:255'],
            'tipo_empleado_id' => ['required_if:tipo_usuario,empleado', 'exists:tipo_empleado,id'],
        ]);

        try {
            // Llamar al procedimiento almacenado
            DB::statement('CALL sp_registrar_usuario(?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $request->nombre,
                $request->apellido_paterno,
                $request->apellido_materno,
                $request->telefono,
                $request->correo,
                Hash::make($request->contrasena),
                $request->tipo_usuario,
                $request->direccion,
                $request->tipo_empleado_id
            ]);

            // Obtener la persona recién registrada para iniciar sesión
            $persona = Persona::where('correo', $request->correo)->first();

            if (!$persona) {
                throw new \Exception('No se pudo obtener el usuario registrado.');
            }

            // Iniciar sesión automáticamente después del registro
            Auth::guard('persona')->login($persona);

            // Redireccionar según el tipo de usuario
            switch ($request->tipo_usuario) {
                case 'cliente':
                    return redirect()->route('cliente.dashboard')
                        ->with('success', '¡Registro exitoso! Bienvenido a LA HERENCIA.');

                case 'empleado':
                    if ($persona->empleado && $persona->empleado->tipoEmpleado) {
                        if ($persona->empleado->tipoEmpleado->puesto === 'Administrador') {
                            return redirect()->route('admin.dashboard')
                                ->with('success', '¡Registro exitoso! Bienvenido al sistema.');
                        } else {
                            return redirect()->route('cajero.dashboard')
                                ->with('success', '¡Registro exitoso! Bienvenido al sistema.');
                        }
                    }
                    break;

                case 'repartidor':
                    return redirect()->route('repartidor.dashboard')
                        ->with('success', '¡Registro exitoso! Tu cuenta está activa.');
            }

            return redirect()->route('home')
                ->with('success', '¡Registro exitoso!');

        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();

            // Personalizar mensajes de error
            if (str_contains($errorMessage, 'teléfono')) {
                return back()->with('error', 'Error en el teléfono: ' . $errorMessage)->withInput();
            } elseif (str_contains($errorMessage, 'correo')) {
                return back()->with('error', 'Error en el correo: ' . $errorMessage)->withInput();
            } elseif (str_contains($errorMessage, 'dirección')) {
                return back()->with('error', 'Error en la dirección: ' . $errorMessage)->withInput();
            } elseif (str_contains($errorMessage, 'empleado')) {
                return back()->with('error', 'Error en el tipo de empleado: ' . $errorMessage)->withInput();
            } else {
                return back()->with('error', 'Error al registrar el usuario: ' . $errorMessage)->withInput();
            }
        }
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request)
    {
        Auth::guard('persona')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Check if email exists (for AJAX validation)
     */
    public function checkEmail(Request $request)
    {
        $email = $request->input('email');
        $exists = Persona::where('correo', $email)->exists();

        return response()->json(['exists' => $exists]);
    }

    /**
     * Check if phone exists (for AJAX validation)
     */
    public function checkPhone(Request $request)
    {
        $phone = $request->input('phone');
        $exists = Persona::where('telefono', $phone)->exists();

        return response()->json(['exists' => $exists]);
    }
}
