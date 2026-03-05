document.addEventListener("DOMContentLoaded", () => {
    document.addEventListener("click", (e) => {
        deleteCar(e);
        editCar(e);
    });
});

function deleteCar(e) {
    const btn = e.target.closest(".btn-destroy");
    if (!btn) return;

    let id = btn.getAttribute("data-car-id");
    let token = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");

    swal({
        icon: "warning",
        title: "¿Eliminar coche?",
        text: "Esta acción no se puede deshacer",
        buttons: {
            cancel: "Cancelar",
            confirm: "Eliminar"
        },
        dangerMode: true,
    })
    .then((result) => {
        if (!result) return;

        $.ajax({
            url: "/admin/car/delete",
            type: "POST",
            data: {
                id: id,
                _token: token,
                _method: "DELETE"
            },

            success: (data) => {
                if (data.success) {
                    swal("Eliminado", data.success, "success")
                    btn.closest("tr").remove();
                }
                else if (data.error) {
                    swal("Error", data.error, "error");
                }
            },

            error: () => {
                swal("Error", "Problema en el servidor", "error");
            }
        });
    });
}

function editCar(e){
    const btn = e.target.closest(".btn-edit");
    if (!btn) return;

    e.preventDefault();

    let id = btn.dataset.carId;

    $.ajax({
        url: "/admin/car/edit",
        type: "POST",
        data: {
            id: id,
            _token: document.querySelector('meta[name="csrf-token"]').content
        },
        success: (response) => {
            window.location.href = response.redirect;
            //document.body.innerHTML = response;
        },
        error: (error) => {
            console.error(error.responseText);
        }
    });
}
