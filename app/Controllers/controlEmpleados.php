<?php

namespace App\Controllers;

class controlEmpleados extends Basecontroller
{
    public function vistaEmpleados(){
        $db = \Config\Database::connect();
        $builder = $db->table('empleados');
        $builder->select('empleados.*, (tipos_usuarios.nombre_tipo) AS nombre_usuario');
        $builder->join('tipos_usuarios','empleados.tipo_usuario = tipos_usuarios.tipo_usuario_id','inner');
        $builder->orderBy('codigo_empleado','ASC');
        $datos['datosEmpleados']= $builder->get();

        $builder2 = $db->table('tipos_usuarios');
        $builder2->select('*');
        $datos['datosUsuarios'] = $builder2->get();

        
        return view('vista_empleados',$datos);
    } 

    public function agregarEmpleados(){
        $db = \Config\Database::connect();
        $builder = $db->table('empleados');
        $data = [
            'codigo_empleado' => $this->request->getPost('txt_id'),
            'nombre' => $this->request->getPost('txt_nombre'),
            'apellido' => $this->request->getPost('txt_apellido'),
            'direccion' => $this->request->getPost('txt_direccion'),
            'email' => $this->request->getPost('txt_correo'),
            'password' => $this->request->getPost('txt_password'),
            'tipo_usuario' => $this->request->getPost('txt_usuario'),
        ];
        try {
            $builder->insert($data);
            return redirect()->back()->with('hecho','Empleado agregado correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','Codigo de empleado ya existente');
        }
    }

    public function eliminarEmpleados($id){
        $db = \Config\Database::connect();
        $builder = $db->table('empleados');
        try {
            $builder->delete(['codigo_empleado' => $id]);
            return redirect()->back()->with('hecho','Empleado eliminado correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','no es posible encontrar el codigo del empleado');
        }
    }

    public function editarEmpleados($id){
        $db = \Config\Database::connect();
        $builder = $db->table('empleados');
        $builder->where('codigo_empleado', $id);
        
        
        try {
            $builder->update([
            'nombre' => $this->request->getPost("txt_nombre_$id"),
            'apellido' => $this->request->getPost("txt_apellido_$id"),
            'direccion' => $this->request->getPost("txt_direccion_$id"),
            'email' => $this->request->getPost("txt_correo_$id"),
            'password' => $this->request->getPost("txt_password_$id"),
            'tipo_usuario' => $this->request->getPost("txt_usuario_$id"),
            ]);
            return redirect()->back()->with('hecho','Empleado editado correctamente');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error','no es posible encontrar el codigo del empleado');
        }
    }

}

?>