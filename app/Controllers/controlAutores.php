<?php

namespace App\Controllers;

class controlAutores extends Basecontroller
{
    public function vistaAutores(){
        $db = \Config\Database::connect();
        $builder = $db->table('autores');
        $builder->select('*');
        $datos['datos']= $builder->get();
        $builder->orderBy('codigo_autor','ASC');
        
        return view('vista_autores',$datos);
    } 

    public function agregarAutores(){
        $db = \Config\Database::connect();
        $builder = $db->table('autores');
        $data = [
            'codigo_autor' => $this->request->getPost('txt_codigo'),
            'apellido' => $this->request->getPost('txt_apellido'),
            'nombre' => $this->request->getPost('txt_nombre'),
            'nacionalidad' => $this->request->getPost('txt_nacionalidad'),
        ];
        try {
            $builder->insert($data);
            return redirect()->back()->with('hecho','Autor agregado correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','Codigo de autor ya existente');
        }
    }

    public function eliminarAutores($id){
        $db = \Config\Database::connect();
        $builder = $db->table('autores');
        
        try {
            $builder->delete(['codigo_autor' => $id]);
            return redirect()->back()->with('hecho','Autor eliminado correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','no es posible encontrar el codigo del autor');
        }
    }

    public function editarAutores($id){
        $db = \Config\Database::connect();
        $builder = $db->table('autores');
        $builder->where('codigo_autor', $id);
                
        try {
            $builder->update([
            'apellido' => $this->request->getPost("txt_apellido_$id"),
            'nombre' => $this->request->getPost("txt_nombre_$id"),
            'nacionalidad' => $this->request->getPost("txt_nacionalidad_$id"),
            ]);
            return redirect()->back()->with('hecho','Autor editado correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','no es posible encontrar el codigo del autor');
        }
    }

}

?>