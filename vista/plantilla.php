<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>RESIDENCIAL GUZMAN</title>

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="assest/plugins/fontawesome-free/css/all.min.css">

  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="assest/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">

  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="assest/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  
  <!-- Theme style -->
  <link rel="stylesheet" href="assest/dist/css/adminlte.min.css">
  <link rel="icon" href="#">
  
  <!-- DataTables -->
  <link rel="stylesheet" href="assest/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="assest/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="assest/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  
  <!-- Daterange picker -->
  <link rel="stylesheet" href="assest/plugins/daterangepicker/daterangepicker.css">

  <!-- Summernote -->
  <link rel="stylesheet" href="assest/plugins/summernote/summernote-bs4.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

<?php 
if(isset($_SESSION["ingreso"]) && $_SESSION["ingreso"]=="ok"){
  if(isset($_GET["ruta"])){

    if($_GET["ruta"]=="inicio"||
       $_GET["ruta"]=="salir"||
       $_GET["ruta"]=="inicio2"||
       $_GET["ruta"]=="VHuespe"||
       $_GET["ruta"]=="VHabitaciones"||
       $_GET["ruta"]=="VUsuario"){
        
        include "asideMenu.php";
        include $_GET["ruta"].".php";
        include "footer.php";
    }

  }else{
    include "vista/login.php";
  }
}else{
  include "vista/login.php";
}
?>

</div><!-- ./wrapper -->
</body>
</html>
