function MNuevoHabitacion() {
    $("#modal-xl").modal("show");

    var obj = ""
    $.ajax({
        type: "POST",
        url: "vista/habitacion/FNuevoHabitacion.php",
        data: obj,
        success: function (data) {
            $("#content-xl").html(data)
        }
    })
}

function regHabitacion() {
    var formData = new FormData($("#FRegHabitacion")[0])
    $.ajax({
        type: "POST",
        url: "controlador/habitacionControlador.php?ctrRegHabitacion",
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        success: function (data) {

            console.log(data)

            if (data === "ok") {
                Swal.fire({
                    icon: "success",
                    showConfirmButton: false,
                    title: "Habitacion a sido registrada",
                    timer: 1000
                })
                setTimeout(function () {
                    location.reload()
                }, 1200)
            } else {
                Swal.fire({
                    title: "ERROR!",
                    icon: "error",
                    showConfirmButton: false,
                    timer: 1000
                })
            }

        }
    })
}


function MEditHabitacion(id) {
    $("#modal-xl").modal("show");

    var obj = ""
    $.ajax({
        type: "POST",
        url: "vista/habitacion/FEditHabitacion.php?id=" + id,
        data: obj,
        success: function (data) {
            $("#content-xl").html(data)
        }
    })
}

function editHabitacion() {
    var formData = new FormData($("#FEditHabitacion")[0])

    $.ajax({
        type: "POST",
        url: "controlador/habitacionControlador.php?ctrEditHabitacion",
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        success: function (data) {

            console.log(data)

            if (data = "ok") {
                Swal.fire({
                    icon: "success",
                    showConfirmButton: false,
                    title: "Se cambio con exito",
                    timer: 1000
                })
                setTimeout(function () {
                    location.reload()
                }, 1200)
            } else {
                Swal.fire({
                    title: "ERROR!",
                    icon: "error",
                    showConfirmButton: false,
                    timer: 1000
                })
            }

        }
    })

}

function MEliHabitacion(id) {
    var obj = {
        id: id
    }
    Swal.fire({
        title: "Esta seguro de eliminar esta habitacion",
        showDenyButton: true,
        showCancelButton: false,
        confirmButtonText: 'Confirmar',
        denyButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: "POST",
                url: "controlador/habitacionControlador.php?ctrEliHabitacion",
                data: obj,
                success: function (data) {
                    if (data == "ok") {
                        Swal.fire({
                            icon: "success",
                            showConfirmButton: false,
                            title: "La habitacion a sido Eliminada",
                            timer: 1000
                        })
                        setTimeout(function () {
                            location.reload()
                        }, 1200)
                    }
                    else {
                        Swal.fire({
                            title: "ERROR!",
                            icon: "error",
                            Text: "La habitacion no puso ser eliminado",
                            showConfirmButton: false,
                            timer: 10000
                        })
                    }
                }
            })
        }
    })
}

// Buscador de habitaciones
document.addEventListener("DOMContentLoaded", function () {
    const buscador = document.getElementById("buscadorHabitacion");
    const habitaciones = document.querySelectorAll(".habitacion-card");

    buscador.addEventListener("keyup", function () {
        let filtro = this.value.toLowerCase();

        habitaciones.forEach(function (card) {
            let nombre = card.querySelector(".nombre").innerText.toLowerCase();
            let numero = card.querySelector(".numero").innerText.toLowerCase();

            if (nombre.includes(filtro) || numero.includes(filtro)) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }
        });
    });
});
