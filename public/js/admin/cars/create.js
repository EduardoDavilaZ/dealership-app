$(document).ready(function () {
    $('#createForm').on('submit', function (e) {
        e.preventDefault();

        if (!validateCreateForm()) return;

        let formData = new FormData(this);

        $.ajax({
            url: "/admin/car/store",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
            },

            success: function (data) {
                if (data.success) {
                    swal("Éxito", data.success, "success");
                    $('#createForm')[0].reset();
                }
                else if (data.error) {
                    swal("Error", data.error, "error");
                }
            },

            error: function () {
                swal("Error", "Error en el servidor", "error");
            }
        });
    });

});
function validateCreateForm() {
    $('.error-msg').remove();
    let isValid = true;

    function showError(element, message) {
        $('<span class="error-msg text-danger">'+message+'</span>').insertAfter(element);
        isValid = false;
    }

    let make  = $('#id_make');
    let model = $('#id_model');
    let color = $('#id_color');
    let year  = $('#year');
    let price = $('#price');

    if (!make.val()){
        showError(make, 'Debes seleccionar una marca');
    }

    if (!model.val()){
        showError(model, 'Debes seleccionar un modelo');
    }

    if (!color.val()){
        showError(color, 'Debes seleccionar un color');
    }

    let yearValue = parseInt(year.val());
    if (!year.val()){
        showError(year, 'El año es obligatorio');
    }else if (yearValue < 1901 || yearValue > 2155){
        showError(year, 'Debe estar entre 1901 y 2155');
    }

    let priceValue = parseFloat(price.val());
    if (!price.val()){
        showError(price, 'El precio es obligatorio');
    } else if (priceValue < 500 || priceValue > 999999){
        showError(price, 'Debe estar entre 500 y 999999');
    }

    return isValid;
}
