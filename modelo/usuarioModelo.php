<?php
require_once "conexion.php";
class ModeloUsuario{

    static public function mdlAccesoUsuario($usuario){
    $stmt=Conexion::conectar()->prepare("select * from usuario where login_usuario='$usuario'");
    $stmt->execute();
    return $stmt->fetch();

    $stmt->closeCursor();
    $stmt-->null;

    }
    static public function mdlInfoUsuarios(){
    $stmt=Conexion::conectar()->prepare("select * from usuario");
    $stmt->execute();
    return $stmt->fetchAll();

    $stmt->closeCursor();
    $stmt-->null;
    }

    static public function mdlRegUsuario($data){
        $loginUsuario=$data["loginUsuario"];
        $password=$data["password"];
        $perfil=$data["perfil"];
        $nombre=$data["nombre"];
        $ci=$data["ci"];
        $direccion=$data["direccion"];
        $telefono=$data["telefono"];

        $stmt=Conexion::conectar()->prepare("insert into usuario(login_usuario,password,perfil,nombre,ci,direccion,telefono)values('$loginUsuario','$password','$perfil','$nombre','$ci','$direccion','$telefono')");

        if($stmt->execute()){
            return "ok";
        }else{
            return "error";
        }
        $stmt->closeCursor();
        $stmt-->null;
    }

    static public function mdlActualizarAcceso($fechaHora, $id){
        $stmt=Conexion::conectar()->prepare("update usuario set ultimo_login='$fechaHora' where id_usuario='$id'");
        
        if($stmt->execute()){
          return "ok";
        }else{
          return "error";
        }
      }

   
      static public function mdlInfoUsuario($id){
        $stmt=Conexion::conectar()->prepare("select * from usuario where id_usuario=$id");
        $stmt->execute();
        return $stmt->fetch();
    
        $stmt->closeCursor();
        $stmt-->null;
    }
    static public function mdlEditUsuario($data){
        // var_dump($data);
        $password=$data["password"];
        $perfil=$data["perfil"];
        $estado=$data["estado"];
        $id=$data["id"];
        $nombre=$data["nombre"];
        $ci=$data["ci"];
        $direccion=$data["direccion"];
        $telefono=$data["telefono"];

        $stmt=Conexion::conectar()->prepare("update usuario set password='$password', perfil='$perfil',nombre='$nombre',ci='$ci',direccion='$direccion',telefono='$telefono', estado_usuario='$estado' where id_usuario=$id");

        if($stmt->execute()){
            return "ok";
        }else{
            return "error";
        }
        $stmt->closeCursor();
        $stmt-->null;
    }
    static public function mdlEliUsuario($id){

        $stmt=Conexion::conectar()->prepare("delete from usuario where id_usuario=$id");

        if($stmt->execute()){
            return "ok";
        }else{
            return "error";
        }
        $stmt->closeCursor();
        $stmt-->null;
    }

    static public function mdlCantidadUsuarios(){
        $stmt=Conexion::conectar()->prepare("select count(*) as Tusuario from usuario ");
        $stmt->execute();
    
        return $stmt->fetch();
    
        $stmt->close();
        $stmt->null;  
    }
}   