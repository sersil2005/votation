/*document.addEventListener('DOMContentLoaded', function () {
    alert("¡Tus datos no estan guardados. Por favor regístrate.!");
  });

  //Dejo esto, pero como que no funciona
  pass = document.getElementById('txtPass').value
  passVerified = document.getElementById('txtPassVerification').value

  if(pass !== passVerified) {
    alert("¡LAS CONTRASEÑAS NO COINCIDEN!")
  }*/

  formCreate = document.getElementById('form-create')

  formCreate.addEventListener('submit', async (e) => {
    e.preventDefault()

    const name = document.getElementById('name').value
    const lastName = document.getElementById('lastName').value
    const user = document.getElementById('user').value
    const pass = document.getElementById('txtPass').value
    const passVerified = document.getElementById('txtPassVerification').value

    if (pass !== passVerified) {
      alert("¡LAS CONTRASEÑAS NO COINCIDEN!")
      return
    }

    //objeto que se enviará como JSON
    const datos = {
      name: name,
      lastName: lastName,
      user: user,
      pass: pass,
      passVerified: passVerified
    }

    console.log(datos)

    try {
      const response = await fetch('../Controler/CrearUsuarioController.php', {
        method: 'POST',
        headers: {
          'Content-type': 'application/json'
        },
        body: JSON.stringify(datos)
      })

      const data = await response.json()

      if (data.status === 'success') {
        alert(data.message)
        location.href = '../public/index.html'
      } else if (data.status === 'error') {
        alert(data.message)
      }

    } catch (error) {
      console.error('Error en el servidor:', error)
      alert('Error en el servidor')
    }
  })