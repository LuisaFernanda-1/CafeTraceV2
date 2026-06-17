<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function editar()
    {
        $user = auth()->user()->load('role');
        return view('perfil.editar', compact('user'));
    }

    public function actualizar(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'telefono' => 'required|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
        ];

        $municipiosNdS = [
            'Abrego','Bochalema','Cácota','Chinácota','Chitagá','Convención',
            'Cucutilla','Durania','El Carmen','El Tarra','Gramalote','Hacarí',
            'Herrán','La Playa','Labateca','Los Patios','Mutiscua','Ocaña',
            'Pamplona','Pamplonita','Ragonvalia','San Calixto','Sardinata',
            'Silos','Teorama','Tibú','Toledo','Villa del Rosario',
        ];

        if ($user->isCaficultor()) {
            $rules['nombre_finca']    = 'required|string|max:255';
            $rules['cuenta_bancaria'] = 'required|string|max:255';
            $rules['municipio']       = ['nullable', Rule::in($municipiosNdS)];
            $rules['direccion']       = 'nullable|string|max:255';
        }

        if ($user->isComprador()) {
            $rules['nombre_empresa'] = 'nullable|string|max:255';
            $rules['nit']            = 'nullable|string|max:50';
        }

        $validated = $request->validate($rules);

        $data = [
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'telefono' => $validated['telefono'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        if ($user->isCaficultor()) {
            $data['nombre_finca']    = $validated['nombre_finca'];
            $data['cuenta_bancaria'] = $validated['cuenta_bancaria'];
            $data['departamento']    = 'Norte de Santander';
            $data['municipio']       = $validated['municipio'] ?? null;
            $data['direccion']       = $validated['direccion'] ?? null;
        }

        if ($user->isComprador()) {
            $data['nombre_empresa'] = $validated['nombre_empresa'] ?? null;
            $data['nit']            = $validated['nit'] ?? null;
        }

        $user->update($data);

        return back()->with('success', 'Perfil actualizado correctamente.');
    }
}
