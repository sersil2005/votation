document.querySelector('form').addEventListener('submit', function(e) {
        e.preventDefault()
        
        const form = e.target
        const usuario = form.usuario.value
        const clave = form.clave.value
        const error = document.querySelector('.error p')

        fetch(form.action, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
          },
          body: `usuario=${encodeURIComponent(usuario)}&clave=${encodeURIComponent(clave)}`
        })
        .then(response => response.json())
        .then(data => {
          if(data.success) {
            window.location.href = '../View/panelAdministrativo.html'

          }else{
            error.textContent = data.message
            error.parentElement.style.display = 'flex'
          }
        })
        .catch(err => {
          error.textContent = 'Error en la conexion'
          error.parentElement.style.display = 'flex';
          console.error(err);
        })
      })