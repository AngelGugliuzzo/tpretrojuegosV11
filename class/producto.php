<?php

 require_once "Conexion.php";
 require_once "Categorias.php"; 

class Producto
{
    protected $id;
    protected $portada;
    protected $categoria_id; // Clave foránea, el ID de la tabla Categorias
    protected $consola;
    protected $titulo;
    protected $publicacion;
    protected $puntuacion;
    protected $bajada;
 

    // METODOS DE CONSULTA



    public function lista_completa(){

        $lista = [];

        $conexion = (new Conexion())->getConexion();

        $query= "SELECT * FROM productos";

       //3- preparar la coneccion
            $PDOStatament = $conexion->prepare($query);
            //4-llamar a la clase categorias, esta cateorias_x_d
            $PDOStatament->setFetchMode(PDO::FETCH_CLASS, self::class);
            //5- ejecutar la consulta
             $PDOStatament->execute();//saco $parametros
            //6- convertir lo que viene desde mysql en un array asociativo
            $lista = $PDOStatament->fetchAll();

        return $lista;

    }



    public function catalogo_x_categoria(int $categoria_id): array
    {
        $catalogo = [];
        $parametros = [];
        $conexion = (new Conexion())->getConexion();

        $query="SELECT * FROM productos WHERE categoria_id = $categoria_id";
       // $parametros['categoria_id'] = $categoria_id;

            //3- preparar la coneccion
            $PDOStatament = $conexion->prepare($query);
            //4-llamar a la clase categorias, esta cateorias_x_d
            $PDOStatament->setFetchMode(PDO::FETCH_CLASS, self::class);
            //5- ejecutar la consulta
             $PDOStatament->execute();//saco $parametros
            //6- convertir lo que viene desde mysql en un array asociativo
            $catalogo = $PDOStatament->fetchAll();

        return $catalogo;

    }



    public function producto_x_id (int $idProducto): ?self
    {
        $conexion = (new Conexion())->getConexion();
        
        $query = "SELECT * FROM productos WHERE id = :idProducto";
         //en vez de :, puse $ delante de id productos
        
        $PDOStatament = $conexion->prepare($query);

         $PDOStatament->setFetchMode(PDO::FETCH_CLASS, self::class);
       
         $PDOStatament->execute(
            [
                "idProducto" => $idProducto
            ]
         );
       
         $result = $PDOStatament->fetch();

         if (!$result){
            return null;
         }
            return $result;
        
    }



/**armamos un get categoria, asociado a este producto  */
    public function getCategoria(): ?Categorias
    {
        $categoria = new Categorias(); // instancio un nuevo objeto categorias en $categoria

        
        //llamamos al metodo get_x_id pasandole la clave foranea
        return $categoria->get_x_id($this->categoria_id);
    }





//metodo para obtener el nombre de la categoria facilmente, llamamos al metodo directamente

    public function getNombreCategoria(): string
    {     
   //1. se obtiene el objeto Categoria (llamando a getCategoria) 
    $categoria = $this->getCategoria();
   //2. si el objeto existe, devuelve su nombre, sino un mensaje de error
   return $categoria ? $categoria->getNombre() : "Categoria Desconocida"; //operador ternario, me indica si no esta, me pone cat desconocida

    }


/* Metodo para insertar un nuevo personaje a la BD */


    public function insert($portada,$categoria_id,$consola,$titulo,$publicacion,$puntuacion,$bajada){

         $conexion = (new Conexion())->getConexion();

         $query = "INSERT INTO productos(id,portada,categoria_id,consola,titulo,publicacion,puntuacion,bajada) VALUES(NULL,:portada,:categoria_id,:consola,:titulo,:publicacion,:puntuacion,:bajada) " ;

         $PDOStatament = $conexion->prepare($query);
         $PDOStatament->execute(
            [ 
            'portada' => $portada,               
            'categoria_id' => $categoria_id,
            'consola'  => $consola,
            'titulo' => $titulo,
            'publicacion'  => $publicacion,
            'puntuacion' => $puntuacion,
            'bajada'  =>  $bajada
            ]//salen como array
        );

    }

    

    
 public function edit($categoria_id,$consola,$titulo,$publicacion,$puntuacion,$bajada, $id){

         $conexion = (new Conexion())->getConexion();

         $query = "UPDATE productos SET  categoria_id = :categoria_id, consola = :consola, titulo = :titulo, publicacion = :publicacion, puntuacion = :puntuacion, bajada= :bajada WHERE id = :id " ;

         $PDOStatament = $conexion->prepare($query);
         $PDOStatament->execute(
            [
                'id' => $id,           
                'categoria_id' => $categoria_id,
                'consola'  => $consola,
                'titulo' => $titulo,
                'publicacion'  => $publicacion,
                'puntuacion' => $puntuacion,
                'bajada'  =>  $bajada

            ]//salen como array
        );

    }




// 'portada' => $portada,    va aparte, las imagenes van aparte, se updatean aparte
 public function reemplazar_imagen($portada, $id){

         $conexion = (new Conexion())->getConexion();

         $query = "UPDATE productos set portada = :portada where id = :id" ;

         $PDOStatament = $conexion->prepare($query);
         $PDOStatament->execute(
            [
                'id' => $id,
                'portada' => $portada
                
            ]//los dos puntos son marcadores deposicion, son mas seguros que el $, y salen como array
        );   //salen como array

    }


 public function delete(){

         $conexion = (new Conexion())->getConexion();

         $query = "DELETE FROM productos WHERE id = :id" ;

         $PDOStatament = $conexion->prepare($query);
         $PDOStatament->execute(
            [
                
                'id' => $this->id
                
            ]
        );

    }




public function portada_x_categoria(int $categoria_id): array
    {
        $catalogo = [];
        $parametros = [];
        $conexion = (new Conexion())->getConexion();

        $query="SELECT portada FROM productos WHERE categoria_id = $categoria_id";
       // $parametros['categoria_id'] = $categoria_id;

            //3- preparar la coneccion
            $PDOStatament = $conexion->prepare($query);
            //4-llamar a la clase categorias, esta cateorias_x_d
            $PDOStatament->setFetchMode(PDO::FETCH_CLASS, self::class);
            //5- ejecutar la consulta
           $PDOStatament->execute();
            //6- convertir lo que viene desde mysql en un array asociativo
            $catalogo = $PDOStatament->fetchAll();


          
        return $catalogo;

    }














    /**
     * Get the value of id
     */ 
    public function getId():int
    {
        return $this->id;
    }
 
    /**
     * Get the value of portada
     */ 
    public function getPortada(): string
    {
        return $this->portada;
    }
    /**
     * Get the value of categoria_id
     */ 
    public function getCategoria_id(): int
    {
        return $this->categoria_id;
    }
    /**
     * Get the value of consola
     */ 
    public function getConsola(): string
    {
        return $this->consola;
    }
    /**
     * Get the value of titulo
     */ 
    public function getTitulo(): string
    {
        return $this->titulo;
    }
    /**
     * Get the value of publicacion
     */ 
    public function getPublicacion(): string
    {
        return $this->publicacion;
    }
    /**
     * Get the value of puntuacion
     */ 
    public function getPuntuacion(): string
    {
        return $this->puntuacion;
    }
    /**
     * Get the value of bajada
     */ 
    public function getBajada(): string
    {
        return $this->bajada;
    }
}

        ?>