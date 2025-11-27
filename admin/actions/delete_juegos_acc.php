<?php 

    require_once "../../functions/autoload.php";

    $id = $_GET['id'] ? $_GET['id'] : FALSE;

    $producto = (new Producto())->producto_x_id($id);
    $p=$producto;

    try {

            if(!empty($producto->getPortada())){
              //  (new Portada())->borrarImagen(__DIR__ .  "/../../img/accion/<?= $p->getPortada()" . $producto->getPortada());
              if ($p->getCategoria_id()==1){                           
                             (new Portada())->borrarImagen(__DIR__ .  "/../../img/accion/<?= $p->getPortada()" . $producto->getPortada());
                            } elseif ($p->getCategoria_id()==2) { 
                                (new Portada())->borrarImagen(__DIR__ .  "/../../img/pelea/<?= $p->getPortada()" . $producto->getPortada());
                            } elseif ($p->getCategoria_id()==3) {
                               (new Portada())->borrarImagen(__DIR__ .  "/../../img/aventura/<?= $p->getPortada()" . $producto->getPortada());
                            }                  
                                             }   

            $producto->delete();

         $producto->edit(
           // $portada_con_path, // 1er parámetro: La Portada (el valor que viene de $fileData) lo hace arriba, en $imagen
            $postData['categoria_id'], // 2do parámetro: El ID de Categoría (e.g., 1, 2 o 3)
            $postData['consola'], // 3er parámetro: La Consola
            $postData['titulo'], // 4to parámetro: El Título
            $postData['publicacion'], // 5to parámetro: La Publicación
            $postData['puntuacion'], // 6to parámetro: La Puntuación
            $postData['caracteristicas'], // 7mo parámetro: Las Características (bajada)
            $id
            );

            header('Location: ../index.php?sec=admin_juegos');

    } catch (\Exception $e) {
        die("No se pudo borrar el personaje" .  $e);
    }

