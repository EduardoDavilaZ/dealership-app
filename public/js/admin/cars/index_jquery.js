$(document).ready(function () {

    // Añadir clase
    $("button#active-all").click(function () {
        $("table.table tbody tr").addClass("active");
    });

    // Alternar clases en el primero
    $("button#delete-first").click(function () {
        $("table.table tbody tr")
            .first()
            .removeClass("focused")
            .toggleClass("delete", "focused");
    });


    // Alternar clases en el último
    $("button#delete-last").click(function () {
        $("table.table tbody tr")
            .last()
            .toggleClass("delete");
    });


    // Subir 2 niveles Volkswagen id 9
    $("button.btn-edit[data-car-id='9']").parent().parent().addClass('focused');
    //$("button.btn-edit").filter((i, el) => $(el).attr("data-car-id") == "9").first();


    // Peugeot = id 12
    $("table.table tbody tr:contains('12')").addClass("focused");


    // Seleccionar coches Ford hacia abajo con find
    $("table.table").find('tbody tr')
                    .filter((i, tr) => $(tr).text().includes("Ford"))
                    .addClass("selected");



    // Seleccionar coches Toyota hacia abajo con find
    $("table.table").find("tbody tr")
                    .filter((i, tr) => $(tr)
                    .text()
                    .includes("Toyota"))
                    .addClass("focused")
                    .siblings();



    // Añade clase btn-warning a los botones dentro del mismo li de #delete-first
    $("button#delete-first").closest("li")
                            .find("button")
                            .addClass("btn-warning");


    $(document).keydown(function (e) {
        if (e.key === "a") {
            $("table.table tbody tr").toggleClass("active");
        }
    });

    $(document).mousemove(function () {
        $("#delete-last").toggleClass("bg-success");
    });

    $("a#btn-create").mouseenter(function () {
        $(this).addClass('bg-success');
    });

    $("a#btn-create").mouseleave(function () {
        $(this).removeClass('bg-success');
    });
});
