<?php
//clase imagen clase portada

class Portada {

    public function subirImagen($directorio, $datosArchivo){
        if (!empty($datosArchivo['tmp_name'])){ //---->es el nombre de la imagen en el array que da el vardump

            //vamos a darle un nombre a la imagen

            $og_name=(explode(".",$datosArchivo['name']));//---->explode separa el nombre del archivo de la extencion, puedo sacar la extencion sup.jpg saca jpg
            $extencion  = end($og_name);//--->an $extencion va el jpg
            $filename=time() .  ".$extencion";//--->time le pone un numero a la foto, para que suba sin pisarse con otro, el numero siempre es diferente, queda un numero_aleatorio.jpg
            
            $fileUpload = move_uploaded_file($datosArchivo['tmp_name'], "$directorio/$filename");
            //c:\xsamp\temp\foto.jpf---->personajes/123455678.jpg--->personajes lo ponemos en la llamada a la funcion 
       
            if(!$fileUpload){
            throw new Exception("no se pudo subir la imagen");
        }else {
            return $filename;
        }
        
        }
    }


    
 //metodo para borrar la imagen del servidor
    public function borrarImagen($archivo){
        if (file_exists($archivo)){
            $fileDelete=unlink($archivo);//--->unlink borra el archivo

            if (!$fileDelete){
                throw new Exception("no se pudo borrar la imagen");//---->throw captura el error como try cath

            }else{
                return TRUE;
            }

        }else {
                   return FALSE;
                }

    }



 






}
