<?php 

    require_once "../../functions/autoload.php";

    $postData = $_POST;//toma los datos y la manda al servidor. entra por la supervariable file
    $fileData = $_FILES['portada'];//se parte en dos o tres :el nombre del la imagen  va a la base de datos, el archivo se almacena en el servior que sea
    
    //imagen esta dentro del name
    /*
    
    *
       echo "<pre>";
        print_r($postData);
        echo "</pre>";

       // el die se usa para debugear, corta la ejecucion del programa
       die();
    */
     /*    echo "<pre>";
        print_r($fileData);
        echo "</pre>";

       // el die se usa para debugear, corta la ejecucion del programa
       die();*/


    try {

          $categoria_id = $postData['categoria_id'];
          $directorio_destino_server = ""; 
          $directorio_destino_web = "";
        // 1. DETERMINAR LA RUTA DEL SERVIDOR (para subir el archivo físico)
        // Usamos ternarios anidados para asignar la ruta de subida al servidor
        $directorio_destino_server = ($categoria_id == 1) ? "/../../img/accion" 

            : (
                ($categoria_id == 2) ? "/../../img/pelea"

                : (
                    ($categoria_id == 3) ? "/../../img/aventura"

                    : throw new \Exception("Categoría de juego no válida.") // Manejo de error si no es 1, 2 o 3
                  )
             );

        // 2. DETERMINAR LA RUTA WEB (para guardar en la base de datos)
        // Usamos ternarios anidados para asignar la ruta pública

        $directorio_destino_web = ($categoria_id == 1) ? "img/accion/" 

            : (($categoria_id == 2) ? "img/pelea/"

                : (($categoria_id == 3)  ? "img/aventura/"
                
                    : throw new \Exception("Error en la ruta web.")
                )
            );



        // 3. SUBIR LA IMAGEN y obtener solo el nombre del archivo
        $nombre_archivo = (new Portada())->subirImagen(__DIR__ . $directorio_destino_server, $fileData);

    // 4. CONSTRUIR LA RUTA COMPLETA para la base de datos (Ruta Web + Nombre)
        $portada_con_path = $nombre_archivo;



       (new Producto())->insert(
            $portada_con_path, // 1er parámetro: La Portada (el valor que viene de $fileData)
            $postData['categoria_id'], // 2do parámetro: El ID de Categoría (e.g., 1, 2 o 3)
            $postData['consola'], // 3er parámetro: La Consola
            $postData['titulo'], // 4to parámetro: El Título
            $postData['publicacion'], // 5to parámetro: La Publicación
            $postData['puntuacion'], // 6to parámetro: La Puntuación
            $postData['caracteristicas'] // 7mo parámetro: Las Características (bajada)
            );

       //(new Producto())->insert($postData['consola'],$postData['titulo'],$postData['categoria_id'],$postData['publicacion'],$postData['puntuacion'] , $postData['caracteristicas'], $portada);

        header('Location: ../index.php?sec=admin_juegos');


    } catch (\Exception $e) {
        die("No se pudo cargar el juego" .  $e);
    }

    // $imagen = (new Imagen())->subirImagen(__DIR__ . "/../../img/accion",$fileData);//---->__DIR__ me arma el directorio en el sever donde va almacenada la foto . es un asupervariable, pero tambien una constante$postData['primera_aparicion'], $postData['bio'], "");
       //vardump($imagen)      tengo que seleccionar entre las tres categorias
        // $imagen = (new Imagen())->subirImagen(__DIR__ . "/../../img/aventura",$fileData);
       //  $imagen = (new Imagen())->subirImagen(__DIR__ . "/../../img/pelea",$fileData);



/*
       try {
        $categoria_id = (int)$postData['categoria_id'];

        // VARIABLES PARA ALMACENAR LAS RUTAS
        $directorio_destino_server = ""; // Ruta interna del servidor (para subir el archivo)
        $directorio_destino_web = "";    // Ruta pública (para guardar en la BD y mostrar)

        // 1. DETERMINAR RUTAS BASADO EN LA CATEGORÍA
        if ($categoria_id === 1) {
            $directorio_destino_server = "/../../img/accion";
            $directorio_destino_web = "img/accion/";
        } elseif ($categoria_id === 2) {
            $directorio_destino_server = "/../../img/pelea";
            $directorio_destino_web = "img/pelea/";
        } elseif ($categoria_id === 3) {
            $directorio_destino_server = "/../../img/aventura";
            $directorio_destino_web = "img/aventura/";
        } else {
            // Manejo de error si no es 1, 2 o 3
            throw new \Exception("Categoría de juego no válida. Debe ser 1, 2 o 3."); 
        }

        // 2. SUBIR LA IMAGEN al servidor
        // $nombre_archivo contendrá solo el nombre (ej: '1764038563.jpg')
        $nombre_archivo = (new Portada())->subirImagen(__DIR__ . $directorio_destino_server, $fileData);
    }*/
?>


