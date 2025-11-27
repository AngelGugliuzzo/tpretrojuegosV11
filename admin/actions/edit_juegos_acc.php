<?php

require_once "../../functions/autoload.php";

$postData = $_POST;

$id = $_GET['id'] ? $_GET['id'] : FALSE;
$fileData = $_FILES['portada'] ? $_FILES['portada'] : FALSE; //---->la pregunta, es un if, si $files[imagen] es true, se lo asigna a $filedata, sino $files[imagen] sale por false



/*   echo "<pre>";
        print_r($postData);
        echo "</pre>";
    */


try {

    $producto = new Producto();
    $categoria_id = $postData['categoria_id'];
    $imagen = null;


    if (!empty($fileData['tmp_name'])) {
        $carpeta_destino = "";

        if (!empty($postData['imagen_og'])) {


            /*
                 if ($categoria_id == 1) {
                             $carpeta_destino = __DIR__ . "/../../img/accion/";
                 }elseif ($categoria_id==2){
                     $carpeta_destino = __DIR__ . "/../../img/pelea/";
                }elseif ($categoria_id==3){
                     $carpeta_destino = __DIR__ . "/../../img/aventura/";  
                }
*/
            $carpeta_destino = ($categoria_id == 1) ? __DIR__ . "/../../img/accion"

                : (
                    ($categoria_id == 2) ? __DIR__ . "/../../img/pelea"

                    : (
                        ($categoria_id == 3) ? __DIR__ . "/../../img/aventura"

                        : throw new \Exception("Categoría de juego no válida.") // Manejo de error si no es 1, 2 o 3
                    )
                );

            // 2. DETERMINAR LA RUTA WEB (para guardar en la base de datos)
            // Usamos ternarios anidados para asignar la ruta pública
            /*
        $filedata = ($categoria_id == 1) ? "img/accion/" 

            : (($categoria_id == 2) ? "img/pelea/"

                : (($categoria_id == 3)  ? "img/aventura/"
                
                    : throw new \Exception("Error en la ruta web.")
                )
            ); filedata no va*/




            if (!empty($imagen_og) && $imagen_og != "default.png") {
                /*Evitar borrar imagen por defecto*/
                (new Portada())->borrarImagen($carpeta_destino . $imagen_og);
            }
            $imagen = (new Portada())->subirImagen($carpeta_destino, $fileData);
            $producto->reemplazar_imagen($imagen, $id);
        }
    }

    // $personaje->edit($postData['nombre'],$postData['alias'],$postData['creador'],$postData['primera_aparicion'], $postData['bio'], $id);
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
    die("No se pudo cargar el personaje" .  $e);
}






/* esto cambia una imagen sola sin seleccion de carpetas, la pone en una sola carpeta
 try {

        $producto= new Producto();

        $categoria_id = $postData['categoria_id'];

        if (!empty($fileData['tmp_name'])){
            if (!empty($postData['imagen_og'])){
                (new Imagen())->borrarImagen(__DIR__ . "/../..img/personajes/" . $postdata['imagen_og']);
            }

            $imagen = (new imagen())->subirImagen(__DIR__ . "/../..img/personajes/", $filedata);
            $personaje->reemplazar_imagen($imagen,$id);
        }
*/

//°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°
//no me hace el if el manejo de carpetas, pero pone solo el numero de foto  en el path, no guarda el path, 
/* try {      

        $producto= new Producto();

        $categoria_id = $postData['categoria_id'];


   if (!empty($fileData['tmp_name'])){
        if (!empty($postData['imagen_og'])){

                 if ($categoria_id == 1) {
                         (new Portada())->borrarImagen(__DIR__ . "/../..img/accion/" . $postdata['imagen_og']);
                          $portada = (new imagen())->subirImagen(__DIR__ . "/../..img/accion/", $filedata);
                         $producto->reemplazar_imagen($imagen,$id);
                 }elseif ($categoria_id==2){
                         (new Portada())->borrarImagen(__DIR__ . "/../..img/pelea/" . $postdata['imagen_og']);
                         $portada = (new imagen())->subirImagen(__DIR__ . "/../..img/accion/", $filedata);
                         $producto->reemplazar_imagen($imagen,$id);
                }elseif ($categoria_id==3){
                            (new Portada())->borrarImagen(__DIR__ . "/../..img/aventura/" . $postdata['imagen_og']);
                            $portada = (new imagen())->subirImagen(__DIR__ . "/../..img/accion/", $filedata);
                            $producto->reemplazar_imagen($imagen,$id);
                }
                                        }

                                 }*/
