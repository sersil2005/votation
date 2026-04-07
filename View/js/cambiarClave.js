const formChancePass = document.getElementById('form-chancePass')

        formChancePass.addEventListener('submit', async (e) => {
            e.preventDefault()

            const urlToken = new URLSearchParams(window.location.search)
            const user = document.getElementById('user').value
            const pass = document.getElementById('pass').value
            const confirmPass = document.getElementById('confirmPass').value

            dataUser = {
                //'user': user,
                'password': confirmPass,
                'token': urlToken.get('token')
            }

            try {
                btninput.style.cursor = 'wait'
                btninput.disabled = true

                if (user === '' || pass === '' || confirmPass === '') {
                    alert('No has escrito nada en las entradas de texto')
                    btninput.style.cursor = 'auto'
                    btninput.disabled = false
                    return
                }
                if (pass !== confirmPass) {
                    alert('Las contraseñas no coinciden')
                    btninput.style.cursor = 'auto'
                    btninput.disabled = false
                    return
                }

                const send = await fetch('../Controler/updatePassCll.php', {
                    method: 'POST',
                    headers: {
                        'Content-type': 'application/json'
                    },
                    body: JSON.stringify(dataUser)
                })

                if (!send.ok) throw new Error("Error en el servidor");

                const resSend = await send.json()

                if (resSend.status === 'chaceSuccess') {
                    alert(resSend.message);
                } else if (resSend.status === 'chanceError') {
                    alert(resSend.message)
                }else if (resSend.status === 'validateError') {
                    alert(resSend.message)
                }else if (resSend.status === 'error') {
                    console.log(resSend.message)
                }

            } catch (err) {
                console.log('Error en el servidor: ', err.message);
            } finally {
                btninput.style.cursor = 'auto'
                btninput.disabled = false
            }
        })