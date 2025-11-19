<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SalonModel;
use App\Models\PaqueteModel;
use Config\Database;

class Salones extends BaseController
{
    protected $salonModel;
    protected $paqueteModel;

    public function __construct()
    {
        helper(['url', 'form']);

        if (!session()->get('isLoggedIn')) {
            header('Location: ' . base_url('login'));
            exit;
        }

        $this->salonModel   = new SalonModel();
        $this->paqueteModel = new PaqueteModel();
    }

    public function index()
    {
        $idDueno  = session()->get('id_usuario');
        $busqueda = $this->request->getGet('q');

        $builder = $this->salonModel
            ->where('id_dueno', $idDueno)
            ->where('deleted_at', null);

        if ($busqueda) {
            $builder = $builder
                ->groupStart()
                ->like('nombre', $busqueda)
                ->orLike('descripcion', $busqueda)
                ->groupEnd();
        }

        $salones = $builder->orderBy('created_at', 'DESC')->findAll();

        $data = [
            'titulo'  => 'Gestión de salones',
            'salones' => $salones,
            'q'       => $busqueda,
        ];

        return view('layout/header', $data)
            . view('layout/sidebar')
            . view('salones/index', $data)
            . view('layout/footer');
    }

    public function create()
    {
        $data = [
            'titulo'    => 'Agregar salón',
            'salon'     => null,
            'paquetes'  => [],   // sin paquetes al crear
        ];

        return view('layout/header', $data)
            . view('layout/sidebar')
            . view('salones/form', $data)
            . view('layout/footer');
    }

    public function store()
    {
        $idDueno = session()->get('id_usuario');
        $db      = Database::connect();

        $db->transStart();

        // 1) Datos del salón
        $dataSalon = [
            'id_dueno'         => $idDueno,
            'nombre'           => $this->request->getPost('nombre'),
            'descripcion'      => $this->request->getPost('descripcion'),
            'capacidad_minima' => $this->request->getPost('capacidad_minima'),
            'capacidad_maxima' => $this->request->getPost('capacidad_maxima'),
            'direccion'        => $this->request->getPost('direccion'),
            'colonia'          => $this->request->getPost('colonia'),
            'ciudad'           => $this->request->getPost('ciudad'),
            'estado_provincia' => $this->request->getPost('estado_provincia'),
            'latitud'          => $this->request->getPost('latitud'),
            'longitud'         => $this->request->getPost('longitud'),
            'imagen_url'       => $this->request->getPost('imagen_url'),
            'precio_basico'    => $this->request->getPost('precio_basico'),
            'precio_estandar'  => $this->request->getPost('precio_estandar'),
            'precio_premium'   => $this->request->getPost('precio_premium'),
            'estado_activo'    => 'activo',
        ];

        $this->salonModel->insert($dataSalon);
        $idSalon = $this->salonModel->getInsertID();

        // 2) Paquetes (arrays desde el formulario)
        $nombres       = (array) $this->request->getPost('paquete_nombre');
        $precios       = (array) $this->request->getPost('paquete_precio');
        $descripciones = (array) $this->request->getPost('paquete_descripcion');

        foreach ($nombres as $i => $nombre) {
            $nombre = trim($nombre);
            if ($nombre === '') {
                continue;
            }

            $this->paqueteModel->insert([
                'id_salon'       => $idSalon,
                'nombre_paquete' => $nombre,
                'precio'         => isset($precios[$i]) ? (float)$precios[$i] : 0,
                'descripcion'    => $descripciones[$i] ?? null,
            ]);
        }

        $db->transComplete();

        if (!$db->transStatus()) {
            return redirect()->back()->with('error', 'Ocurrió un error al guardar el salón y sus paquetes.');
        }

        return redirect()->to('/salones')->with('msg', 'Salón y paquetes agregados correctamente');
    }

    public function edit($id)
    {
        $salon = $this->salonModel->find($id);

        if (!$salon) {
            return redirect()->to('/salones')->with('error', 'Salón no encontrado');
        }

        // paquetes del salón
        $paquetes = $this->paqueteModel
            ->where('id_salon', $id)
            ->where('deleted_at', null)
            ->orderBy('id_paquete', 'ASC')
            ->findAll();

        $data = [
            'titulo'   => 'Editar salón',
            'salon'    => $salon,
            'paquetes' => $paquetes,
        ];

        return view('layout/header', $data)
            . view('layout/sidebar')
            . view('salones/form', $data)
            . view('layout/footer');
    }

    public function update($id)
    {
        $db = Database::connect();
        $db->transStart();

        // 1) Actualizamos datos del salón
        $dataSalon = [
            'nombre'           => $this->request->getPost('nombre'),
            'descripcion'      => $this->request->getPost('descripcion'),
            'capacidad_minima' => $this->request->getPost('capacidad_minima'),
            'capacidad_maxima' => $this->request->getPost('capacidad_maxima'),
            'direccion'        => $this->request->getPost('direccion'),
            'colonia'          => $this->request->getPost('colonia'),
            'ciudad'           => $this->request->getPost('ciudad'),
            'estado_provincia' => $this->request->getPost('estado_provincia'),
            'latitud'          => $this->request->getPost('latitud'),
            'longitud'         => $this->request->getPost('longitud'),
            'imagen_url'       => $this->request->getPost('imagen_url'),
            'precio_basico'    => $this->request->getPost('precio_basico'),
            'precio_estandar'  => $this->request->getPost('precio_estandar'),
            'precio_premium'   => $this->request->getPost('precio_premium'),
        ];

        $this->salonModel->update($id, $dataSalon);

        // 2) Borramos (soft delete) los paquetes actuales del salón
        $this->paqueteModel
            ->where('id_salon', $id)
            ->delete();

        // 3) Insertamos los paquetes nuevos desde el formulario
        $nombres       = (array) $this->request->getPost('paquete_nombre');
        $precios       = (array) $this->request->getPost('paquete_precio');
        $descripciones = (array) $this->request->getPost('paquete_descripcion');

        foreach ($nombres as $i => $nombre) {
            $nombre = trim($nombre);
            if ($nombre === '') {
                continue;
            }

            $this->paqueteModel->insert([
                'id_salon'       => $id,
                'nombre_paquete' => $nombre,
                'precio'         => isset($precios[$i]) ? (float)$precios[$i] : 0,
                'descripcion'    => $descripciones[$i] ?? null,
            ]);
        }

        $db->transComplete();

        if (!$db->transStatus()) {
            return redirect()->back()->with('error', 'Error al actualizar salón y paquetes.');
        }

        return redirect()->to('/salones')->with('msg', 'Salón y paquetes actualizados correctamente');
    }

    public function delete($id)
    {
        // Soft delete
        $this->salonModel->update($id, ['deleted_at' => date('Y-m-d H:i:s')]);
        return redirect()->to('/salones')->with('msg', 'Salón eliminado');
    }

    public function detalle($id)
    {
        // Buscar salón
        $salon = $this->salonModel->find($id);

        if (!$salon || !empty($salon['deleted_at'])) {
            return redirect()->to('/salones')->with('error', 'Salón no encontrado');
        }

        // Paquetes del salón (por si quieres mostrarlos también)
        $paquetes = $this->paqueteModel
            ->where('id_salon', $id)
            ->where('deleted_at', null)
            ->orderBy('id_paquete', 'ASC')
            ->findAll();

        $data = [
            'titulo'   => 'Detalle del salón',
            'salon'    => $salon,
            'paquetes' => $paquetes,
        ];

        return view('layout/header', $data)
            . view('layout/sidebar')
            . view('salones/detalle', $data)
            . view('layout/footer');
    }

}