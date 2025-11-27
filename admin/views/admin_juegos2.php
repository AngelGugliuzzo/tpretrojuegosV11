<?php 

 $productos = (new Producto())->lista_completa();

 
 //clase productos instanciado de la clase producto en el  
 // archivo producto.php

?>


<div class="row my-5">
    <h1 class="text-center mb-5 fw-bold">Administración de RetroJuegos</h1>
    <div class="row mb-5 d-flex align-items-center">
        <table class="table" >
             <thead>
                 <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Consola</th>
                    <th scope="col">Título</th>
                     <th scope="col">Categoría</th>
                    <th scope="col">Publicación</th>
                    <th scope="col">Puntuación</th>
                    <th scope="col">Características</th>
                 </tr>
             </thead>
             <tbody>

                    <?php foreach($productos as $p){  ?>
                        <tr>

                            <?php if ($p->getCategoria_id()==1){  ?>                         
                                <td><img src="/../../img/accion/<?= $p->getPortada() ?>" alt="" class="img-fluid rounded"></td>
                            <?php} elseif ($p->getCategoria_id()==2) { ?>
                                <td><img src="/../../img/pelea/<?= $p->getPortada() ?>" alt="" class="img-fluid rounded"></td>
                            <?php} elseif ($p->getCategoria_id()==3) { ?>
                                <td><img src="/../../img/aventura/<?= $p->getPortada() ?>" alt="" class="img-fluid rounded"></td>
                            <?php} ?>
                                
                        
                            <?= $p->getCategoria_id() ?>
                            <th scope="row"> <?= $p->getId() ?> </th>
                           <!-- <th><?=$p->getPortada() ?> </th>--><!--muestra el nombre del  archvo, pero nola foto-->
                            <th><?= $p->getConsola() ?> </th>
                            <td><?= $p->getTitulo() ?> </td>
                            <td><?= $p->getNombreCategoria() ?> </td>
                            <td><?= $p->getPublicacion() ?> </td>
                            <td><?= $p->getPuntuacion() ?> </td>
                            <td><?= $p->getBajada() ?> </td>
                            <td>
                                <a href="index.php?sec=edit_juegos&id=<?= $p->getId() ?>" class="btn btn-warning">Editar</a>
                                <a href="index.php?sec=delete_juegos&id=<?= $p->getId() ?>" class="btn btn-danger">Borrar</a>
                            </td>
                        </tr>

                    <?php} ?>
                            
             </tbody>
        </table>
            
           <a href="index.php?sec=add_juegos" class="btn btn-primary mt-5">Cargar Nuevos Juegos</a>

    </div>

</div>
