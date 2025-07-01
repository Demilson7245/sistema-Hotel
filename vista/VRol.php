
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">

      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
      <div class="card">
            <div class="card-header">
                <h3 class="card-title">Lista de Rol registrados</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
             <table id="example1" class="table table-bordered table-striped">
                  
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Rol</th>
                    <td>
                        <button class="btn btn-warning" style="width: 100%;" onclick="MNuevoRol()">Nuevo</button>
                    </td>
                  </tr>
                </thead>
                
                <tbody>
                    <?php 
                    $rol=ControladorRol::ctrInfoRols();
                    // var_dump($producto);
                    foreach ($rol as $key => $value) {
                    ?>
                    <tr>
                        <td><?php echo $value["id"];?></td>
                        <td><?php echo $value["usuario"];?></td>
                        

                  
                        <td>
                            <div class="btn-group" style="width: 100%;">
                                <button class="btn btn-info"  style="width: 50%;" onclick="MVerRol(<?php echo $value["id_producto"];?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-secondary"  style="width: 50%;" onclick="MEditRol(<?php echo $value["id_producto"];?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-danger" style="width: 50%;" onclick="MEliRol(<?php echo $value["id_producto"];?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php
                    }
                    ?>

                </tbody>
             </table>
            </div>
              <!-- /.card-body -->
       </div>
            <!-- /.card -->
       </div>
        <!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

