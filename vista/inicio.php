  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="row mb-2">
</div><!-- /.row -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assest/dist/css/inicio.css">
</head>

<body>
    <div class="header">
        <h1>Residencial Guzman</h1>
        <p>Bienvenido <?php echo $_SESSION['login']; ?></p>
    </div>
    <!-- Main content -->
    <div class="content">
        <h2>Funciones disponibles como Administrador</h2>
        <ul>
            <li>
                <h3>Gestionar Residentes</h3>
                <div class="description">
                    <p>Como administrador, puedes:</p>
                    <ul>
                        <li>Agregar nuevos residentes y asignarles unidades.</li>
                        <li>Modificar o eliminar información de residentes.</li>
                        <li>Revisar el historial de pagos o incidencias de cada residente.</li>
                        <li>Delegar responsabilidades a encargados de áreas específicas.</li>
                    </ul>
                </div>
            </li>
            <li>
                <h3>Gestionar Pagos</h3>
                <div class="description">
                    <p>Como administrador, puedes:</p>
                    <ul>
                        <li>Registrar y revisar pagos realizados por los residentes.</li>
                        <li>Emitir reportes de pagos diarios, semanales o mensuales.</li>
                        <li>Controlar descuentos, cuotas especiales o sanciones.</li>
                        <li>Designar a personal para la gestión de cobros y pagos.</li>
                    </ul>
                </div>
            </li>
            <li>
                <h3>Gestionar Inventario y Servicios</h3>
                <div class="description">
                    <p>Como administrador, puedes:</p>
                    <ul>
                        <li>Registrar materiales, servicios y suministros del residencial.</li>
                        <li>Actualizar disponibilidad de recursos o espacios comunes.</li>
                        <li>Eliminar recursos que ya no se utilizan.</li>
                        <li>Asignar a personal específico para supervisión y mantenimiento.</li>
                    </ul>
                </div>
            </li>
        </ul>
    </div>
</body>
</html>
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->