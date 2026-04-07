let alumnos = document.querySelector('.alumnos')
let partidoPolitico = document.querySelector('.partidoPolitico')
let cadidatoPolitico = document.querySelector('.cadidatoPolitico')
let votos = document.querySelector('.votos')
let formRegister = document.querySelector('.formRegister')
let ingreso = document.querySelector('.ingreso')
let btnAlumnos = document.getElementById('btn-alumnos')
let btnPartidoPolitico = document.getElementById('btn-partidoPolitico')
let btnCandidatoPolitico = document.getElementById('btn-candidatoPolitico')
let btnVotos = document.getElementById('btn-votos')
let btnAdd = document.querySelector('.add-buttom')
let btnCerrar = document.getElementById('btnCerrar')
const edit = document.getElementById('send')

btnAlumnos.addEventListener('click', () => {
    if (alumnos.style.display === 'flex') {
        alumnos.style.display = 'none'
        ingreso.style.display = 'flex'
    } else {
        alumnos.style.display = 'flex'
        partidoPolitico.style.display = 'none'
        cadidatoPolitico.style.display = 'none'
        votos.style.display = 'none'
        ingreso.style.display = 'none'
    }
})
btnPartidoPolitico.addEventListener('click', () => {
    if (partidoPolitico.style.display === 'flex') {
        partidoPolitico.style.display = 'none'
        ingreso.style.display = 'flex'
    } else {
        alumnos.style.display = 'none'
        partidoPolitico.style.display = 'flex'
        cadidatoPolitico.style.display = 'none'
        votos.style.display = 'none'
        ingreso.style.display = 'none'
    }
})
btnCandidatoPolitico.addEventListener('click', () => {
    if (cadidatoPolitico.style.display === 'flex') {
        cadidatoPolitico.style.display = 'none'
        ingreso.style.display = 'flex'
    } else {
        alumnos.style.display = 'none'
        partidoPolitico.style.display = 'none'
        cadidatoPolitico.style.display = 'flex'
        votos.style.display = 'none'
        ingreso.style.display = 'none'
    }
})
btnVotos.addEventListener('click', () => {
    if (votos.style.display === 'flex') {
        votos.style.display = 'none'
        ingreso.style.display = 'flex'
    } else {
        alumnos.style.display = 'none'
        partidoPolitico.style.display = 'none'
        cadidatoPolitico.style.display = 'none'
        votos.style.display = 'flex'
        ingreso.style.display = 'none'
    }
})

btnAdd.addEventListener('click', () => {
    formRegister.style.display = 'flex'
    alumnos.style.display = 'flex'
})
btnCerrar.addEventListener('click', (e) => {
    //formRegister.style.display = 'none'
    //alumnos.style.display = 'flex'
    ingreso.style.display = 'flex'
})

edit.addEventListener('click', async (e) => {
    e.preventDefault()

    const name = document.getElementById('name').value
    const lastName = document.getElementById('lastName').value
    const user = document.getElementById('user').value

    const dataUpdate = {
        'name': name,
        'lastName': lastName,
        'user': user
    }

    if (name === '' || lastName === '' || user === '') {
        alert('elementos vacios.')
        return
    }
    //Pendiente por fetch
    try {
        const send = await fetch('../Controler/addStudent.php', {
            method: 'POST',
            headers: {
                'Content-type': 'application/json'
            },
            body: JSON.stringify(dataUpdate)
        })

        if (!send.ok) throw new Error("Error en el servidor");

        const res = await send.json()

        if (res.status === 'success') {
            alert(res.message)
            formRegister.style.display = 'none'
            alumnos.style.display = 'none'
            ingreso.style.display = 'flex'
            cargarAlumnos()
        } else if (res.status === 'error') {
            alert(res.message)
        } else if (res.status === 'errorEmpty') {
            alert(res.message)
        } else if (res.status === 'errorMethod') {
            alert(res.message)
        } else if (res.status === 'errorCatch') {
            alert(res.message)
        }

    } catch (err) {
        console.log('Error en el servidor: ', err.message)
    }
})

//Codigo para mostrar los estudiantes que tengo en mi base de datos(No candidatos)
const tableAlumnos = document.querySelector('#tAlumnos')
//Variable ingreso
//const cadidatoPolitico = document.querySelector('.cadidatoPolitico')
//const formRegister = document.querySelector('.formRegister') 

const opciones = {
    method: 'POST'
}

//Variable de la api de fetch
let post = 'POST'

function cargarAlumnos() {
    fetch('../Controler/mostrarAlumnos.php', opciones)
        .then(res => res.json())
        .then(data => {
            let html = '';
            data.data.forEach(elemento => {
                html += `
                <tr>
                    <td>${elemento.id}</td>
                    <td>${elemento.nombre}</td>
                    <td>${elemento.apellido}</td>
                    <td>${elemento.usuario}</td>
                    <td><button class="danger" data-id="${elemento.id}">Eliminar</button></td>
                    <td><button class="edit" data-id="${elemento.id}"><a href=#>Editar</></button></td>
                </tr>`
            })
            tableAlumnos.innerHTML = html
        })
}

tableAlumnos.addEventListener('click', async (e) => {
    const botonDelete = e.target.closest('.danger')
    const botonEdit = e.target.closest('.edit')
    // let formRegister = document.getElementById('idFormRegister')
    const edit = document.querySelector('.edit')

    if (botonDelete) {
        const btnDelete = botonDelete.dataset.id
        // const btnEdit = boton.dataset.id
        // console.log('Id enviado: ', btnDelete);
        try {
            const res = await fetch('../Controler/eliminarAlumnos.php', {
                method: 'POST',
                headers: {
                    'Content-type': 'application/json'
                },
                body: JSON.stringify({ btnDelete })
            })

            if (!res.ok) throw new Error("Error en el servidor")

            const resSend = await res.json()

            // const text = await res.text()
            // if(!text){
            //     console.log('El servidor devolvió una respuesta vacía');
            //     return
            // }
            // console.log("Respuesta bruta del servidor:", text)

            // const resSend = JSON.parse(text)

            if (resSend.status === 'deleteSuccess') {
                alert(resSend.message);
                cargarAlumnos()
            } else if (resSend.status === 'error') {
                console.log(resSend.message)
            } else if (resSend.status === 'errorData') {
                console.log(resSend.message)
            }
        } catch (error) {
            console.error(error.message);
            console.log('tipo de error', error.name)
        }
        return
    }

    if (botonEdit) {

        const btnEdit = botonEdit.dataset.id

        console.log('Id editado: ', btnEdit)

        const res = await fetch('../Controler/eliminarAlumnos.php', {
            method: 'post',
            headers: {
                'Content-type': 'application/json'
            },
            body: JSON.stringify({ btnEdit })
        })

        if (!res.ok) throw new Error("Error en el servidor")

        const data = await res.json()
        console.log(data)

        const user = data.data

        // console.log(user.id)
        // console.log(user.nombre)
        // console.log(user.apellido)
        // console.log(user.usuario)

        const params = `id=${user.id}&name=${user.nombre}&lastName=${user.apellido}&user=${user.usuario}`

        window.location.href = `./editarEstudiantes.html?${params}`
    }

})
cargarAlumnos()


//Codigo para traer los partidos politicos asignados
const tableParty = document.getElementById('tParty')

fetch('../Controler/getPartyData.php', opciones)
    .then(res => res.json())
    .then(data => {
        html = ''
        data.data.forEach(element => {
            html += `
                <tr>
                    <td>${element.id}</td>
                    <td>${element.nombre}</td>
                    <td>${element.fechaDeCreaciaon}</td>
                    <td>${element.logotipo}</td>
                    <td>${element.nombres + ' ' + element.apellidos}</td>
                    <td>${element.fkAlumno}</td>
                </tr>`
            tableParty.innerHTML = html
        })
    })

//Codigo para traer los cadidatos de los partidos
const tableCandidate = document.getElementById('tCandidate')

fetch('../Controler/getPolicaCandidateData.php', opciones)
    .then(res => res.json())
    .then(data => {
        html = ''
        data.data.forEach(element => {
            html += `
                <tr>
                    <td>${element.id}</td>
                    <td>${element.nombres}</td>
                    <td>${element.apellidos}</td>
                </tr>`
        })
        tableCandidate.innerHTML = html
    })

//Codigo para traer los votos de los estudiantes
const tableVote = document.getElementById('tStudentVote')

fetch('../Controler/getStudentVote.php', opciones)
    .then(res => res.json())
    .then(data => {
        html = ''
        data.data.forEach(element => {
            html += `
                <tr>
                    <td>${element.id}</td>
                    <td>${element.nameStudent}</td>
                    <td>${element.nameParty}</td>
                </tr>`
        })
        tableVote.innerHTML = html
    })

//Está comentado debido a que no está en botón
//Metodo para agregar un candidato
// const formAdd = document.querySelector('.formRegister');

// formAdd.addEventListener('submit', function (e) {
//     e.preventDefault()
//     const name = document.getElementById('name').value
//     const lastName = document.getElementById('lastName').value

//     //Error: "Validar error, envía vacios"
//     const datos = {
//         name,
//         lastName
//     }
//     //Api fetch para el envío del form a php
//     fetch('../Controler/crearCandidatoCll.php', {
//         method: post,
//         headers: {
//             'Content-Type': 'application/json'
//         },
//         body: JSON.stringify(datos)
//     })
//         .then(res => res.json())
//         .then(data => {
//             if (data.status === 'success') {
//                 alert(data.message)
//             } else if (data.status === 'error') {
//                 alert(data.message)
//             }
//             window.location.reload()
//         })
//         .catch(err => {
//             console.error('Error en el servidor', err)
//         })
// })

const closeSesion = document.getElementById('btn-cerrar')

closeSesion.addEventListener('click', async (e) => {
    try {
        if (confirm('Desea cerrar sesion')) {
            const res = await fetch('../Controler/logOut.php', {
                method: 'post'
            })
            if (res.ok) {
                alert('Sesion finalizada.')
                window.location.href = '../public/index.html'
            }
        }
    } catch (error) {

    }
})


let timer
let minutes = 1 * 60 * 1000
const countMinutes = minutes

const logOutUser = async () => {
    try {
        const res = await fetch('../Controler/logOut.php?action=logout', {
            method: 'post'
        })
        if (res.ok) {
            alert('Sesion finalizada, vuelva a registrarse.')
            window.location.href = '../public/index.html'
        }
    } catch (err) {
        console.error(err)
    }
}
const resetTimer = () => {
    clearTimeout(timer)
    timer = setTimeout(logOutUser, countMinutes)
}

const events = ['mousemove', 'keydown', 'touchstart']

events.forEach(event => {
    document.addEventListener(event, resetTimer, true)
})

resetTimer()