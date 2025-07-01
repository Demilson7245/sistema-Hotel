<?php
    $ruta=parse_url($_SERVER["REQUEST_URI"]);
    // var_dump($ruta);

    if(isset($ruta["query"])){
        if($ruta["query"]=="ctrRegUsuario" || 
            $ruta["query"]=="ctrEditUsuario"||
            $ruta["query"]=="ctrinfoUsuario"||
            $ruta["query"]=="ctrEliUsuario"){
            $metodo=$ruta["query"];
            $usuario=new ControladorUsuario();
            $usuario->$metodo();
        }
    }

class ControladorUsuario{

    static public function ctrIngresoUsuario(){
        if (isset($_POST["usuario"])) {
            $usuario = $_POST["usuario"];
            $password = $_POST["password"];
            
            $resultado = ModeloUsuario::mdlAccesoUsuario($usuario);
            
            if ($resultado["login_usuario"] == $usuario && password_verify($password, $resultado["password"]) && $resultado["estado_usuario"] == 1) {
                $_SESSION["login"] = $resultado["login_usuario"];
                $_SESSION["perfil"] = $resultado["perfil"];
                $_SESSION["idUsuario"] = $resultado["id_usuario"];
                $_SESSION["ingreso"] = "ok";
                
                date_default_timezone_set("America/La_Paz");
                $fecha = date("Y-m-d");
                $hora = date("H:i:s");
                $fechaHora = $fecha . " " . $hora;
                $id = $resultado["id_usuario"];
                
                $ultimoLogin = ModeloUsuario::mdlActualizarAcceso($fechaHora, $id);
                
                // Redirección según el perfil del usuario
                if ($ultimoLogin == "ok") {
                    if ($_SESSION["perfil"] === "Administrador") {
                        echo '<script>window.location="inicio";</script>';
                    } elseif ($_SESSION["perfil"] === "Personal de Venta") {
                        echo '<script>window.location="inicio2";</script>';
                    } elseif ($_SESSION["perfil"] === "Encargado de Almacen") {
                        echo '<script>window.location="inicio3";</script>';
                    }
                }
            } else {
                echo "No se encontró al usuario o la contraseña es incorrecta";
            }
        }
    }
    

    static public function ctrInfoUsuarios(){
        $respuesta=ModeloUsuario::mdlInfoUsuarios();
        return $respuesta;
    }



    
    static public function ctrRegUsuario(){
        // $respuesta=ModeloUsuario::mdlInfoUsuarios();
        // return $respuesta;

        require "../modelo/usuarioModelo.php";
        $password=password_hash($_POST["password"], PASSWORD_DEFAULT);
        $data=array(
            "loginUsuario"=>$_POST["login"],
            "password"=>$password,
            "perfil"=>$_POST["perfil"],
            "nombre"=>$_POST["nombre"],
            "ci"=>$_POST["ci"],
            "direccion"=>$_POST["direccion"],
            "telefono"=>$_POST["telefono"]
        );
        $respuesta=ModeloUsuario::mdlRegUsuario($data);
        echo $respuesta;
    }


    static public function ctrInfoUsuario($id){
        $respuesta=ModeloUsuario::mdlInfoUsuario($id);
        return $respuesta;
    }



    static public function ctrEditUsuario(){
        require "../modelo/usuarioModelo.php";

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
        ModeloUsuario::mdlEditUsuario($data);
        // $respuesta=ModeloUsuario::mdlEditUsuario($data);
        // echo $respuesta;
    }
    static public function ctrEliUsuario(){
        require "../modelo/usuarioModelo.php";
        $id=$_POST["id"];

      //  ModeloUsuario::mdlEliUsuario($id);
        $respuesta=ModeloUsuario::mdlEliUsuario($id);
        echo $respuesta;
    }

    static public function ctrCantidadUsuarios(){
        $respuesta=ModeloUsuario::mdlCantidadUsuarios();
        return $respuesta;
        //echo $respuesta;
    }
}