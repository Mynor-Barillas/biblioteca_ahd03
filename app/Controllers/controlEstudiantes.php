<?php

namespace App\Controllers;

class controlEstudiantes extends BaseController
{
    public function vistaEstudiantes(){
        $db = \Config\Database::connect();
        $builder = $db->table('estudiantes');
        $builder->select('estudiantes.*, grados.codigo_grado, (grados.nombre) AS grado');
        $builder->join('grados','estudiantes.codigo_grado = grados.codigo_grado','inner');
        $builder->orderBy('carne_alumno','ASC');
        $datos['datosEstudiantes'] = $builder->get();

        $builder2 = $db->table('grados');
        $builder2->select('*');
        $datos['datosGrados'] = $builder2->get();

        return view('vista_estudiantes',$datos);
    }

    public function agregarEstudiantes(){
        $db = \Config\Database::connect();
        $builder = $db->table('estudiantes');
        $data = [
            'carne_alumno' => $_POST['txt_carnet'],
            'nombre' => $_POST['txt_nombre'],
            'apellido' => $_POST['txt_apellido'],
            'direccion' => $_POST['txt_direccion'],
            'telefono' => $_POST['txt_telefono'],
            'email' => $_POST['txt_email'],
            'fechanacimiento' => $_POST['txt_fecha'],
            'codigo_grado' => $_POST['txt_grado'],
        ];
        
        try {
            $builder->insert($data);
            return redirect()->back()->with('hecho','Estudiante agregado correctamente');   
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','El carne ingresado ya existe');
        }

    }

    public function eliminarEstudiantes($id){
        $db = \Config\Database::connect();
        $builder = $db->table('estudiantes');

        try {
            $builder->delete(['carne_alumno' => $id]);
            return redirect()->back()->with('hecho','Estudiante eliminado correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','No se encuentra el carne ingresado');
        }
        
    }

    public function editarEstudiantes($id){ 
        $db = \Config\Database::connect();
        $builder = $db->table('estudiantes');
        $builder->where('carne_alumno',$id);
        
        try {
            $builder->update([
            'nombre' => $_POST["txt_nombre_$id"],
            'apellido' => $_POST["txt_apellido_$id"],
            'direccion' => $_POST["txt_direccion_$id"],
            'telefono' => $_POST["txt_telefono_$id"],
            'email' => $_POST["txt_email_$id"],
            'fechanacimiento' => $_POST["txt_fecha_$id"],
            'codigo_grado' => $_POST["txt_grado_$id"],
            ]);
            return redirect()->back()->with('hecho','Registro editado correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','No se encuentra el carne ingresado');
        }
        
    }

}


?>

