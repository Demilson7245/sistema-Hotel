<?php
require_once "../../controlador/habitacionControlador.php";
require_once "../../modelo/habitacionModelo.php";

$id = $_GET["id"];
$habitaciones = ControladorHabitacion::ctrInfoHabitacion($id);
?>

<form action="" id="FEditHabitacion">
    <div class="modal-header bg-primary">
        <h4 class="modal-title">Edición de Habitacion</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>


    <div class="modal-body">
    <div class="row">
        <div class="col-md-4">
        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" class="form-control" name="nombre" id="nombre" value="<?php echo $habitaciones['nombre']; ?>" readonly>
            <input type="hidden" name="idHabitacion" value="<?php echo $habitaciones['id_habitacion']; ?>">
        </div>
        <div class="form-group">
            <label for="numero">Numero</label>
            <input type="number" class="form-control" name="numero" id="numero" value="<?php echo $habitaciones['numero']; ?>">
        </div>

        <div class="form-group">
            <label for="">Aire</label>
            <div class="row">
                <div class="col-sm-6">
                    <div class="custom-control custom-radio">
                        <input class="custom-control-input" type="radio" id="estadoActivo" name="estadoA" <?php if ($habitaciones['aire'] == "1") echo "checked"; ?> value="1">
                        <label for="estadoActivo" class="custom-control-label">Si</label>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="custom-control custom-radio">
                        <input class="custom-control-input" type="radio" id="estadoInactivo" name="estadoA" <?php if ($habitaciones['aire'] == "0") echo "checked"; ?> value="0">
                        <label for="estadoInactivo" class="custom-control-label">No</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="">Cuenta</label>
            <div class="row">
                <div class="col-sm-6">
                    <div class="custom-control custom-radio">
                        <input class="custom-control-input" type="radio" id="estadoCA" name="estadoC" <?php if ($habitaciones['cuenta'] == "1") echo "checked"; ?> value="1">
                        <label for="estadoCA" class="custom-control-label">Si</label>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="custom-control custom-radio">
                        <input class="custom-control-input" type="radio" id="estadoCI" name="estadoC" <?php if ($habitaciones['cuenta'] == "0") echo "checked"; ?> value="0">
                        <label for="estadoCI" class="custom-control-label">No</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label for="">Ocupado</label>
            <div class="row">
                <div class="col-sm-6">
                    <div class="custom-control custom-radio">
                        <input class="custom-control-input" type="radio" id="estadoOA" name="estadoO" <?php if ($habitaciones['ocupado'] == "1") echo "checked"; ?> value="1">
                        <label for="estadoOA" class="custom-control-label">Si</label>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="custom-control custom-radio">
                        <input class="custom-control-input" type="radio" id="estadoOI" name="estadoO" <?php if ($habitaciones['ocupado'] == "0") echo "checked"; ?> value="0">
                        <label for="estadoOI" class="custom-control-label">No</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label for="precio">precio</label>
            <input type="number" class="form-control" name="precio" id="precio" value="<?php echo $habitaciones['precio']; ?>">
        </div>
        </div>
        <div class="col-md-8">
        <div class="form-group">
            <label for="imagen" class="btn btn-secondary btn-block" style="width: 30%;">Subir imagen</label>
            <input type="file" class="form-control-file" name="imagen" id="imagen" onchange="previewImage(event)" style="display: none;">
            <center>
                <img id="preview" src="<?php echo $habitaciones['imagen']; ?>" alt="Vista previa de la imagen" style="display: block; max-width: 80%; margin-top: 20px;">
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
                editHabitacion(); // Función que procesa la edición del usuario
            }
        });


        $('#FEditHabitacion').validate({
            rules: {
                precio: {
                    required: true,
                    minlength: 2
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