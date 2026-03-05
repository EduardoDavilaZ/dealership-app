document.addEventListener("DOMContentLoaded", () => {
    document.getElementById("editForm").addEventListener("submit", updateCar);
});

function updateCar(e){
    e.preventDefault();
    if (!validateUpdateForm()) return;

    let carData = new FormData(e.target);

    $.ajax({
        url: "/car/update",
        type: "PUT",
        data: carData,
        processData: false,
        contentType: false,
        headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
        },

        success: (data) => {
            if (data.success){
                swal({
                    title: "¡Actualizado!",
                    text: data.success,
                    icon: "success",
                    buttons: {
                        stay: {
                            text: "Seguir editando ...",
                            value: "stay"
                        },
                        list: {
                            text: "Volver al CRUD",
                            value: "list"
                        }
                    }
                })
                .then((value) => {
                    if (value === "list") {
                        window.location.href = "/admin/list_cars";
                    }

                    if (value === "stay") {
                        location.reload();
                    }
                });
            }
            else if(data.error){
                swal("Error", data.error, "error");
            }
        },

        error: () => {
            swal("Error", "Error en el servidor", "error");
        }
    });
}

function validateUpdateForm() {

    document.querySelectorAll('.error-msg').forEach(e => e.remove());

    let isValid = true;
    const regex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/;

    function showError(input, message) {
        let span = document.createElement('span');
        span.className = 'error-msg';
        span.style.color = 'red';
        span.textContent = message;
        input.parentNode.insertBefore(span, input.nextSibling);
        isValid = false;
    }

    let make  = document.getElementById('make');
    let model = document.getElementById('model');
    let color = document.getElementById('color');
    let year  = document.getElementById('year');
    let price = document.getElementById('price');

    if (!make.value.trim()) {
        showError(make, 'La marca es obligatoria');
    } else if (!regex.test(make.value)) {
        showError(make, 'La marca solo puede contener letras');
    } else if (make.value.length > 50) {
        showError(make, 'Máximo 50 caracteres');
    }

    if (!model.value.trim()) {
        showError(model, 'El modelo es obligatorio');
    } else if (!regex.test(model.value)) {
        showError(model, 'El modelo solo puede contener letras');
    } else if (model.value.length > 50) {
        showError(model, 'Máximo 50 caracteres');
    }

    if (!color.value.trim()) {
        showError(color, 'El color es obligatorio');
    } else if (!regex.test(color.value)) {
        showError(color, 'El color solo puede contener letras');
    } else if (color.value.length > 20) {
        showError(color, 'Máximo 20 caracteres');
    }

    let yearValue = parseInt(year.value);
    if (!year.value){
        showError(year, 'El año es obligatorio');
    } else if (!Number.isInteger(yearValue)) {
        showError(year, 'Debe ser un número entero');
    } else if (yearValue < 1901 || yearValue > 2155) {
        showError(year, 'Debe estar entre 1901 y 2155');
    }

    let priceValue = parseFloat(price.value);
    if (!price.value) showError(price, 'El precio es obligatorio');
    else if (isNaN(priceValue)) showError(price, 'Debe ser un número válido');
    else if (priceValue < 500 || priceValue > 999999) showError(price, 'Debe estar entre 500 y 999999');

    return isValid;
}
