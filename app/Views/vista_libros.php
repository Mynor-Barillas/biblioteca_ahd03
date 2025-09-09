<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Libros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.3/css/dataTables.dataTables.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <main>
        <div class="container-fluid">
            <h1>Libros</h1>
            <br>
            <!--MODAL-->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAgregar">
                Agregar Nuevo Libro
            </button>
            <div class="modal fade" id="modalAgregar">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5">Nuevo Libro</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="<?php echo base_url('agregarLibro');?>" method="post">
                                <label for="txt_libro" class="form-label">Codigo del Libro</label>
                                <input type="number" name="txt_libro" id="txt_libro" class="form-control">
                                <br>
                                <label for="txt_autor" class="form-label">Codigo del Autor</label>
                                <input type="number" name="txt_autor" id="txt_autor" class="form-control">
                                <br>
                                <label for="txt_editorial" class="form-label">Editorial</label>
                                <select name="txt_editorial" id="txt_editorial" class="form-select">
                                    <?php
                                        foreach ($datosEditoriales->getResult() as $editorial) {
                                    ?>
                                    <option value="<?php echo $editorial->codigo_editorial;?>"><?php echo $editorial->nombre;?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                                <br>
                                <label for="txt_titulo" class="form-label">Titulo</label>
                                <input type="text" name="txt_titulo" id="txt_titulo" class="form-control">
                                <br>
                                <label for="txt_paginas" class="form-label">Numero de Páginas</label>
                                <input type="number" name="txt_paginas" id="txt_paginas" class="form-control">
                                <br>
                                <label for="txt_tamanio" class="form-label">Tamaño</label>
                                <input type="text" name="txt_tamanio" id="txt_tamanio" class="form-control">
                                <br>
                                <label for="txt_precio" class="form-label">Precio</label>
                                <input type="number" name="txt_precio" id="txt_precio" class="form-control">
                                <br>
                                <label for="txt_estado" class="form-label">Estado</label>
                                <select name="txt_estado" id="txt_estado" class="form-select">
                                    <?php
                                        foreach ($datosEstados->getResult() as $estado) {
                                    ?>
                                    <option value="<?php echo $estado->codigo_estado;?>"><?php echo $estado->nombre;?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                                <br>
                                <label for="txt_edicion" class="form-label">Edicion</label>
                                <input type="number" name="txt_edicion" id="txt_edicion" class="form-control">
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
            <table class="display table table-bordered border-dark " id="myTable2">
                <thead>
                    <tr>
                        <th>Codigo del Libro</th>
                        <th>Codigo del Autor</th>
                        <th>Editorial</th>
                        <th>Titulo</th>
                        <th>Numero de Páginas</th>
                        <th>Tamaño</th>
                        <th>Precio</th>
                        <th>Estado</th>
                        <th>Edicion</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($datosLibros->getResult() as $libro) {
                    ?>
                    <tr>
                        <td>
                            <?php echo $libro->codigo_libro;?>
                        </td>
                        <td>
                            <?php echo $libro->codigo_autor;?>
                        </td>
                        <td>
                            <?php echo $libro->nombre_editorial;?>
                        </td>
                        <td>
                            <?php echo $libro->titulo;?>
                        </td>
                        <td>
                            <?php echo $libro->numero_paginas;?>
                        </td>
                        <td>
                            <?php echo $libro->tamanio;?>
                        </td>
                        <td>
                            <?php echo $libro->precio;?>
                        </td>
                        <td>
                            <?php echo $libro->nombre_estado;?>
                        </td>
                        <td>
                            <?php echo $libro->edicion;?>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger" id="<?php echo $libro->codigo_libro?>"><i class="bi bi-trash-fill"></i></button>

                            <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modalEditar<?php echo $libro->codigo_libro;?>"><i class="bi bi-pencil-square"></i></button>
                            <div class="modal fade" id="modalEditar<?php echo $libro->codigo_libro?>">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5">Editar Libro</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="<?php echo base_url('editarLibro/').$libro->codigo_libro;?>" method="post" class="form-actu">
                                                <label for="txt_libro_<?php echo $libro->codigo_libro;?>" class="form-label">Codigo del Libro</label>
                                                <input type="number" name="txt_libro_<?php echo $libro->codigo_libro;?>" id="txt_libro_<?php echo $libro->codigo_libro;?>" class="form-control" value="<?php echo $libro->codigo_libro;?>">
                                                <br>
                                                <label for="txt_autor_<?php echo $libro->codigo_libro;?>" class="form-label">Codigo del Autor</label>
                                                <input type="number" name="txt_autor_<?php echo $libro->codigo_libro;?>" id="txt_autor_<?php echo $libro->codigo_libro;?>" class="form-control" value="<?php echo $libro->codigo_autor;?>">
                                                <br>
                                                <label for="txt_editorial_<?php echo $libro->codigo_libro;?>" class="form-label">Editorial</label>
                                                <select name="txt_editorial_<?php echo $libro->codigo_libro;?>" id="txt_editorial_<?php echo $libro->codigo_libro;?>" class="form-select">
                                                    <?php
                                                        foreach ($datosEditoriales->getResult() as $editorial) {
                                                            if ($libro->codigo_editorial == $editorial->codigo_editorial) {
                                                    ?>
                                                    <option selected value="<?php echo $editorial->codigo_editorial;?>"><?php echo $editorial->nombre;?></option>
                                                    <?php
                                                            }else {
                                                    ?>
                                                    <option value="<?php echo $editorial->codigo_editorial;?>"><?php echo $editorial->nombre;?></option>
                                                    <?php
                                                            }
                                                        }
                                                    ?>
                                                </select>
                                                <br>
                                                <label for="txt_titulo_<?php echo $libro->codigo_libro;?>" class="form-label">Titulo</label>
                                                <input type="text" name="txt_titulo_<?php echo $libro->codigo_libro;?>" id="txt_titulo_<?php echo $libro->codigo_libro;?>" class="form-control" value="<?php echo $libro->titulo;?>">
                                                <br>
                                                <label for="txt_paginas_<?php echo $libro->codigo_libro;?>" class="form-label">Numero de Páginas</label>
                                                <input type="number" name="txt_paginas_<?php echo $libro->codigo_libro;?>" id="txt_paginas_<?php echo $libro->codigo_libro;?>" class="form-control" value="<?php echo $libro->numero_paginas;?>">
                                                <br>
                                                <label for="txt_tamanio_<?php echo $libro->codigo_libro;?>" class="form-label">Tamaño</label>
                                                <input type="text" name="txt_tamanio_<?php echo $libro->codigo_libro;?>" id="txt_tamanio_<?php echo $libro->codigo_libro;?>" class="form-control" value="<?php echo $libro->tamanio;?>">
                                                <br>
                                                <label for="txt_precio_<?php echo $libro->codigo_libro;?>" class="form-label">Precio</label>
                                                <input type="number" name="txt_precio_<?php echo $libro->codigo_libro;?>" id="txt_precio_<?php echo $libro->codigo_libro;?>" class="form-control" value="<?php echo $libro->precio;?>">
                                                <br>
                                                <label for="txt_estado_<?php echo $libro->codigo_libro;?>" class="form-label">Estado</label>
                                                <select name="txt_estado_<?php echo $libro->codigo_libro;?>" id="txt_estado_<?php echo $libro->codigo_libro;?>" class="form-select">
                                                    <?php
                                                        foreach ($datosEstados->getResult() as $estado) {
                                                            if ($libro->estado == $estado->codigo_estado) {
                                                    ?>
                                                    <option selected value="<?php echo $estado->codigo_estado;?>"><?php echo $estado->nombre;?></option>
                                                    <?php
                                                            }else {
                                                    ?>
                                                    <option value="<?php echo $estado->codigo_estado;?>"><?php echo $estado->nombre;?></option>
                                                    <?php
                                                            }
                                                        }
                                                    ?>
                                                </select>
                                                <br>
                                                <label for="txt_edicion_<?php echo $libro->codigo_libro;?>" class="form-label">Edicion</label>
                                                <input type="number" name="txt_edicion_<?php echo $libro->codigo_libro;?>" id="txt_edicion_<?php echo $libro->codigo_libro;?>" class="form-control" value="<?php echo $libro->edicion;?>">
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
    <script src="<?php echo base_url('js/libros.js');?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script src="<?php echo base_url('js/datatable.js');?>"></script>
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.js"></script>
</body>
</html>