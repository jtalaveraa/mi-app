<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TwoFactorController extends Controller
{
    public function index()
    {
        return view('auth.verify-two-factor');
    }

    // Valida el código
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|numeric',
        ]);

        $user = auth()->user();

        // Verificar si el código coincide y no ha expirado
        if ($request->code == $user->two_factor_code && now()->lessThanOrEqualTo($user->two_factor_expires_at)) {

            // Limpiar el código de la base de datos por seguridad
            $user->update([
                'two_factor_code' => null,
                'two_factor_expires_at' => null,
            ]);

            // Guardar en la sesión que ya pasó el 2FA
            session(['2fa_verified' => true]);

            // Redirigir al dashboard
            return redirect()->route('dashboard');
        }

        // Si falla, lo regresamos con un error
        return back()->withErrors(['code' => 'El código es incorrecto o ha expirado.']);
    }
}
