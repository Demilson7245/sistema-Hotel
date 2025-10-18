<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <center>
        <h1>Gestión de Habitaciones</h1>
      </center>
    </div>
  </div>

  <div class="content">
    <div class="container-fluid">

      <!-- Botón + Buscador en la misma fila -->
      <div class="d-flex justify-content-between align-items-center mb-3">
        <button class="btn btn-success" onclick="MNuevoHabitacion()">Nueva Habitación</button>

        <!-- Buscador -->
        <input type="text" id="buscadorHabitacion" class="form-control w-50" placeholder="Buscar habitación...">
      </div>

      <!-- Contenedor de habitaciones -->
      <div class="row" id="contenedorHabitaciones">
        <?php
        $habitaciones = ControladorHabitacion::ctrInfoHabitaciones();
        foreach ($habitaciones as $key => $value) {
        ?>
          <div class="col-md-4 mb-4 habitacion-card">
            <div class="card shadow-sm border rounded h-100">
              <div class="card-body d-flex flex-column">

                <!-- Contenedor fijo de la imagen -->
                <div class="mb-3 text-center" style="height:200px; overflow:hidden;">
                  <img id="preview_<?php echo $value['id_habitacion']; ?>"
                    src="<?php echo $value['imagen']; ?>"
                    alt="Imagen habitación"
                    style="width:100%; height:100%; object-fit:cover; border-radius:10px;">
                </div>

                <!-- Datos -->
                <div class="mb-0 nombre"><strong>Nombre:</strong> <?php echo $value["nombre"]; ?></div>
                <div class="mb-0 numero"><strong>Número:</strong> <?php echo $value["numero"]; ?></div>
                <div class="mb-0"><strong>Aire:</strong>
                  <?php echo ($value["aire"] == "1") ? '<span class="badge badge-success">Si</span>' : '<span class="badge badge-danger">No</span>'; ?>
                </div>
                <div class="mb-0"><strong>Cuenta Netflix:</strong>
                  <?php echo ($value["cuenta"] == "1") ? '<span class="badge badge-success">Si</span>' : '<span class="badge badge-danger">No</span>'; ?>
                </div>
                <div class="mb-0"><strong>Precio:</strong> <?php echo $value["precio"]; ?></div>
                <div class="mb-3"><strong>Ocupado:</strong>
                  <?php echo ($value["ocupado"] == "1") ? '<span class="badge badge-success">Si</span>' : '<span class="badge badge-danger">No</span>'; ?>
                </div>

                <!-- Botones siempre abajo -->
                <div class="mt-auto text-center">
                  <button class="btn btn-secondary btn-sm" onclick="MEditHabitacion(<?php echo $value['id_habitacion']; ?>)">
                    <i class="fas fa-edit"></i> Editar
                  </button>
                  <button class="btn btn-danger btn-sm" onclick="MEliHabitacion(<?php echo $value['id_habitacion']; ?>)">
                    <i class="fas fa-trash"></i> Eliminar
                  </button>
                </div>
              </div>
            </div>
          </div>
        <?php
        } // cierre foreach
        ?>
      </div>
    </div>
  </div>
</div>