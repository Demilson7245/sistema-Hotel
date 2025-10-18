<form action="" id="FRegCliente">
    <div class="modal-header bg-primary">
        <h4 class="modal-title">Registro de Nuevo Cliente</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
    <div class="form-group">
            <label for="">Nombre</label>
            <input type="text"  placeholder="" name="nombre" id="nombre">
            <label for="">CI</label>
            <input type="text"  placeholder="" name="ci" id="ci">
    </div>
    <div class="form-group">
            <label for="">Año</label>
            <input type="text"  placeholder="" name="nombre" id="nombre">
            <label for="">Hora</label>
            <input type="text"  placeholder="" name="ci" id="ci">
            <label for="">Hora</label>
            <input type="text"  placeholder="" name="ci" id="ci">
            <label for="">Hora</label>
            <input type="text"  placeholder="" name="ci" id="ci">
    </div>
        <div class="form-group">

            <label for="">Observacion</label>
            <textarea id="observacion" name="observacion"  class="form-control" rows="5" placeholder="Escribe aquí la Observacion..."></textarea>
        </div>
        
</div>
    </div>
    <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </div>
</form>

<script>
$(function () {
  $.validator.setDefaults({
    submitHandler: function () {
      regCliente(); // Función para manejar el registro del cliente
    }
  });
  

  $('#FRegCliente').validate({
    rules: {
      nombre: {
        required: true,
        minlength: 8,
      },
      ci: {
        required: true,
        minlength: 7,
      },
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
});
</script>
