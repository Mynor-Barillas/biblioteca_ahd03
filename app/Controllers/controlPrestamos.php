<?php

namespace App\Controllers;

class controlPrestamos extends Basecontroller
{
    public function vistaPrestamos(){
        $db = \Config\Database::connect();
        $builder = $db->table('prestamos');
        $builder->select('prestamos.*, (concat(empleados.nombre, " ", empleados.apellido)) AS nombre_empleado');
        $builder->join('empleados','prestamos.codigo_empleado = empleados.codigo_empleado','inner');
        $datos['datosPrestamos'] = $builder->get();

        $builder2 = $db->table('empleados');
        $builder2->select('empleados.codigo_empleado, (concat(empleados.nombre, " ", empleados.apellido)) AS empleado');
        $datos['datosEmpleados'] = $builder2->get();

        return view('vista_prestamos',$datos);
    }
    public function agregarPrestamos(){

        $db = \Config\Database::connect();
        $builder = $db->table('prestamos');
        $data=[
            'numero_prestamo' => $_POST['txt_id'],
            'codigo_libro' => $_POST['txt_libro'],
            'carne_alumno' => $_POST['txt_alumno'],
            'fecha_prestamo' => $_POST['txt_prestamo'],
            'fecha_devolucion' => $_POST['txt_devolucion'],
            'codigo_empleado' => $_POST['txt_empleado'],
        ];
        
        try {
            $builder->insert($data);
            return redirect()->back()->with('hecho','Prestamo ingresado correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','codigo de prestamo ya existente');
        }

    }

    public function eliminarPrestamos($id){

        $db = \Config\Database::connect();
        $builder = $db->table('prestamos');

        try {
            $builder->delete(['numero_prestamo' => $id]);
            return redirect()->back()->with('hecho','Datos eliminados correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','no es posible encontrar el codigo de prestamo');
        }
    }

    public function editarPrestamos($id){

        $db = \Config\Database::connect();
        $builder = $db->table('prestamos');
        $builder->where('numero_prestamo', $id);
        
        try {
            $builder->update([
            'codigo_libro' => $_POST["txt_libro_$id"],
            'carne_alumno' => $_POST["txt_alumno_$id"],
            'fecha_prestamo' => $_POST["txt_prestamo_$id"],
            'fecha_devolucion' => $_POST["txt_devolucion_$id"],
            'codigo_empleado' => $_POST["txt_empleado_$id"],
            ]);
            return redirect()->back()->with('hecho','Datos editados correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','no es posible encontrar el codigo de prestamo');
        }
    }
}

?>
