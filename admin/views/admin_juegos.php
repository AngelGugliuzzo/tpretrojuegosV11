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
                    <th scope="col">Portada</th>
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
            
                   <!-- <?= $p->getCategoria_id() ?>--> <!-- solo muestra los numeritos -->
                            <th scope="row"> <?= $p->getId() ?> </th>
                            <th><?= $p->getConsola() ?> </th>

                         <td>
                            <?php 
                                
                                $ruta_categoria = '';
                                
                                // Determinar la subcarpeta basada en la categoría
                                if ($p->getCategoria_id() == 1) { 
                                    $ruta_categoria = 'accion/';
                                } elseif ($p->getCategoria_id() == 2) {
                                    $ruta_categoria = 'pelea/';
                                } elseif ($p->getCategoria_id() == 3) {
                                    $ruta_categoria = 'aventura/';
                                } else {
                                    $ruta_categoria = 'default/'; // O alguna ruta por defecto
                                }
                            ?>
                            <img src="../img/<?= $ruta_categoria ?>/<?= $p->getPortada() ?>" 
                                 alt="<?= $p->getTitulo() ?>" 
                                 class="img-fluid rounded" 
                                 style="max-width: 100px; height: auto;">
                        </td>



                            <!-- <th><?=$p->getPortada() ?></th>--><!--muestra el nombre del  archvo, pero nola foto-->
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

                    <?php } ?>             
             </tbody>
        </table>
            
           <a href="index.php?sec=add_juegos" class="btn btn-primary mt-5">Cargar Nuevos Juegos</a>

    </div>
                        
</div>
