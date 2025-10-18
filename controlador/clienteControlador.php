<?php
    $ruta=parse_url($_SERVER["REQUEST_URI"]);
    // var_dump($ruta);

    if(isset($ruta["query"])){
        if($ruta["query"]=="ctrRegCliente" || 
            $ruta["query"]=="ctrEditCliente"||
            $ruta["query"]=="ctrinfoCliente"||
            $ruta["query"]=="ctrEliCliente"){
            $metodo=$ruta["query"];
            $usuario=new ControladorCliente();
            $usuario->$metodo();
        }
    }

class ControladorCliente{

    static public function ctrInfoClientes(){
        $respuesta=ModeloCliente::mdlInfoClientes();
        return $respuesta;
    }



    
    static public function ctrRegCliente(){

        require "../modelo/clienteModelo.php";
 
        $data=array(
            "nombre"=>$_POST["nombre"],
            "ci"=>$_POST["ci"],
            "pass"=>$_POST["pass"],
            "observacion"=>$_POST["observacion"]
        );
        $respuesta=ModeloCliente::mdlRegCliente($data);
        echo $respuesta;
    }


    static public function ctrInfoCliente($id){
        $respuesta=ModeloCliente::mdlInfoCliente($id);
        return $respuesta;
    }



    static public function ctrEditCliente(){
        require "../modelo/clienteModelo.php";

        if($_POST["password"]==$_POST["passActual"]){
            $password=$_POST["password"];
        }else{
            $password=password_hash($_POST["password"], PASSWORD_DEFAULT);
        }
        $data=array(
            "password"=>$password,
            "id"=>$_POST["idUsuario"],
            "perfil"=>$_POST["perfil"],
            "nombre"=>$_POST["nombre"],
            "ci"=>$_POST["ci"],
            "direccion"=>$_POST["direccion"],
            "telefono"=>$_POST["telefono"],
            "estado"=>$_POST["estado"]
        );
        ModeloCliente::mdlEditCliente($data);
    }

    static public function ctrEliCliente(){
        require "../modelo/clienteModelo.php";
        $id=$_POST["id"];
        $respuesta=ModeloCliente::mdlEliCliente($id);
        echo $respuesta;
    }

    static public function ctrCantidadClientes(){
        $respuesta=ModeloCliente::mdlCantidadClientes();
        return $respuesta;
    }
}