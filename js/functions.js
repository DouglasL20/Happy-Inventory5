function confirmarEliminacion(formulario) {
    Swal.fire({
        title: "Desea registrar la venta?",
        text: "Esta venta sera guardada en la DB",
        icon: "warning",
        showCancelButton: true,
       
        confirmButtonColor: '#3085d6', 
        cancelButtonColor: '#d33',     

        confirmButtonText: "Si, Registrar Venta!",
        cancelButtonText: "No, cancelar!",
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire(
                "Venta Exitosa!",
                "Tu venta ha sido registrada.",
                "success"
            ).then(() => { 
                formulario.submit();
            });
        } else if (
            result.dismiss === Swal.DismissReason.cancel
        ) {
            Swal.fire(
                "Cancelar",
                "Venta cancelada!",
                "error"
            );
        }
    });
    
    return false; 
}