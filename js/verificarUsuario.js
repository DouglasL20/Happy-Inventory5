document.querySelector('.formInicioSeccion').addEventListener('submit', function(e) {
    e.preventDefault();
     const formData = new FormData(this);

    fetch('controller/userController.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        if (data === "Bienvenido") {
            alert(data);
            window.location.href = 'index.php';
        } else {
            document.getElementById('error').textContent = data;
        }
    });
});
