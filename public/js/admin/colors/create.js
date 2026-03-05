$(window).on("load", function () {
    console.log("Vista cargada");

    const form = $("form#form-color");
    var preview = $("div#color-preview");;

    $("input#code").change(function () {
        let code = this.value;

        if (code.length > 0) {
            preview.css("background-color", code);
            preview.text(code);
        }
    });

    form.submit(function (e) {
        e.preventDefault();
        let formThis = this;

        swal({
            title: "Procesando solicitud",
            text: "Espere please...",
            icon: "info",
            buttons: false,
            closeOnClickOutside: false,
            closeOnEsc: false
        });

        setTimeout(function () {
            swal({
                title: "Éxito",
                text: "Color  añadido",
                icon: "success",
                button: false,
                timer: 1500
            });
            formThis.reset();
        }, 2000);
    });
});
