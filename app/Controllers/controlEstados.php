<?php

namespace App\Controllers;

class controlEstados extends Basecontroller
{
    public function vistaEstados(){
        $db = \Config\Database::connect();
        $builder = $db->table('estados');
        $builder->select('*');
        $builder->orderBy('codigo_estado','ASC');
        $datos['datos']= $builder->get();
        
        return view('vista_estados',$datos);
    } 

    public function agregarEstados(){
        $db = \Config\Database::connect();
        $builder = $db->table('estados');
        $data = [
            'codigo_Estado' => $this->request->getPost('txt_codigo'),
            'nombre' => $this->request->getPost('txt_nombre'),
        ];
        try {
            $builder->insert($data);
            return redirect()->back()->with('hecho','Estado agregado correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','Codigo de estado ya existente');
        }
    }

    public function eliminarEstados($id){
        $db = \Config\Database::connect();
        $builder = $db->table('estados');

        try {
            $builder->delete(['codigo_estado' => $id]);
            return redirect()->back()->with('hecho','Estado eliminado correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','no es posible encontrar el codigo del estado');
        }
    }

    public function editarEstados($id){
        $db = \Config\Database::connect();
        $builder = $db->table('estados');
        $builder->where('codigo_estado', $id);
        
        try {
            $builder->update([
            'nombre' => $this->request->getPost("txt_nombre_$id"),
            ]);
            return redirect()->back()->with('hecho','Estado editado correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','no es posible encontrar el codigo del estado');
        }
    }

}

?>