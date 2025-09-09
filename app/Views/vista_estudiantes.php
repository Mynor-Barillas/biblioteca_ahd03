<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estudiantes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    <main>
        <div class="container-fluid">
            <h1>Estudiantes</h1>
            <br>
            <br>
            <!-- MODAL -->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAgregar">
                Agregar Nuevo Estudiante
            </button>
            <div class="modal fade" id="modalAgregar">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="modaltitulo1">Nuevo Estudiante</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="<?php echo base_url('agregarEstudiante');?>" method="post">
                                <label for="txt_carnet" class="form-label">Carne Alumno</label>
                                <input type="number" name="txt_carnet" id="txt_carnet" class="form-control g-3">
                                <label for="txt_nombre" class="form-label">Nombre</label>
                                <input type="text" name="txt_nombre" id="txt_nombre" class="form-control g-3">
                                <label for="txt_apellido" class="form-label">Apellido</label>
                                <input type="text" name="txt_apellido" id="txt_apellido" class="form-control g-3">
                                <label for="txt_direccion" class="form-label">Direccion</label>
                                <input type="text" name="txt_direccion" id="txt_direccion" class="form-control g-3">
                                <label for="txt_telefono" class="form-label">Telefono</label>
                                <input type="number" name="txt_telefono" id="txt_telefono" class="form-control g-3">
                                <label for="txt_email" class="form-label">Correo ELectronico</label>
                                <input type="email" name="txt_email" id="txt_email" class="form-control g-3">
                                <label for="txt_fecha" class="form-label">Fecha de Nacimiento</label>
                                <input type="date" name="txt_fecha" id="txt_fecha" class="form-control g-3">
                                <label for="txt_grado" class="form-label">Grado</label>
                                <select name="txt_grado" id="txt_grado" class="form-select g-3">
                                    <?php
                                        foreach ($datosGrados->getResult() as $grado) {
                                    ?>
                                    <option value="<?php echo $grado->codigo_grado;?>"><?php echo $grado->nombre;?></option>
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
                        <th>Carne Alumno</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Direccion</th>
                        <th>Telefono</th>
                        <th>Correo Electronico</th>
                        <th>Fecha de Nacimiento</th>
                        <th>Grado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($datosEstudiantes->getResult() as $estudiante ) {
                    ?>
                    <tr>
                        <td>
                            <?php
                                echo $estudiante->carne_alumno;
                            ?>
                        </td>
                        <td>
                            <?php
                                echo $estudiante->nombre;
                            ?>
                        </td>
                        <td>
                            <?php
                                echo $estudiante->apellido;
                            ?>
                        </td>
                        <td>
                            <?php
                                echo $estudiante->direccion;
                            ?>
                        </td>
                        <td>
                            <?php
                                echo $estudiante->telefono;
                            ?>
                        </td>
                        <td>
                            <?php
                                echo $estudiante->email;
                            ?>
                        </td>
                        <td>
                            <?php
                                echo $estudiante->fechanacimiento;
                            ?>
                        </td>
                        <td>
                            <?php
                                echo $estudiante->grado;
                            ?>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger" id="<?php echo $estudiante->carne_alumno?>"><i class="bi bi-trash-fill"></i></button>
                            <!-- Modal -->
                            <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modalEditar<?php echo $estudiante->carne_alumno?>"><i class="bi bi-pencil-square"></i></button>
                            <div class="modal fade" id="modalEditar<?php echo $estudiante->carne_alumno?>">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="modaltitulo2">Editar Alumno </h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                           <form action="<?php echo base_url('editarEstudiante/').$estudiante->carne_alumno;?>" method="post" class="form-actu">
                                                <label for="txt_carnet_<?php echo $estudiante->carne_alumno;?>" class="form-label">Carne Alumno</label>
                                                <input type="number" name="txt_carnet_<?php echo $estudiante->carne_alumno;?>" id="txt_carnet_<?php echo $estudiante->carne_alumno;?>" class="form-control g-3" value="<?php echo $estudiante->carne_alumno;?>" readonly>
                                                <label for="txt_nombre_<?php echo $estudiante->carne_alumno?>" class="form-label">Nombre</label>
                                                <input type="text" name="txt_nombre_<?php echo $estudiante->carne_alumno?>" id="txt_nombre_<?php echo $estudiante->carne_alumno?>" class="form-control g-3" value="<?php echo $estudiante->nombre;?>">
                                                <label for="txt_apellido_<?php echo $estudiante->carne_alumno?>" class="form-label">Apellido</label>
                                                <input type="text" name="txt_apellido_<?php echo $estudiante->carne_alumno?>" id="txt_apellido_<?php echo $estudiante->carne_alumno?>" class="form-control g-3" value="<?php echo $estudiante->apellido;?>">
                                                <label for="txt_direccion_<?php echo $estudiante->carne_alumno?>" class="form-label">Direccion</label>
                                                <input type="text" name="txt_direccion_<?php echo $estudiante->carne_alumno?>" id="txt_direccion_<?php echo $estudiante->carne_alumno?>" class="form-control g-3" value="<?php echo $estudiante->direccion;?>">
                                                <label for="txt_telefono_<?php echo $estudiante->carne_alumno?>" class="form-label">Telefono</label>
                                                <input type="number" name="txt_telefono_<?php echo $estudiante->carne_alumno?>" id="txt_telefono_<?php echo $estudiante->carne_alumno?>" class="form-control g-3" value="<?php echo $estudiante->telefono;?>">
                                                <label for="txt_email_<?php echo $estudiante->carne_alumno?>" class="form-label">Correo ELectronico</label>
                                                <input type="email" name="txt_email_<?php echo $estudiante->carne_alumno?>" id="txt_email_<?php echo $estudiante->carne_alumno?>" class="form-control g-3"value="<?php echo $estudiante->email?>">
                                                <label for="txt_fecha_<?php echo $estudiante->carne_alumno?>" class="form-label">Fecha de Nacimiento</label>
                                                <input type="date" name="txt_fecha_<?php echo $estudiante->carne_alumno?>" id="txt_fecha_<?php echo $estudiante->carne_alumno?>" class="form-control g-3" value="<?php echo $estudiante->fechanacimiento?>">
                                                <label for="txt_grado_<?php echo $estudiante->carne_alumno?>" class="form-label">Grado</label>
                                                <select name="txt_grado_<?php echo $estudiante->carne_alumno?>" id="txt_grado_<?php echo $estudiante->carne_alumno?>" class="form-select g-3"">
                                                    <?php
                                                        foreach ($datosGrados->getResult() as $grado) {
                                                            if ($estudiante->codigo_grado == $grado->codigo_grado) {    
                                                    ?>
                                                    <option selected value="<?php echo $grado->codigo_grado;?>"><?php echo $grado->nombre;?></option>
                                                    
                                                    <?php
                                                            }else {
                                                    ?> 
                                                    <option value="<?php echo $grado->codigo_grado;?>"><?php echo $grado->nombre;?></option>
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
        })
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
            title: 'Hubo un error inesperado',
            text: '<?php echo session()->getFlashdata('error');?>'
        })
    </script>
    <?php
        }
    ?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="<?php echo base_url('js/estudiantes.js')?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>