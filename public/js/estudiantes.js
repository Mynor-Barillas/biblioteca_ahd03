$(document).ready(function () {
    document.querySelectorAll('.btn-danger').forEach(function (button) {
        button.addEventListener('click', function (e) {
            e.preventDefault();

            const id = this.getAttribute('id');

            Swal.fire({
                title: "¿Estas seguro de eliminar este registro?",
                text: "Los datos eliminados no se pueden recuperar",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Confirmar",
                cancelButtonText: "Cancelar"
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href=`eliminarEstudiante/${id}`;
                }
            });
        })
    })

    document.querySelectorAll('.form-actu').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            Swal.fire({
                title: "¿Estas seguro de actualizar los datos?",
                text: "Se sobreescribiran los datos actuales",
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Confirmar",
                cancelButtonText: "Cancelar"
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });

        })
    })

});

