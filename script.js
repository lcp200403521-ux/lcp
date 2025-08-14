document.getElementById('formulario').addEventListener('submit', function(e) {
  e.preventDefault();
  const formData = new FormData(this);

  fetch('registro.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.text())
  .then(data => {
    document.getElementById('mensaje').textContent = data;
    this.reset();
  })
  .catch(err => {
    document.getElementById('mensaje').textContent = 'Error al registrar.';
  });
});
