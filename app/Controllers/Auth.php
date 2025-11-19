<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Auth extends BaseController
{
    public function login()
    {
        helper(['form', 'url']);

        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function doLogin()
    {
        helper(['form', 'url']);

        $email    = $this->request->getPost('correo_electronico');
        $password = $this->request->getPost('contrasena');

        $usuarioModel = new UsuarioModel();

        $usuario = $usuarioModel
            ->where('correo_electronico', $email)
            ->where('contrasena', $password) // plano TAL COMO ESTA EN TU BD
            ->where('estado', 'activo')
            ->where('deleted_at', null)
            ->first();

        if (!$usuario) {
            return redirect()->back()
                ->with('error', 'Correo o contraseña incorrectos')
                ->withInput();
        }

        // Si quieres restringir solo a dueño, descomenta esto:
        // if ($usuario['tipo_usuario'] !== 'dueno') {
        //     return redirect()->back()
        //         ->with('error', 'No tienes permisos de dueño')
        //         ->withInput();
        // }

        $sessionData = [
            'id_usuario'   => $usuario['id_usuario'],
            'nombre'       => $usuario['nombre'],
            'tipo_usuario' => $usuario['tipo_usuario'],
            'isLoggedIn'   => true
        ];

        session()->set($sessionData);

        return redirect()->to('/dashboard');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
