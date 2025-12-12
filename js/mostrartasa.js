
    const btnAbrir = document.getElementById('btnAsignarTasa');
    const btnCerrar = document.getElementById('btnCerrarModal');
    const modal = document.getElementById('miModalTasa');

    btnAbrir.addEventListener('click', () => {
        modal.classList.add('modal-visible');
    });

    btnCerrar.addEventListener('click', () => {
        modal.classList.remove('modal-visible');
    });

    modal.addEventListener('click', (e) => {
        if (e.target.id === 'miModalTasa') {
            modal.classList.remove('modal-visible');
        }
    });
