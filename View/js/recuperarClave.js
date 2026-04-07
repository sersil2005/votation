const sendingPass = document.getElementById('form-sendingPass')
    const btninput = document.getElementById('btninput')

    sendingPass.addEventListener('submit', async (e) => {
      e.preventDefault()
      try {
        btninput.style.cursor = 'wait'
        btninput.disabled = true

        const user = document.getElementById('user').value

        const jsonHTML = {
          'user': user
        }

        //URL que envía el correo
        const res = await fetch('../Controler/sendingPass.php', {
          method: 'POST',
          headers: {
            'Content-type': 'application/json'
          },
          body: JSON.stringify(jsonHTML)
        })

        if (!res.ok) throw new Error('Error en el servidor')

        const data = await res.json()

        //const text = await res.text()
        //console.log("Respuesta bruta del servidor:", text)
        //const data = JSON.parse(text)
        //const dataInsert = await insert.json()

        if (data.status === 'error') {
          alert(data.message)
        } 
        if (data.status === 'errInsert') {
          console.log(data.message)
        } else if (data.status === 'success') {
          alert(data.message)
        } else if (data.status === 'err') {
          console.log(data.message)
        }
      } catch (err) {

        console.log('Error en el servidor: ', err)

      } finally {
        btninput.style.cursor = 'auto'
        btninput.disabled = false
      }
      //alert('Enviado el correo con éxito')
      //URL que inserta token en la base de datos
        /*const insert = await fetch('../Controler/passwordResetCll.php', {
          method: 'POST',
          headers: {
            'Content-type': 'application/json'
          },
          body: JSON.stringify(jsonHTML)
        })
        if (!insert.ok) throw new Error('Error en el servidor')

        //const text = await insert.text()
        //console.log("Respuesta bruta del servidor:", text)
        //const dataInsert = JSON.parse(text)

        const dataInsert = await insert.json()

        if (dataInsert.status === 'errInsert') {
          console.log(dataInsert.message)
        } else if (dataInsert.status === 'success') {
          console.log(dataInsert.message)
        } else if (dataInsert.status === 'err') {
          console.log(dataInsert.message)
        }*/

    })