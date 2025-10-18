<?php
require_once "conexion.php";
class ModeloCliente{


    static public function mdlInfoClientes(){
    $stmt=Conexion::conectar()->prepare("select * from cliente");
    $stmt->execute();
    return $stmt->fetchAll();

    $stmt->closeCursor();
    $stmt-->null;
    }

    static public function mdlRegCliente($data){
        
        $nombre=$data["nombre"];
        $ci=$data["ci"];
        $pass=$data["pass"];
        $observacion=$data["observacion"];

        $stmt=Conexion::conectar()->prepare("insert into cliente(nombre,ci,pass,Extension)values('$nombre','$ci','$pass','$observacion')");

        if($stmt->execute()){
            return "ok";
        }else{
            return "error";
        }
        $stmt->closeCursor();
        $stmt-->null;
    }

    static public function mdlInfoCliente($id){
        $stmt=Conexion::conectar()->prepare("select * from cliente where id_cliente=$id");
        $stmt->execute();
        return $stmt->fetch();
    
        $stmt->closeCursor();
        $stmt-->null;
    }
    static public function mdlEditCliente($data){
        // var_dump($data);
        $Nombre=$data["nombre"];
        $Ci=$data["ci"];
        $pass=$data["pass"];
        $Observacion=$data["observacion"];
        $id=$data["id"];
        $stmt=Conexion::conectar()->prepare("update cliente set nombre='$Nombre',ci='$Ci',pass='$pass',observacion='$Observacion' where id_cliente=$id");
        if($stmt->execute()){
            return "ok";
        }else{
            return "error";
        }
        $stmt->closeCursor();
        $stmt-->null;
    }
    
    static public function mdlEliCliente($id){
        $stmt=Conexion::conectar()->prepare("delete from usuario where id_cliente=$id");

        if($stmt->execute()){
            return "ok";
        }else{
            return "error";
        }
        $stmt->closeCursor();
        $stmt-->null;
    }

    static public function mdlCantidadClientes(){
        $stmt=Conexion::conectar()->prepare("select count(*) as Tcliente from cliente ");
        $stmt->execute();
    
        return $stmt->fetch();
    
        $stmt->close();
        $stmt->null;  
    }
}   