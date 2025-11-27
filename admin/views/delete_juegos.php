<?php 


    $id = $_GET['id'] ?  $_GET['id'] : FALSE;

    $producto = (new Producto())->producto_x_id($id);
    $p=$producto;

?>


<div class="row my-5 g-3">

    <h1 class="text-center mb-5 fw-bold">¿Estas seguro que desea Eliminar el retrojuego?</h1>

    <div class="col-6">

    <?php if ($p->getCategoria_id()==1){  ?>                         
                                <td><img src="../img/accion/<?= $p->getPortada() ?>" alt="" class="img-fluid rounded"></td>
                            <?php } elseif ($p->getCategoria_id()==2) { ?>
                                <td><img src="../img/pelea/<?= $p->getPortada() ?>" alt="" class="img-fluid rounded"></td>
                            <?php } elseif ($p->getCategoria_id()==3) { ?>
                                <td><img src="../img/aventura/<?= $p->getPortada() ?>" alt="" class="img-fluid rounded"></td>
                            <?php } ?>
                                
                        
        <!--hacer el delete juegos por cada carpeta, terminar la view del delete, y hacer el actions-->
            <img class="img-fluid rounded d-block mx-auto mb-3" src="../img/personajes/<?= $producto->getPortada() ?>" alt="">
    </div>

    <div class="col-6">
        <h2 class="fs-6">Categoria</h2>
        <p><?= $producto->getCategoria_id() ?></p>

         <h2 class="fs-6">Consola</h2>
         <p><?= $producto->getConsola() ?></p>

        <h2 class="fs-6">Titulo del juego</h2>
         <p><?= $producto->getTitulo() ?></p>

          <h2 class="fs-6">Fecha de Publicación</h2>
         <p><?= $producto->getPublicacion() ?></p>

          <h2 class="fs-6">Puntuacion</h2>
         <p><?= $producto->getPuntuacion() ?></p>

          <h2 class="fs-6">Caracerística</h2>
         <p><?= $producto->getBajada()?></p>

         <a class="btn btn-danger d-block mt-4" href="actions/delete_juegos_acc.php?id=<?= $producto->getId() ?>">ELIMINAR</a>
                            <!-- aca llamo al archivo delete juegos   -->

    </div>
</div>




  








