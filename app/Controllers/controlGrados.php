<?php

namespace App\Controllers;

class controlGrados extends BaseController
{
    public function vistaGrados()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('grados');
        $builder->select();
        $builder->orderBy('codigo_grado','ASC');
        $datos['datos'] = $builder->get();
        return view('vista_grados', $datos);
    }

    public function agregarGrados()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('grados');
        $data = [
            'codigo_grado' => $_POST['txt_codigo'],
            'nombre' => $_POST['txt_nombre'],
        ];
        try {
            $builder->insert($data);
            return redirect()->back()->with('hecho','Grado Agregado');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','El codigo de grado ya existe');
        }
    }

    public function eliminarGrados($id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('grados');
        try {
            $builder->delete(['codigo_grado' => $id]);
            return redirect()->back()->with('hecho','Datos eliminados correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','No se encuentra el registro seleccionado');
        }
    }

    public function actualizarGrados($id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('grados');
        $codigo = $this->request->getPost("txt_codigo_$id");
        $nombre = $this->request->getPost("txt_nombre_$id");
        $builder->where('codigo_grado', $id);
        
        try {
            $builder->update([
            'nombre' => $nombre
            ]);
            return redirect()->back()->with('hecho','Datos actualizados correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','No se encuentra el registro seleccionado');
        }
    }

}
