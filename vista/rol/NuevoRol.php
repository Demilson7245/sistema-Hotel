<form action="" id="FRegRol">
    <div class="modal-header bg-primary">
        <h4 class="modal-title">Registro de Rol</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
    <div class="form-group">
            <label for="">CARGO</label>
            <input type="text" class="form-control form-control-border" placeholder="" name="cargo" id="cargo">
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
      regRol(); // Función para manejar el registro del usuario
    }
  });
  

});
</script>
