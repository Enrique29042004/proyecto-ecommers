<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\VerificarCodigoRequest;
use App\Mail\CodigoVerificacionMail;
use App\Models\Codigo2fa;
use App\Models\Usuario;
use App\Services\BitacoraLogin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

/**
 * Login manual con 2FA (sin Breeze/Jetstream/Fortify):
 *   Paso 1: usuario + contraseña  -> se genera y envía un OTP por correo
 *   Paso 2: código OTP            -> se inicia la sesión con Auth::login()
 * Entre ambos pasos solo se guarda el id del usuario en la sesión (NO está autenticado aún).
 */
class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    /** Paso 1: validar credenciales y enviar el código. */
    public function login(LoginRequest $request): RedirectResponse
    {
        $ip = $request->ip();
        $usuario = Usuario::where('username', $request->username)->first();

        if (! $usuario) {
            BitacoraLogin::usuarioNoEncontrado($request->username, $ip);
            return back()->withInput($request->only('username'))
                ->withErrors(['username' => 'Credenciales incorrectas.']);
        }

        if (! Hash::check($request->password, $usuario->password)) {
            BitacoraLogin::passwordIncorrecto($usuario->id, $usuario->username, $ip);
            return back()->withInput($request->only('username'))
                ->withErrors(['username' => 'Credenciales incorrectas.']);
        }

        $codigo = Codigo2fa::generar($usuario);
        Mail::to($usuario->email)->send(new CodigoVerificacionMail($usuario, $codigo));

        $request->session()->put('2fa_usuario_id', $usuario->id);

        return redirect()->route('2fa.form')
            ->with('status', 'Te enviamos un código de 6 dígitos a tu correo. Vence en 5 minutos.');
    }

    public function showVerificar(Request $request)
    {
        abort_unless($request->session()->has('2fa_usuario_id'), 403);

        return view('auth.verificar');
    }

    /** Paso 2: validar el OTP e iniciar sesión. */
    public function verificar(VerificarCodigoRequest $request): RedirectResponse
    {
        $usuarioId = $request->session()->get('2fa_usuario_id');
        $usuario = Usuario::find($usuarioId);

        if (! $usuario) {
            return redirect()->route('login');
        }

        $ip = $request->ip();

        $registro = $usuario->codigos2fa()
            ->where('codigo', $request->codigo)
            ->where('usado', false)
            ->latest('id')
            ->first();

        if (! $registro) {
            BitacoraLogin::tokenInvalido($usuario->id, $ip);
            return back()->withErrors(['codigo' => 'El código es incorrecto.']);
        }

        if ($registro->expirado()) {
            BitacoraLogin::tokenExpirado($usuario->id, $ip);
            return back()->withErrors(['codigo' => 'El código ha expirado. Inicia sesión de nuevo para recibir otro.']);
        }

        $registro->update(['usado' => true]);

        Auth::login($usuario);
        $request->session()->forget('2fa_usuario_id');
        $request->session()->regenerate();

        BitacoraLogin::exitoso($usuario->id, $usuario->username, $ip);

        return redirect()->intended(route('productos.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
