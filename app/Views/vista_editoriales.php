<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editoriales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <main>
        <div class="container">
            <h1>Editoriales</h1>
            <br>
            <!--MODAL-->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAgregar">
                Agregar Nueva Editorial
            </button>
            <div class="modal fade" id="modalAgregar">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5">Nueva Editorial</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="<?php echo base_url('agregarEditorial');?>" method="post">
                                <label for="txt_codigo" class="form-label">Codgio de la Editorial</label>
                                <input type="number" name="txt_codigo" id="txt_codigo" class="form-control">
                                <label for="txt_nombre" class="form-label">Nombre</label>
                                <input type="text" name="txt_nombre" id="txt_nombre" class="form-control">
                                <label for="txt_direccion" class="form-label">Direccion</label>
                                <input type="text" name="txt_direccion" id="txt_direccion" class="form-control">
                                <label for="txt_telefono" class="form-label">Telefono</label>
                                <input type="number" name="txt_telefono" id="txt_telefono" class="form-control">
                                <label for="txt_correo" class="form-label">Correo Electronico</label>
                                <input type="email" name="txt_correo" id="txt_correo" class="form-control">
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
                        <th>Direccion</th>
                        <th>Telefono</th>
                        <th>Correo Electronico</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($datos->getResult() as $editorial) {
                    ?>
                    <tr>
                        <td>
                            <?php echo $editorial->codigo_editorial;?>
                        </td>
                        <td>
                            <?php echo $editorial->nombre;?>
                        </td>
                        <td>
                            <?php echo $editorial->direccion;?>
                        </td>
                        <td>
                            <?php echo $editorial->telefono;?>
                        </td>
                        
                        <td>
                            <?php echo $editorial->email;?>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger" id="<?php echo $editorial->codigo_editorial;?>"><i class="bi bi-trash-fill"></i></button>

                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalEditar<?php echo $editorial->codigo_editorial;?>"><i class="bi bi-pencil-square"></i></button>
                            <div class="modal fade" id="modalEditar<?php echo $editorial->codigo_editorial;?>">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5">Editar editorial</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="<?php echo base_url('editarEditorial/').$editorial->codigo_editorial;?>" method="post" class="form-actu">
                                                <label for="txt_codigo_<?php echo $editorial->codigo_editorial;?>" class="form-label">Codgio de la Editorial</label>
                                                <input type="number" name="txt_codigo_<?php echo $editorial->codigo_editorial;?>" id="txt_codigo_<?php echo $editorial->codigo_editorial;?>" class="form-control" value="<?php echo $editorial->codigo_editorial;?>" readonly>
                                                <label for="txt_nombre_<?php echo $editorial->codigo_editorial;?>" class="form-label">Nombre</label>
                                                <input type="text" name="txt_nombre_<?php echo $editorial->codigo_editorial;?>" id="txt_nombre_<?php echo $editorial->codigo_editorial;?>" class="form-control" value="<?php echo $editorial->nombre;?>">
                                                <label for="txt_direccion_<?php echo $editorial->codigo_editorial;?>" class="form-label">Direccion</label>
                                                <input type="text" name="txt_direccion_<?php echo $editorial->codigo_editorial;?>" id="txt_direccion_<?php echo $editorial->codigo_editorial;?>" class="form-control" value="<?php echo $editorial->direccion;?>">
                                                <label for="txt_telefono_<?php echo $editorial->codigo_editorial;?>" class="form-label">Telefono</label>
                                                <input type="number" name="txt_telefono_<?php echo $editorial->codigo_editorial;?>" id="txt_telefono_<?php echo $editorial->codigo_editorial;?>" class="form-control" value="<?php echo $editorial->telefono;?>">
                                                <label for="txt_correo_<?php echo $editorial->codigo_editorial;?>" class="form-label">Correo Electronico</label>
                                                <input type="email" name="txt_correo_<?php echo $editorial->codigo_editorial;?>" id="txt_correo_<?php echo $editorial->codigo_editorial;?>" class="form-control" value="<?php echo $editorial->email;?>">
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
    <script src="<?php echo base_url('js/editoriales.js');?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>