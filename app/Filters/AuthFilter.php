<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Si no está logueado => al login
        if (!$session->get('is_logged_in')) {
            return redirect()->to(site_url('login'));
        }

        // (Opcional) si quisieras bloquear a quien NO sea dueño:
        // if ($session->get('tipo_usuario') !== 'dueno') {
        //     return redirect()->to(site_url('login'));
        // }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Nada
    }
}
