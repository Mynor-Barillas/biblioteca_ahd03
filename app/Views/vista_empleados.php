<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empleados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <main>
        <div class="container">
            <h1>Empleados</h1>
            <br>
            <!--MODAL-->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAgregar">
                Agregar Nuevo Empleado
            </button>
            <div class="modal fade" id="modalAgregar">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5">Nuevo Empleado</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="<?php echo base_url('agregarEmpleado');?>" method="post">
                                <label for="txt_id" class="form-label">Codgio del Empleado</label>
                                <input type="number" name="txt_id" id="txt_id" class="form-control">
                                <label for="txt_nombre" class="form-label">Nombre</label>
                                <input type="text" name="txt_nombre" id="txt_nombre" class="form-control">
                                <label for="txt_apellido" class="form-label">Apellido</label>
                                <input type="text" name="txt_apellido" id="txt_apellido" class="form-control">
                                <label for="txt_direccion" class="form-label">Direccion</label>
                                <input type="text" name="txt_direccion" id="txt_direccion" class="form-control">
                                <label for="txt_correo" class="form-label">Correo Electronico</label>
                                <input type="email" name="txt_correo" id="txt_correo" class="form-control">
                                <label for="txt_password" class="form-label">Contraseña</label>
                                <input type="password" name="txt_password" id="txt_password" class="form-control">
                                <label for="txt_usuario" class="form-label">Tipo Usuario</label>
                                <select name="txt_usuario" id="txt_usuario" class="form-select">
                                    <?php
                                        foreach ($datosUsuarios->getResult() as $usuario) {
                                    ?>
                                    <option value="<?php echo $usuario->tipo_usuario_id;?>"><?php echo $usuario->nombre_tipo?></option>
                                    <?php
                                        }                                    
                                    ?>
                                </select>
                                <br>
                                <button type="submit" class="btn btn-primary">Agregar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <a href="<?php echo base_url();?>" class="btn btn-primary">INICIO</a>
            <br>
            <br>
            <table class="table table-bordered border-dark">
                <thead>
                    <tr>
                        <th>Codigo del Empleado</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Direccion</th>
                        <th>Correo Electronico</th>
                        <th>Contraseña</th>
                        <th>Tipo de Usuario</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($datosEmpleados->getResult() as $empleado) {
                    ?>
                    <tr>
                        <td>
                            <?php echo $empleado->codigo_empleado;?>
                        </td>
                        <td>
                            <?php echo $empleado->nombre;?>
                        </td>
                        <td>
                            <?php echo $empleado->apellido;?>
                        </td>
                        <td>
                            <?php echo $empleado->direccion;?>
                        </td>
                        <td>
                            <?php echo $empleado->email;?>
                        </td>
                        <td>
                            <?php echo $empleado->password;?>
                        </td>
                        <td>
                            <?php echo $empleado->nombre_usuario;?>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger" id="<?php echo $empleado->codigo_empleado;?>"><i class="bi bi-trash-fill"></i></button>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalEditar<?php echo $empleado->codigo_empleado;?>"><i class="bi bi-pencil-square"></i></button>
                            <div class="modal fade" id="modalEditar<?php echo $empleado->codigo_empleado;?>">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5">Editar Empleado</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="<?php echo base_url('editarEmpleado/').$empleado->codigo_empleado;?>" method="post" class="form-actu">
                                                <label for="txt_id_<?php echo $empleado->codigo_empleado;?>" class="form-label">Codgio del Empleado</label>
                                                <input type="number" name="txt_id_<?php echo $empleado->codigo_empleado;?>" id="txt_id_<?php echo $empleado->codigo_empleado;?>" class="form-control" value="<?php echo $empleado->codigo_empleado;?>">
                                                <label for="txt_nombre_<?php echo $empleado->codigo_empleado;?>" class="form-label">Nombre</label>
                                                <input type="text" name="txt_nombre_<?php echo $empleado->codigo_empleado;?>" id="txt_nombre_<?php echo $empleado->codigo_empleado;?>" class="form-control" value="<?php echo $empleado->nombre;?>">
                                                <label for="txt_apellido_<?php echo $empleado->codigo_empleado;?>" class="form-label">Apellido</label>
                                                <input type="text" name="txt_apellido_<?php echo $empleado->codigo_empleado;?>" id="txt_apellido_<?php echo $empleado->codigo_empleado;?>" class="form-control" value="<?php echo $empleado->apellido;?>">
                                                <label for="txt_direccion_<?php echo $empleado->codigo_empleado;?>" class="form-label">Direccion</label>
                                                <input type="text" name="txt_direccion_<?php echo $empleado->codigo_empleado;?>" id="txt_direccion_<?php echo $empleado->codigo_empleado;?>" class="form-control" value="<?php echo $empleado->direccion;?>">
                                                <label for="txt_correo_<?php echo $empleado->codigo_empleado;?>" class="form-label">Correo Electronico</label>
                                                <input type="email" name="txt_correo_<?php echo $empleado->codigo_empleado;?>" id="txt_correo_<?php echo $empleado->codigo_empleado;?>" class="form-control" value="<?php echo $empleado->email;?>">
                                                <label for="txt_password_<?php echo $empleado->codigo_empleado;?>" class="form-label">Contraseña</label>
                                                <input type="password" name="txt_password_<?php echo $empleado->codigo_empleado;?>" id="txt_password_<?php echo $empleado->codigo_empleado;?>" class="form-control" value="<?php echo $empleado->password;?>">
                                                <label for="txt_usuario_<?php echo $empleado->codigo_empleado;?>" class="form-label">Tipo Usuario</label>
                                                <select name="txt_usuario_<?php echo $empleado->codigo_empleado;?>" id="txt_usuario_<?php echo $empleado->codigo_empleado;?>" class="form-select">
                                                    <?php
                                                        foreach ($datosUsuarios->getResult() as $usuario) {
                                                            if ($empleado->tipo_usuario == $usuario->tipo_usuario_id) {
                                                    ?>
                                                    <option selected value="<?php echo $usuario->tipo_usuario_id;?>"><?php echo $usuario->nombre_tipo?></option>
                                                    <?php
                                                            } else {
                                                    ?>
                                                    <option value="<?php echo $usuario->tipo_usuario_id;?>"><?php echo $usuario->nombre_tipo?></option>
                                                    <?php
                                                            }
                                                        }                                    
                                                    ?>
                                                </select>
                                                <br>
                                                <button type="submit" class="btn btn-primary">Agregar</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
    <?php
        if (session()->getFlashdata('hecho')) {
    ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'COMPLETADO',
            text: '<?php echo session()->getFlashdata('hecho');?>'
        });
    </script>
    <?php
        }
    ?>

    <?php
        if (session()->getFlashdata('error')) {
    ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'COMPLETADO',
            text: '<?php echo session()->getFlashdata('error');?>'
        });
    </script>
    <?php
        }
    ?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="<?php echo base_url('js/empleados.js');?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>