// CONFIRMACIÓN DE ACCIONES

// Muestra una ventana de confirmación antes de eliminar un registro
function confirmarEliminacion() {
    return confirm("¿Estás seguro de que deseas eliminar este elemento?");
}

// MENSAJES TEMPORALES

// Oculta automáticamente los mensajes informativos tras unos segundos
document.addEventListener("DOMContentLoaded", function () {
    const mensajes = document.querySelectorAll(".mensaje");

    mensajes.forEach(function (mensaje) {
        setTimeout(function () {
            mensaje.style.display = "none";
        }, 3000);
    });
});

// VALIDACIÓN BÁSICA DE FORMULARIOS

// Valida formularios simples antes de enviarlos
function validarFormulario(form) {

    const inputs = form.querySelectorAll("input[required], textarea[required]");
    let valido = true;

    inputs.forEach(function (input) {
        if (input.value.trim() === "") {
            input.style.border = "1px solid red";
            valido = false;
        } else {
            input.style.border = "1px solid #ccc";
        }
    });

    if (!valido) {
        alert("Por favor, rellena todos los campos obligatorios.");
    }

    return valido;
}

// EFECTOS VISUALES SIMPLES

// Resalta filas de tablas al pasar el ratón
document.addEventListener("DOMContentLoaded", function () {
    const filas = document.querySelectorAll("table tr");

    filas.forEach(function (fila, index) {
        if (index !== 0) { // Ignorar cabecera
            fila.addEventListener("mouseover", function () {
                fila.style.backgroundColor = "#f0f0f0";
            });

            fila.addEventListener("mouseout", function () {
                fila.style.backgroundColor = "";
            });
        }
    });
});
