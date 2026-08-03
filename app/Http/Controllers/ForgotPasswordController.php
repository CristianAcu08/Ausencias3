<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Usuario;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\RestablecerContrasenaMail;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    /**
     * Muestra el formulario para ingresar el correo electrónico.
     */
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    /**
     * Valida el correo y envía el enlace de restablecimiento.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'correo' => 'required|email|exists:usuarios,correo',
        ], [
            'correo.required' => 'El correo electrónico es requerido.',
            'correo.email' => 'El formato del correo es inválido.',
            'correo.exists' => 'No encontramos ningún usuario registrado con ese correo.',
        ]);

        $email = $request->correo;
        $token = Str::random(60);

        // Eliminar tokens anteriores para este correo
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        // Guardar token en base de datos
        DB::table('password_reset_tokens')->insert([
            'email' => $email,
            'token' => Hash::make($token),
            'created_at' => Carbon::now(),
        ]);

        // Enviar correo electrónico
        Mail::to($email)->send(new RestablecerContrasenaMail($token, $email));

        return back()->with('status', 'Hemos enviado por correo el enlace para restablecer tu contraseña. Por favor, revisa tu bandeja de entrada o tus logs locales.');
    }

    /**
     * Muestra el formulario para ingresar la nueva contraseña.
     */
    public function showResetForm(Request $request, $token)
    {
        return view('auth.passwords.reset')->with([
            'token' => $token,
            'email' => $request->email
        ]);
    }

    /**
     * Procesa la actualización de la contraseña.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:usuarios,correo',
            'contrasena' => 'required|min:4|confirmed',
        ], [
            'email.required' => 'El correo electrónico es requerido.',
            'email.email' => 'El formato del correo es inválido.',
            'email.exists' => 'El correo seleccionado no es válido.',
            'contrasena.required' => 'La nueva contraseña es requerida.',
            'contrasena.min' => 'La contraseña debe tener al menos 4 caracteres.',
            'contrasena.confirmed' => 'La confirmación de la contraseña no coincide.',
        ]);

        // Obtener registro del token
        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (!$record) {
            return back()->withErrors(['email' => 'Este enlace de restablecimiento es inválido o ya fue utilizado.']);
        }

        // Verificar expiración (60 minutos)
        $createdAt = Carbon::parse($record->created_at);
        if ($createdAt->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => 'El enlace de restablecimiento ha expirado. Por favor solicita uno nuevo.']);
        }

        // Verificar token
        if (!Hash::check($request->token, $record->token)) {
            return back()->withErrors(['email' => 'Este enlace de restablecimiento es inválido.']);
        }

        // Actualizar la contraseña del usuario
        $usuario = Usuario::where('correo', $request->email)->first();
        if ($usuario) {
            $usuario->contrasena = Hash::make($request->contrasena);
            $usuario->save();
        }

        // Eliminar el token usado
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('status', '¡Tu contraseña ha sido restablecida con éxito!');
    }
}
