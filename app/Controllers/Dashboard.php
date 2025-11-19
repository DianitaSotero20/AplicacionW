<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function __construct()
    {
        helper('url');
        if (!session()->get('isLoggedIn')) {
            header('Location: ' . base_url('login'));
            exit;
        }
    }

    public function index()
    {
        $data = [
            'titulo' => 'Inicio | EventSpace',
            'nombre' => session()->get('nombre')
        ];

        return view('layout/header', $data)
            . view('layout/sidebar')
            . view('dashboard/index', $data)
            . view('layout/footer');
    }
}
