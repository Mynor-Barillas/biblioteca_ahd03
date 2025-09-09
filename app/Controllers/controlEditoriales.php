<?php

namespace App\Controllers;

class controlEditoriales extends Basecontroller
{
    public function vistaEditoriales(){
        $db = \Config\Database::connect();
        $builder = $db->table('editoriales');
        $builder->select('*');
        $datos['datos']= $builder->get();
        $builder->orderBy('codigo_editorial','ASC');
        
        return view('vista_editoriales',$datos);
    } 

    public function agregarEditoriales(){
        $db = \Config\Database::connect();
        $builder = $db->table('editoriales');
        $data = [
            'codigo_editorial' => $this->request->getPost('txt_codigo'),
            'nombre' => $this->request->getPost('txt_nombre'),
            'direccion' => $this->request->getPost('txt_direccion'),
            'telefono' => $this->request->getPost('txt_telefono'),
            'email' => $this->request->getPost('txt_correo'),
        ];
        try {
            $builder->insert($data);
            return redirect()->back()->with('hecho','Editorial agregado correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','Codigo de editorial ya existente');
        }
    }

    public function eliminarEditoriales($id){
        $db = \Config\Database::connect();
        $builder = $db->table('editoriales');

        try {
            $builder->delete(['codigo_editorial' => $id]);
            return redirect()->back()->with('hecho','Editorial eliminada correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','no es posible encontrar el codigo de la editorial');
        }
    }

    public function editarEditoriales($id){
        $db = \Config\Database::connect();
        $builder = $db->table('editoriales');
        $builder->where('codigo_editorial', $id);
                
        try {
            $builder->update([
            'nombre' => $this->request->getPost("txt_nombre_$id"),
            'direccion' => $this->request->getPost("txt_direccion_$id"),
            'telefono' => $this->request->getPost("txt_telefono_$id"),
            'email' => $this->request->getPost("txt_correo_$id"),
            ]);
            return redirect()->back()->with('hecho','Editorial editada correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','no es posible encontrar el codigo de la editorial');
        }
    }

}

?>