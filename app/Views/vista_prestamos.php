<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prestamos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.3/css/dataTables.dataTables.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    <main>
        <div class="container">
            <h1>Prestamos</h1>
            <br>
            <!--MODAL-->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAgregar">
                Agregar Nuevo Prestamo
            </button>
            <div class="modal fade" id="modalAgregar">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="modalTitulo1">Nuevo Prestamo</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="<?php echo base_url('agregarPrestamo');?>" method="post">
                                <label for="txt_id" class="form-label">ID del Prestamo</label>
                                <input type="number" name="txt_id" id="txt_id" class="form-control">
                                <label for="txt_libro" class="form-label">Codigo del libro</label>
                                <input type="number" name="txt_libro" id="txt_libro" class="form-control">
                                <label for="txt_alumno" class="form-label">Carne del Alumno</label>
                                <input type="number" name="txt_alumno" id="txt_alumno" class="form-control">
                                <label for="txt_prestamo" class="form-label">Fecha del Prestamo</label>
                                <input type="date" name="txt_prestamo" id="txt_prestamo" class="form-control">
                                <label for="txt_devolucion" class="form-label">Fecha de la Devolucion</label>
                                <input type="date" name="txt_devolucion" id="txt_devolucion" class="form-control">
                                <br>
                                <label for="txt_empleado" class="form-label">Empleado</label>
                                <select name="txt_empleado" id="txt_empleado" class="form-select">
                                    <?php
                                        foreach ($datosEmpleados->getResult() as $empleado) {
                                    ?>
                                    <option value="<?php echo $empleado->codigo_empleado;?>"><?php echo $empleado->empleado;?></option>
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
            <table class="display table table-bordered border-dark " id="myTable">
                <thead>
                    <tr>
                        <th>ID Prestamo</th>
                        <th>Codigo del libro</th>
                        <th>Carne del Alumno</th>
                        <th>Fecha del Prestamo</th>
                        <th>Fecha de la Devolucion</th>
                        <th>Empleado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($datosPrestamos->getResult() as $prestamo) {
                    ?>
                    <tr>
                        <td>
                            <?php
                                echo $prestamo->numero_prestamo;
                            ?>
                        </td>
                        <td>
                            <?php
                                echo $prestamo->codigo_libro;
                            ?>
                        </td>
                        <td>
                            <?php
                                echo $prestamo->carne_alumno;
                            ?>
                        </td>
                        <td>
                            <?php
                                echo $prestamo->fecha_prestamo;
                            ?>
                        </td>
                        <td>
                            <?php
                                echo $prestamo->fecha_devolucion;
                            ?>
                        </td>
                        <td>
                            <?php
                                echo $prestamo->nombre_empleado;
                            ?>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger" id="<?php echo $prestamo->numero_prestamo;?>"><i class="bi bi-trash-fill"></i></button>

                            <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modalEditar<?php echo $prestamo->numero_prestamo;?>"><i class="bi bi-pencil-square"></i></button>
                            <div class="modal fade" id="modalEditar<?php echo $prestamo->numero_prestamo;?>">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="titulo_<?php echo $prestamo->numero_prestamo;?>">EDITAR PRESTAMO</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="<?php echo base_url('editarPrestamo/').$prestamo->numero_prestamo;?>" method="post" class="form-actu">
                                                <label for="txt_id_<?php echo $prestamo->numero_prestamo?>" class="form-label">ID del Prestamo</label>
                                                <input type="number" name="txt_id_<?php echo $prestamo->numero_prestamo?>" id="txt_id_<?php echo $prestamo->numero_prestamo?>" class="form-control" value="<?php echo $prestamo->numero_prestamo;?>" readonly>
                                                <label for="txt_libro_<?php echo $prestamo->numero_prestamo?>" class="form-label">Codigo del libro</label>
                                                <input type="number" name="txt_libro_<?php echo $prestamo->numero_prestamo?>" id="txt_libro_<?php echo $prestamo->numero_prestamo?>" class="form-control" value="<?php echo $prestamo->codigo_libro;?>">
                                                <label for="txt_alumno_<?php echo $prestamo->numero_prestamo?>" class="form-label">Carne del Alumno</label>
                                                <input type="number" name="txt_alumno_<?php echo $prestamo->numero_prestamo?>" id="txt_alumno_<?php echo $prestamo->numero_prestamo?>" class="form-control" value="<?php echo $prestamo->carne_alumno;?>">
                                                <label for="txt_prestamo_<?php echo $prestamo->numero_prestamo?>" class="form-label">Fecha del Prestamo</label>
                                                <input type="date" name="txt_prestamo_<?php echo $prestamo->numero_prestamo?>" id="txt_prestamo_<?php echo $prestamo->numero_prestamo?>" class="form-control" value="<?php echo $prestamo->fecha_prestamo;?>">
                                                <label for="txt_devolucion_<?php echo $prestamo->numero_prestamo?>" class="form-label">Fecha de la Devolucion</label>
                                                <input type="date" name="txt_devolucion_<?php echo $prestamo->numero_prestamo?>" id="txt_devolucion_<?php echo $prestamo->numero_prestamo?>" class="form-control" value="<?php echo $prestamo->fecha_devolucion;?>">
                                                <br>
                                                <label for="txt_empleado_<?php echo $prestamo->numero_prestamo?>" class="form-label">Empleado</label>
                                                <select name="txt_empleado_<?php echo $prestamo->numero_prestamo?>" id="txt_empleado_<?php echo $prestamo->numero_prestamo?>" class="form-select">
                                                    <?php
                                                        foreach ($datosEmpleados->getResult() as $empleado ) {
                                                            if ($prestamo->codigo_empleado == $empleado->codigo_empleado) {
                                                    ?>
                                                    <option selected value="<?php echo $empleado->codigo_empleado;?>"><?php echo $empleado->empleado?></option>
                                                    <?php
                                                            }else{
                                                    ?>
                                                    <option value="<?php echo $empleado->codigo_empleado;?>"><?php echo $empleado->empleado?></option>
                                                    <?php
                                                            }
                                                        }
                                                    ?>
                                                </select>
                                                <br>
                                                <button type="submit" class="btn btn-primary">Editar</button>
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
            title: 'hubo un error inesperado',
            text: '<?php echo session()->getFlashdata('error');?>'
        })
    </script>
    <?php
        }
    ?>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="<?php echo base_url('js/prestamos.js');?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script src="<?php echo base_url('js/datatable.js');?>"></script>
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.js"></script>
</body>
</html>