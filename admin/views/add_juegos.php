<?php

    $categorias = (new Categorias())->lista_completa();

?>


<div class="row -my-5">
    <div class="col">
            <h1 class="text-center mb-5">Agregar Nuevos Juegos</h1>

            <div class="row mb-5 d-flex align-items-center">
                  <form class="row g-3" action="actions/add_juegos_acc.php"  method="POST" enctype="multipart/form-data">
<!-- desde este action lamamos a la pagina de form de carga,o sea  a actions/add_juegos_acc.php-->
                        <div class="col-6 mb-3">
                            <label class="form-label" for="consola">Consola:</label>
                            <input type="text" class="form-control" name="consola" id="consola"  required>
                        </div>

                        <div class="col-6 mb-3">
                            <label class="form-label" for="titulo">Titulo:</label>
                            <input type="text" class="form-control" name="titulo" id="titulo" required>
                        </div>

                        <div class="col-6 mb-3">
                            <label class="form-label" for="portada">Portada:</label>
                            <input type="file" class="form-control" name="portada" id="portada">
                        </div>

                        <div class="col-6 mb-3">
                            <label class="form-label" for="categoria_id">Categoria:</label>
                             <select class="form-control" name="categoria_id" id="">
                                <?php   foreach($categorias as $c){    ?>
                                        <option value="<?= $c->getId() ?>"> <?= $c->getNombre() ?></option>
                                <?php     }  ?>
                             </select>
                            <div class="form-text">Ingresar del 1 al 3.      1↦accion  /  2↦pelea  /  3↦aventuras </div>
                        </div>

                        
                        <div class="col-12 mb-3">
                            <label class="form-label" for="publicacion"> Fecha de Publicación</label>
                            <input type="text" class="form-control" name="publicacion" id="publicacion"  required>
                            <div class="form-text">ingresar dd/mm/aaaa</div>
                        </div>

                    
                           <div class="col-6 mb-3">
                            <label class="form-label" for="puntuacion">Puntuación:</label>
                            <input type="number" class="form-control" name="puntuacion" id="puntuacion" max="10" required>
                            <div class="form-text">Ingresar puntuacionde 1 al 10</div>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label" for="bajada">Características</label>
                            <textarea name="caracteristicas" id="bajada" class="form-control"></textarea>
                            <!--esto esta como bajada, estar atento por la llamada que no cause errror-->
                        </div>

                        <button type="submit" class="btn btn-primary">Cargar Personaje</button>

                        


                </form>  
            </div>
    </div>
</div>