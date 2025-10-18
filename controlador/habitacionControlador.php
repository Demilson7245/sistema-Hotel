<?php
$ruta = parse_url($_SERVER["REQUEST_URI"]);
// var_dump($ruta);

if (isset($ruta["query"])) {
    if (
        $ruta["query"] == "ctrRegHabitacion" ||
        $ruta["query"] == "ctrEditHabitacion" ||
        $ruta["query"] == "ctrinfoHabitacion" ||
        $ruta["query"] == "ctrEliHabitacion"
    ) {
        $metodo = $ruta["query"];
        $usuario = new ControladorHabitacion();
        $usuario->$metodo();
    }
}

class ControladorHabitacion
{

    static public function ctrInfoHabitaciones()
    {
        $respuesta = ModeloHabitacion::mdlInfoHabitaciones();
        return $respuesta;
    }

    static public function ctrRegHabitacion()
    {

        require "../modelo/habitacionModelo.php";

        $data = array(
            "nombre" => $_POST["nombre"],
            "numero" => $_POST["numero"],
            "estadoA" => $_POST["estadoA"],
            "estadoC" => $_POST["estadoC"],
            "precio" => $_POST["precio"],
            "estadoO" => $_POST["estadoO"],
            "imagenHabitacion" => $_FILES["imagen"]["name"],
            "imagen_temp" => $_FILES["imagen"]["tmp_name"]
        );
        $respuesta = ModeloHabitacion::mdlRegHabitacion($data);
        echo $respuesta;
    }


    static public function ctrInfoHabitacion($id)
    {
        $respuesta = ModeloHabitacion::mdlInfoHabitacion($id);
        return $respuesta;
    }



    static public function ctrEditHabitacion()
    {
        require "../modelo/habitacionModelo.php";
        if ($_FILES["imagen"]["name"] == "") {
            $data = array(
                "id" => $_POST["idHabitacion"],
                "nombre" => $_POST["nombre"],
                "numero" => $_POST["numero"],
                "estadoA" => $_POST["estadoA"],
                "estadoC" => $_POST["estadoC"],
                "precio" => $_POST["precio"],
                "estadoO" => $_POST["estadoO"],
                "img" => "null"
            );
        } else {
            $data = array(
                "id" => $_POST["idHabitacion"],
                "nombre" => $_POST["nombre"],
                "numero" => $_POST["numero"],
                "estadoA" => $_POST["estadoA"],
                "estadoC" => $_POST["estadoC"],
                "precio" => $_POST["precio"],
                "estadoO" => $_POST["estadoO"],
                "imagen" => $_FILES["imagen"]["name"],
                "imagen_temp" => $_FILES["imagen"]["tmp_name"]
            );
        }
        ModeloHabitacion::mdlEditHabitacion($data);
        $respuesta = ModeloHabitacion::mdlEditHabitacion($data);
        echo $respuesta;
    }

    static public function ctrEliHabitacion()
    {
        require "../modelo/habitacionModelo.php";
        $id = $_POST["id"];
        $respuesta = ModeloHabitacion::mdlEliHabitacion($id);
        echo $respuesta;
    }

    static public function ctrCantidadHabitaciones()
    {
        $respuesta = ModeloHabitacion::mdlCantidadHabitaciones();
        return $respuesta;
    }
}
