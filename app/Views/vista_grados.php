<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INICIO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <header>
        <br>
        <div class="offset-3">
            <h1 class="">GRADOS</h1>
        </div>
        <br>
    </header>
    <main>
        <div class="container">
            
            <!--Boton para el modal-->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalinsert">
                AGREGAR NUEVO GRADO
            </button>

            <a href="<?php echo base_url();?>" class="btn btn-primary">INICIO</a>

            <!-- Logica del modal -->
            <div class="modal fade" id="modalinsert">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="modal1titulo">Nuevo Grado</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="<?php echo base_url('agregarGrado');?>" method="post">
                                <label for="txt_codigo" class="form-label">Codigo del Grado</label>
                                <input class="form-control" type="number" name="txt_codigo" id="txt_codigo">
                                <br>
                                <label for="txt_nombre" class="form-label">Nombre del Grado</label>
                                <input class="form-control" type="text" name="txt_nombre" id="txt_nombre">
                                <br>
                                <input type="submit" value="AGREGAR" class="btn btn-primary">
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <br>
            <br>

            <table class="table table-bordered border-dark">
                <thead>
                    <tr>
                        <th>Codigo del Grado</th>
                        <th>Nombre del grado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($datos->getResult() as $grado) {
                    ?>
                    <tr>
                        <td>
                            <?php
                                echo $grado->codigo_grado;
                            ?>
                        </td>
                        <td>
                            <?php
                                echo $grado->nombre;
                            ?>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger" id="<?php echo $grado->codigo_grado;?>"><i class="bi bi-trash-fill"></i></button>
                            <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modal<?php echo $grado->codigo_grado;?>"><i class="bi bi-pencil-square"></i></button>
                            <div class="modal fade" id="modal<?php echo $grado->codigo_grado;?>">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5">editar grado</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="<?php echo base_url('editarGrado/').$grado->codigo_grado;?>" method="post" class="form-actu">
                                                <label for="txt_codigo_<?php echo $grado->codigo_grado;?>" class="form-label">Codigo del Grado</label>
                                                <input class="form-control" type="number" name="txt_codigo_<?php echo $grado->codigo_grado;?>" id="txt_codigo_<?php echo $grado->codigo_grado;?>" value="<?php echo $grado->codigo_grado;?>" readonly>
                                                <br>
                                                <label for="txt_nombre_<?php echo $grado->codigo_grado;?>" class="form-label">Nombre del Grado</label>
                                                <input class="form-control" type="text" name="txt_nombre_<?php echo $grado->codigo_grado;?>" id="txt_nombre_<?php echo $grado->codigo_grado;?>" value="<?php echo $grado->nombre;?>">
                                                <br>
                                                <button type="submit" class="btn btn-primary">Actualizar</button>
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
    <script src="<?php echo base_url('js/grados.js')?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>