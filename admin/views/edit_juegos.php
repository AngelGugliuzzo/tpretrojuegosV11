<?php

$id = $_GET['id'] ?  $_GET['id'] : FALSE;

/* echo "<pre>";
       echo($id);
        echo "</pre>";*/

$producto = (new Producto())->producto_x_id($id);
$p=$producto;

$categorias = (new Categorias())->lista_completa();

/*corragir todo el edit juegos, poner los campos a ver en este boostrap*/

?>



<div class="row -my-5">
    <div class="col">
        <h1 class="text-center mb-5">Cambios y Edicion de Juegos</h1>

        <div class="row mb-5 d-flex align-items-center">
            <form class="row g-3" action="actions/edit_juegos_acc.php?id=<?= $producto->getId() ?>" method="POST" enctype="multipart/form-data">


                <div class="col-6 mb-3">
                    <label class="form-label" for="consola">Consola:</label>
                    <input type="text" class="form-control" name="consola" id="consola" required value="<?= $producto->getConsola(); ?>">
                </div>

                <div class="col-6 mb-3">
                    <label class="form-label" for="titulo">Titulo:</label>
                    <input type="text" class="form-control" name="titulo" id="titulo" required
                        value="<?= $producto->getTitulo(); ?>">
                </div>

               

                     <div class="col-6 mb-3">
                            <label class="form-label" for="categoria_id">Categoria:</label>
                             <select class="form-control" name="categoria_id" id="">
                                <?php   foreach($categorias as $c){    ?>
                                        <option value="<?= $c->getId() ?>" <?= $c->getId() == $producto->getCategoria_id() ? "selected" : ""   ?>  > <?= $c->getNombre() ?></option>
                                <?php     }  ?>
                             </select>
                            <div class="form-text">Ingresar del 1 al 3.      1↦accion  /  2↦pelea  /  3↦aventuras </div>
                        </div>

<td>
                <?php

                        
                                
                                $ruta_categoria = '';
                                
                                // Determinar la subcarpeta basada en la categoría
                                if ($producto->getCategoria_id() == 1) { 
                                    $ruta_categoria = 'accion/';
                                } elseif ($producto->getCategoria_id() == 2) {
                                    $ruta_categoria = 'pelea/';
                                } elseif ($producto->getCategoria_id() == 3) {
                                    $ruta_categoria = 'aventura/';
                                } else {
                                    $ruta_categoria = 'default/'; // O alguna ruta por defecto
                                }
                            ?>
                            <img src="../img/<?= $ruta_categoria ?>/<?= $p->getPortada() ?>" 
                                 alt="<?= $p->getTitulo() ?>" 
                                 class="img-fluid rounded" 
                                 style="max-width: 100px; height: auto;" >
                       <input type="hidden" class="form-control" name="imagen_og" id="imagen" value="<?= $producto->getPortada() ?>" >
                
                    </td>
       

                <div class="col-6 mb-3">
                    <label class="form-label" for="imagen">Reemplazar Imagen:</label>
                    <input type="file" class="form-control" name="portada" id="imagen">
                </div>




      





                <div class="col-6 mb-3">
                    <label class="form-label" for="publicacion"> Fecha de Publicación</label>
                    <input type="text" class="form-control" name="publicacion" id="publicacion" required
                        value="<?= $producto->getPublicacion(); ?>">
                    <div class="form-text">ingresar dd/mm/aaaa</div>
                </div>


                <div class="col-6 mb-3">
                    <label class="form-label" for="puntuacion">Puntuación:</label>
                    <input type="number" class="form-control" name="puntuacion" id="puntuacion" max="10" required
                        value="<?= $producto->getPuntuacion(); ?>">
                    <div class="form-text">Ingresar puntuacionde 1 al 10</div>
                </div>

                <div class="col-6 mb-3">
                    <label class="form-label" for="bajada">Características</label>
                    <textarea name="caracteristicas" id="bajada" class="form-control" id="bajada" required><?= $producto->getBajada(); ?></textarea>
                    <!--esto esta como bajada, estar atento por la llamada que no cause errror-->
                </div>

                <button type="submit" class="btn btn-primary">editar juego</button>




            </form>
        </div>
    </div>
</div>