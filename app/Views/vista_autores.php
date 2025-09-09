<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <main>
        <div class="container">
            <h1>Autores</h1>
            <br>
            <!--MODAL-->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAgregar">
                Agregar Nuevo Autor
            </button>
            <div class="modal fade" id="modalAgregar">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5">Nuevo Autor</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="<?php echo base_url('agregarAutor');?>" method="post">
                                <label for="txt_codigo" class="form-label">Codgio del Autor</label>
                                <input type="number" name="txt_codigo" id="txt_codigo" class="form-control">
                                <label for="txt_apellido" class="form-label">Apellido</label>
                                <input type="text" name="txt_apellido" id="txt_apellido" class="form-control">
                                <label for="txt_nombre" class="form-label">Nombre</label>
                                <input type="text" name="txt_nombre" id="txt_nombre" class="form-control">
                                <label for="txt_nacionalidad" class="form-label">Nacionalidad</label>
                                <input type="text" name="txt_nacionalidad" id="txt_nacionalidad" class="form-control">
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
                        <th>Apellido</th>
                        <th>Nombre</th>
                        <th>Nacionalidad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($datos->getResult() as $autor) {
                    ?>
                    <tr>
                        <td>
                            <?php echo $autor->codigo_autor;?>
                        </td>
                        <td>
                            <?php echo $autor->apellido;?>
                        </td>
                        <td>
                            <?php echo $autor->nombre;?>
                        </td>
                        <td>
                            <?php echo $autor->nacionalidad;?>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger" id="<?php echo $autor->codigo_autor;?>"><i class="bi bi-trash-fill"></i></button>

                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalEditar<?php echo $autor->codigo_autor;?>"><i class="bi bi-pencil-square"></i></button>
                            <div class="modal fade" id="modalEditar<?php echo $autor->codigo_autor;?>">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5">Editar Autor</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="<?php echo base_url('editarAutor/').$autor->codigo_autor;?>" method="post" class="form-actu">
                                                <label for="txt_codigo_<?php echo $autor->codigo_autor;?>" class="form-label">Codgio del Autor</label>
                                                <input type="number" name="txt_codigo_<?php echo $autor->codigo_autor;?>" id="txt_codigo_<?php echo $autor->codigo_autor;?>" class="form-control" value="<?php echo $autor->codigo_autor;?>" readonly>
                                                <label for="txt_apellido_<?php echo $autor->codigo_autor;?>" class="form-label">Apellido</label>
                                                <input type="text" name="txt_apellido_<?php echo $autor->codigo_autor;?>" id="txt_apellido_<?php echo $autor->codigo_autor;?>" class="form-control" value="<?php echo $autor->apellido;?>">
                                                <label for="txt_nombre_<?php echo $autor->codigo_autor;?>" class="form-label">Nombre</label>
                                                <input type="text" name="txt_nombre_<?php echo $autor->codigo_autor;?>" id="txt_nombre_<?php echo $autor->codigo_autor;?>" class="form-control" value="<?php echo $autor->nombre;?>">
                                                <label for="txt_nacionalidad_<?php echo $autor->codigo_autor;?>" class="form-label">Nacionalidad</label>
                                                <input type="text" name="txt_nacionalidad_<?php echo $autor->codigo_autor;?>" id="txt_nacionalidad_<?php echo $autor->codigo_autor;?>" class="form-control" value="<?php echo $autor->nacionalidad;?>">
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
    <script src="<?php echo base_url('js/autores.js');?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>