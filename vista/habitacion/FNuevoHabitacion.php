<form action="" id="FRegHabitacion">
  <div class="modal-header bg-primary">
    <h4 class="modal-title">Registro de Nueva Habitación</h4>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>

  <div class="modal-body">
    <div class="row">

      <!-- Columna izquierda: datos de la habitación -->
      <div class="col-md-4">
        <div class="form-group">
          <label for="">Nombre</label>
          <input type="text" class="form-control" name="nombre" id="nombre">
        </div>
        <div class="form-group">
          <label for="">Número</label>
          <input type="number" class="form-control" name="numero" id="numero">
        </div>
        <div class="form-group">
          <label for="">Aire</label>
          <select name="estadoA" id="estadoA" class="form-control">
            <option value="1">Si</option>
            <option value="0">No</option>
          </select>
        </div>
        <div class="form-group">
          <label for="">Cuenta</label>
          <select name="estadoC" id="estadoC" class="form-control">
            <option value="1">Si</option>
            <option value="0">No</option>
          </select>
        </div>
        <div class="form-group">
          <label for="">Ocupado</label>
          <select name="estadoO" id="estadoO" class="form-control">
            <option value="1">Si</option>
            <option value="0">No</option>
          </select>
        </div>
        <div class="form-group">
          <label for="">Precio</label>
          <input type="number" class="form-control" name="precio" id="precio">
        </div>
      </div>
      <!-- Columna derecha: imagen -->
      <div class="col-md-8">

        <!-- Vista previa de la imagen -->
        <div class="mt-3 text-center">

            <input type="file" class="form-control-file" name="imagen" id="imagen" style="display: none;" onchange="previewImage(event)">
            <label for="imagen" class="btn btn-secondary btn-block"  style="width: 30%;">Subir imagen</label>
            <center>
                <img id="preview" src="assest/dist/img/imagenes/product_default.png" alt="Vista previa de la imagen" style="display: block; max-width: 80%; margin-top: 20px;">
            </center>

        </div>
      </div>

    </div>
  </div>

  <div class="modal-footer justify-content-between">
    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
    <button type="submit" class="btn btn-primary">Guardar</button>
  </div>
</form>

<script>
  function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function() {
      var output = document.getElementById('preview');
      output.src = reader.result;
      output.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
  }
</script>


<script>
  $(function() {
    $.validator.setDefaults({
      submitHandler: function() {
        regHabitacion(); // Función para manejar el registro del cliente
      }
    });


    $('#FRegHabitacion').validate({
      rules: {
        nombre: {
          required: true,
          minlength: 4,
        },
        precio: {
          required: true,
          minlength: 2,
        },
      },
      errorElement: 'span',
      errorPlacement: function(error, element) {
        error.addClass('invalid-feedback');
        element.closest('.form-group').append(error);
      },
      highlight: function(element, errorClass, validClass) {
        $(element).addClass('is-invalid');
      },
      unhighlight: function(element, errorClass, validClass) {
        $(element).removeClass('is-invalid');
      }
    });
  });
</script>