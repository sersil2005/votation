const edit = document.querySelector('.edit')
    let oneName = document.getElementById('name')
    let lastName = document.getElementById('lastName')
    let user = document.getElementById('user')
    let data = {}

    document.addEventListener('DOMContentLoaded', (e) => {
        const params = new URLSearchParams(window.location.search)

        data = {
            id: params.get('id'),
            name: params.get('name'),
            lastName: params.get('lastName'),
            user: params.get('user')
        }

        oneName.value = data.name
        lastName.value = data.lastName
        user.value = data.user

        console.log(data)

        //Código presente para validar si el administrador hace refresh en el navegador, se remite automáticamente al panel principal
        const [navigation] = performance.getEntriesByType('navigation')

        if (navigation && navigation.type === 'reload') {
            console.log('Página recargada')
            window.location.href = './panelAdministrativo.html'
        } else {
            console.log('Navegación normal');
        }
    })

    edit.addEventListener('click', async (e) => {
        e.preventDefault()

        let myData = {
            id: data.id,
            name: oneName.value,
            lastName: lastName.value,
            user: user.value
        }

        console.log('Enviando datos: ', myData)
        try {
            const res = await fetch('../Controler/editarAlumnos.php', {
                method: 'POST',
                headers: {
                    'Content-type': 'application/json'
                },
                body: JSON.stringify(myData)
            })

            if (!res.ok) throw new Error("Error en el servidor")

            const resData = await res.json()
            
            console.log(resData)

            if (resData.status === 'success') {
                alert(resData.message)
            } else if (resData.status === 'error') {
                console.log(resData.message)
            } else if (resData.status === 'errorData') {
                console.log(resData.message)
            }

        } catch (error) {
            console.error(error.message);
        }
    })