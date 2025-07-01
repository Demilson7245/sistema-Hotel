<?php
    $ruta=parse_url($_SERVER["REQUEST_URI"]);
    // var_dump($ruta);

    if(isset($ruta["query"])){
        if($ruta["query"]=="ctrRegRol" || 
            $ruta["query"]=="ctrEditRol"||
            $ruta["query"]=="ctrBusRol"||  
            $ruta["query"]=="ctrEliRol"){
            $metodo=$ruta["query"];
            $producto=new ControladorRol();
            $producto->$metodo();
        }
    }

class ControladorRol{


    static public function ctrInfoRols(){
        $respuesta=ModeloRol::mdlInfoRols();
        return $respuesta;
    }
    static public function ctrRegRol(){
        require "../modelo/rolModelo.php";

        $data=array(
            "codigoProducto"=>$_POST["codigo"],
            "codigoProductoSIN"=>$_POST["codigoSIN"],
            "nombreProducto"=>$_POST["nombre"],
            "precioProducto"=>$_POST["precio"],
            "unidadProducto"=>$_POST["Umedida"],
            "unidadProductoSIN"=>$_POST["UmedidaSIN"],
            "imagenProducto"=>$_FILES["imagen"]["name"],
            "imagen_temp" => $_FILES["imagen"]["tmp_name"]
        );
        $respuesta=ModeloRol::mdlRegRol($data);
        echo $respuesta;
    }
    static public function ctrInfoRol($id){
        $respuesta=ModeloRol::mdlInfoRol($id);
        return $respuesta;
    }

    static function ctrEditRol(){
        require "../modelo/rolModelo.php";

        if ($_FILES["imagen"]["name"] == "") {
            $data = array(
            "id" => $_POST["idProducto"], 
            "codigoProducto" => $_POST["codigo"],
            "codigoProductoSIN" => $_POST["codigoSIN"],  
            "nombreProducto" => $_POST["nombre"], 
            "precioProducto" => $_POST["precio"], 
            "unidadProducto" => $_POST["Umedida"],
            "unidadProductoSIN" => $_POST["UmedidaSIN"], 
            "img" => "null",
            "estado" => $_POST["estado"]
        );
        } else {
            $data = array(
                "id" => $_POST["idProducto"], 
                "codigoProducto" => $_POST["codigo"],
                "codigoProductoSIN" => $_POST["codigoSIN"],   
                "nombreProducto" => $_POST["nombre"], 
                "precioProducto" => $_POST["precio"], 
                "unidadProducto" => $_POST["Umedida"],
                "unidadProductoSIN" => $_POST["UmedidaSIN"], 
                "imagen" => $_FILES["imagen"]["name"], 
                "imagen_temp" => $_FILES["imagen"]["tmp_name"], 
                "estado" => $_POST["estado"]);
        }
        ModeloRol::mdlEditRol($data);
        $respuesta = ModeloRol::mdlEditRol($data);
        echo $respuesta;
    }

    static public function ctrEliRol(){
        require "../modelo/rolModelo.php";
        $id=$_POST["id"];

      //  ModeloProducto::mdlEliProducto($id);
        $respuesta=ModeloRol::mdlEliRol($id);
        echo $respuesta;
    }

    static public function ctrBusRol(){
        require "../modelo/rolModelo.php";
        $codProducto=$_POST["codProducto"];
        $respuesta=ModeloRol::mdlBusRol($codProducto);
        echo json_encode($respuesta);
        //echo $respuesta;
    }

    static public function ctrCantidadRols(){
        $respuesta=ModeloRol::mdlCantidadRols();
        return $respuesta;
        //echo $respuesta;
    }
}