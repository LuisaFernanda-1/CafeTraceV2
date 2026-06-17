<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Mostrar formulario de registro según el rol
     */
    public function showRegistrationForm($role)
    {
        if (!in_array($role, ['caficultor', 'comprador'])) {
            abort(404);
        }
        
        return view('auth.register', compact('role'));
    }

    /**
     * Procesar el registro
     */
    public function register(Request $request)
    {
        $rules = [
            'name'      => 'required|string|max:255',
            'email'     => 'required|string|email|max:255|unique:users',
            'password'  => 'required|string|min:8|confirmed',
            'telefono'  => 'required|string|max:20',
            'documento' => 'required|string|unique:users',
            'role'      => 'required|in:caficultor,comprador',
        ];

        if ($request->role === 'caficultor') {
            $rules['nombre_finca']   = 'required|string|max:255';
            $rules['cuenta_bancaria'] = 'required|string|max:255';
        }

        if ($request->role === 'comprador') {
            $rules['nombre_empresa'] = 'nullable|string|max:255';
            $rules['nit']            = 'nullable|string|max:50';
        }

        $validated = $request->validate($rules);

        $roleMap = ['caficultor' => 2, 'comprador' => 3];

        $data = [
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'password'  => Hash::make($validated['password']),
            'telefono'  => $validated['telefono'],
            'documento' => $validated['documento'],
            'role_id'   => $roleMap[$validated['role']],
            'estado'    => 'pendiente',
        ];

        if ($validated['role'] === 'caficultor') {
            $data['nombre_finca']    = $validated['nombre_finca'];
            $data['cuenta_bancaria'] = $validated['cuenta_bancaria'];
        }

        if ($validated['role'] === 'comprador') {
            $data['nombre_empresa'] = $validated['nombre_empresa'] ?? null;
            $data['nit']            = $validated['nit'] ?? null;
        }

        User::create($data);

        return redirect()->route('login.form', ['role' => $validated['role']])
            ->with('success', 'Registro exitoso. Tu cuenta está pendiente de aprobación por un administrador.');
    }
}