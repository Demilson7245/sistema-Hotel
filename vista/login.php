<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assest/dist/css/login.css">
  <title>Ingresar al Sistema</title>
</head>
<body>
  <div class="login-container">
    <!-- Formulario de acceso -->
    <div class="login-form">
      <h1>Bienvenido</h1>
      <p>Fábrica de cerámica "LA GRAMPA"</p>
      <form action="" method="post">
        <div class="form-group">
          <input name="usuario" class="form-control" placeholder="Usuario" required>
        </div>
        <div class="form-group">
          <input name="password" type="password" class="form-control" placeholder="Contraseña" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Acceder</button>
        <?php
          $login = new ControladorUsuario();
          $login->ctrIngresoUsuario();
        ?>
      </form>
    </div>
    <!-- Imagen de cerámica -->
    <div class="login-image">
      <div class="login-image-text">La mejor calidad en cerámica</div>
    </div>
  </div>
</body>
</html>
