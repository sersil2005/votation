//boton que abre la modal info
    const btnInfo = document.getElementById('btnInfo')
    //boton que cierra la modal info
    const btnClose = document.getElementById('btnClose')
    //info del modal
    const infoDatos = document.querySelector('.infoDatos')
    //boton que abre la modal voto
    const btnVoto = document.getElementById('btnVoto');
    //boton que cierra la modal voto
    const Close = document.querySelector('#close');
    //modal voto
    const modalVoto = document.querySelector('.modalVotar')

    let styleInfoOpen

    btnInfo.addEventListener('click', function() {
        styleInfoOpen = infoDatos.style.display = "flex"
        btnVoto.disabled = true
        btnVoto.style.cursor = 'auto'
    })
    btnClose.addEventListener('click', function() {
        let styleInfoClose = infoDatos.style.display = "none"
        btnVoto.disabled = false
        btnVoto.style.cursor = 'pointer'
    })
    btnVoto.addEventListener('click', function() {
        modalVoto.style.display = "flex"
        btnInfo.disabled = true
        btnInfo.style.cursor = 'auto'
    })
    Close.addEventListener('click', function() {
        modalVoto.style.display = "none"
        btnInfo.disabled = false
        btnInfo.style.cursor = 'pointer'
    });

    //Boton Votar


    document.addEventListener('DOMContentLoaded', () => {
        const politicaParty = document.getElementById('partidoPolitico')
        const candidate = document.getElementById('candidatePolitic')

        //Cargar partidos
        fetch('../Controler/politicaPartyCll.php')
            .then(res => res.json())
            .then(data => {
                if (data.success && Array.isArray(data.data)) {
                    data.data.forEach(party => {
                        const option = document.createElement('option')
                        option.value = party.id
                        option.textContent = party.nombre
                        politicaParty.appendChild(option)
                    })
                }
            })
            .catch(err => console.error('Error al cargar partidos: ', err))

        politicaParty.addEventListener('change', () => {
            const idPartido = politicaParty.value
            if (!idPartido) {
                candidate.value = ""
                return
            }

            fetch(`../Controler/politicaPartyCll.php?idPartido=${idPartido}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.data) {
                        const c = data.data
                        candidate.value = `${c.nombres} ${c.apellidos}`
                    } else {
                        candidate.value = ''
                    }
                })
                .catch(
                    err => console.error('Error al cargar candidatos', err)
                )
        })


        //Envío de la votación al servidor
        const studentId = document.getElementById('idEstudiante').value
        const politicalParty = document.getElementById('partidoPolitico').value
        const send = document.getElementById('send')

        send.addEventListener('click', (e) => {
            e.preventDefault()

            if (candidate.value === '') {
                alert('Por favor selecciona un partido político')
                return
            }

            //traer el id del partido politico
            const idPoliticalParty = politicaParty.value

            //Envío del voto al backend
            fetch('../Controler/voteCll.php', {
                    method: 'POST',
                    body: new URLSearchParams({
                        idEstudiante: studentId,
                        partidoPolitico: idPoliticalParty
                    })
                })

                //Validaciones del cll
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        alert(data.message)
                    } else if (data.status === 'already voted') {
                        alert(data.message)
                    } else if (data.status === 'error') {
                        alert(data.message)
                    }
                })
                .catch(err => {
                    console.error(err)
                    alert('Error de conexión con el servidor')
                })
        })
    })