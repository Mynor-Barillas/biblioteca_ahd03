<?php

namespace App\Controllers;

class controlLibros extends Basecontroller
{
    public function vistaLibros(){
        $db = \Config\Database::connect();
        $builder = $db->table('libros');
        $builder->select('libros.*, editoriales.codigo_editorial, (editoriales.nombre) AS nombre_editorial, estados.codigo_estado, (estados.nombre) AS nombre_estado');
        $builder->join('editoriales','libros.codigo_editorial = editoriales.codigo_editorial','inner');
        $builder->join('estados','libros.estado = estados.codigo_estado','inner');
        $builder->orderBy('codigo_libro','ASC');
        $datos['datosLibros']= $builder->get();

        $builder2 = $db->table('editoriales');
        $builder2->select('*');
        $datos['datosEditoriales'] = $builder2->get();

        $builder3 = $db->table('estados');
        $builder3->select('*');
        $datos['datosEstados'] = $builder3->get();

        
        return view('vista_libros',$datos);
    } 

    public function agregarLibros(){
        $db = \Config\Database::connect();
        $builder = $db->table('libros');
        $data = [
            'codigo_libro' => $_POST['txt_libro'],
            'codigo_autor' => $_POST['txt_autor'],
            'codigo_editorial' => $_POST['txt_editorial'],
            'titulo' => $_POST['txt_titulo'],
            'numero_paginas' => $_POST['txt_paginas'],
            'tamanio' => $_POST['txt_tamanio'],
            'precio' => $_POST['txt_precio'],
            'estado' => $_POST['txt_estado'],
            'edicion' => $_POST['txt_edicion'],
        ];
        try {
            $builder->insert($data);
            return redirect()->back()->with('hecho','Libro agregado correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','Codigo de libro ya existente');
        }
        
    }

    public function eliminarLibros($id){
        $db = \Config\Database::connect();
        $builder = $db->table('libros');

        try {
            $builder->delete(['codigo_libro' => $id]);
            return redirect()->back()->with('hecho','Libro eliminado correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','no es posible encontrar el codigo del libro');
        }
    }

    public function editarLibros($id){
        $db = \Config\Database::connect();
        $builder = $db->table('libros');
        $builder->where('codigo_libro', $id);
        
        try {
            $builder->update([
            'codigo_autor' => $_POST["txt_autor_$id"],
            'codigo_editorial' => $_POST["txt_editorial_$id"],
            'titulo' => $_POST["txt_titulo_$id"],
            'numero_paginas' => $_POST["txt_paginas_$id"],
            'tamanio' => $_POST["txt_tamanio_$id"],
            'precio' => $_POST["txt_precio_$id"],
            'estado' => $_POST["txt_estado_$id"],
            'edicion' => $_POST["txt_edicion_$id"],
            ]);
            return redirect()->back()->with('hecho','Libro editado correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','no es posible encontrar el codigo del libro');
        }
    }

}

?>