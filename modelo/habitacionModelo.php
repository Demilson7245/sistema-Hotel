<?php
require_once "conexion.php";
class ModeloHabitacion
{


    static public function mdlInfoHabitaciones()
    {
        $stmt = Conexion::conectar()->prepare("select * from habitaciones");
        $stmt->execute();
        return $stmt->fetchAll();
        $stmt->closeCursor();
        $stmt-- > null;
    }

    static public function mdlRegHabitacion($data)
    {

        $nombre = $data["nombre"];
        $numero = $data["numero"];
        $aire = $data["estadoA"];
        $cuenta = $data["estadoC"];
        $precio = $data["precio"];
        $ocupado = $data["estadoO"];
        $IHabitacion = $data["imagenHabitacion"];
        $tpm_name = $data["imagen_temp"];

        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $carpeta = "../assest/dist/img/habitacion/";
            move_uploaded_file($tpm_name, $carpeta . $IHabitacion);
            $ruta_imagen = "assest/dist/img/habitacion/" . $IHabitacion;
        } else {
            $ruta_imagen = "assest/dist/img/imagenes/product_default.png";
        }

        $stmt = Conexion::conectar()->prepare("insert into habitaciones(nombre,numero,aire,cuenta,precio,ocupado,imagen)values('$nombre','$numero','$aire','$cuenta','$precio','$ocupado','$ruta_imagen')");
        if ($stmt->execute()) {
            return "ok";
        } else {
            return "error";
        }
        $stmt->closeCursor();
        $stmt-- > null;
    }

    static public function mdlInfoHabitacion($id)
    {
        $stmt = Conexion::conectar()->prepare("select * from habitaciones where id_habitacion=$id");
        $stmt->execute();
        return $stmt->fetch();

        $stmt->closeCursor();
        $stmt-- > null;
    }
    static public function mdlEditHabitacion($data)
    {
        // var_dump($data);
        $nombre = $data["nombre"];
        $numero = $data["numero"];
        $aire = $data["estadoA"];
        $cuenta = $data["estadoC"];
        $precio = $data["precio"];
        $ocupado = $data["estadoO"];
        $imagen = $data["imagen"];
        $tpm_name = $data["imagen_temp"];
        $id = $data["id"];


        if ($data["img"] == "null") {
            $stmt = Conexion::conectar()->prepare("update habitaciones set nombre='$nombre',numero='$numero',aire='$aire',cuenta='$cuenta',precio='$precio',ocupado='$ocupado' where id_habitacion='$id'");
            if ($stmt->execute()) {
                return "ok";
            } else {
                return "error";
            }
        } else {
            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                $carpeta = "../assest/dist/img/habitacion/";
                move_uploaded_file($tpm_name, $carpeta . $imagen);
                $ruta_imagen = "assest/dist/img/habitacion/" . $imagen;
            } else {
                $ruta_imagen = " ";
            }

            $stmt = Conexion::conectar()->prepare("update habitaciones set nombre='$nombre',numero='$numero',aire='$aire',cuenta='$cuenta',precio='$precio',ocupado='$ocupado', imagen='$ruta_imagen' where id_habitacion='$id'");
            if ($stmt->execute()) {
                return "ok";
            } else {
                return "error";
            }
        }
    }

    static public function mdlEliHabitacion($id)
    {
        $stmt = Conexion::conectar()->prepare("delete from habitaciones where id_habitacion=$id");

        if ($stmt->execute()) {
            return "ok";
        } else {
            return "error";
        }
        $stmt->closeCursor();
        $stmt-- > null;
    }

    static public function mdlCantidadHabitaciones()
    {
        $stmt = Conexion::conectar()->prepare("select count(*) as Thabitaciones from habitaciones ");
        $stmt->execute();

        return $stmt->fetch();

        $stmt->close();
        $stmt->null;
    }
}
