<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-light" style="background-color: #ff704d; color: white;">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button" style="color: white;"><i class="fas fa-bars"></i></a>
      </li>
      <!-- <li class="nav-item nav-link">
        <span class="badge badge-danger" id="comunicacionSiat">Desconectado</span>
      </li> -->
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button" style="color: white;">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
    </ul>
  </nav>

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-color: #333;">
  <div class="sidebar">
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="assest/dist/img/user_default.png" class="img-circle elevation-2" alt="User Image">
      </div>
<div class="info">
  <a href="
    <?php 
      // Redirige según el perfil del usuario
      if ($_SESSION["perfil"] === "Administrador") {
        echo "inicio"; // Ruta para Administrador
      } elseif ($_SESSION["perfil"] === "Personal de Venta") {
        echo "inicio2"; // Ruta para Personal de Venta
      } elseif ($_SESSION["perfil"] === "Encargado de Almacen") {
        echo "inicio3"; // Ruta para Encargado de Almacén
      }
    ?>" 
    class="d-block" id="usuarioLogin" style="color: white;">
    <?php echo $_SESSION["login"]; ?>
  </a>
  <input type="hidden" id="idUsuario" name="idUsuario" value="<?php echo $_SESSION["idUsuario"]; ?>">
</div>

    </div>

    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <?php if ($_SESSION["perfil"] === "Administrador"): ?>
          <!-- Administrador: Mostrar todas las opciones -->
          <li class="nav-item">
            <a href="#" class="nav-link" style="color: white;">
              <i class="nav-icon fas fa-user"></i>
              <p>Gestionar Usuarios <i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
              <a href="VRol" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Rol de usuarios</p>
                </a>
                <a href="VUsuario" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Lista de usuarios</p>
                </a>
              </li>
            </ul>
          </li>
        <?php endif; ?>

        <?php if ($_SESSION["perfil"] === "Administrador" || $_SESSION["perfil"] === "Personal de Venta"): ?>
          <!-- Gestionar Ventas -->
          <li class="nav-item">
            <a href="#" class="nav-link" style="color: white;">
            <i class="nav-icon fas fa-receipt"></i>
              <p>Gestionar Ventas <i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="#" class="nav-link" style="color: #FF7043;">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Lista de Ventas</p>
                </a>
              </li>
            </ul>
          </li>
        <?php endif; ?>

        <?php if ($_SESSION["perfil"]  === "Personal de Venta" ): ?>
          <!-- Gestionar Ventas -->
          <li class="nav-item">
            <a href="#" class="nav-link" style="color: white;">
            <i class="nav-icon fas fa-cubes"></i>
              <p>Inventario <i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="#" class="nav-link" style="color: #FF7043;">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Listar producto</p>
                </a>
              </li>
            </ul>
          </li>
        <?php endif; ?>
  

        <?php if ($_SESSION["perfil"] === "Administrador" || $_SESSION["perfil"] === "Encargado de Almacen" ): ?>
          <!-- Gestionar Inventario -->
          <li class="nav-item">
            <a href="#" class="nav-link" style="color: white;">
              <i class="nav-icon fas fa-cubes"></i>
              <p>Gestionar Inventario <i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="#" class="nav-link" style="color: #FF7043;">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Lista de Productos</p>
                </a>
              </li>
            </ul>
          </li>
        <?php endif; ?>

        <?php if ($_SESSION["perfil"]  === "Encargado de Almacen" ): ?>
          <!-- Gestionar Ventas -->
          <li class="nav-item">
            <a href="#" class="nav-link" style="color: white;">
              <i class="nav-icon fas fa-receipt"></i>
              <p>Ventas <i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="#" class="nav-link" style="color: #FF7043;">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Listar ventas</p>
                </a>
              </li>
            </ul>
          </li>
        <?php endif; ?>

        <!-- Salir -->
        <li class="nav-item">
          <a href="salir" class="nav-link" style="color: #ff704d;">
            <i class="fas fa-sign-out-alt nav-icon"></i>
            <p>Salir</p>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</aside>
