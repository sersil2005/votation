//Declaración de variables del html
    const go = document.getElementById('go')
    const selectAdmin = document.getElementById('selectAdmin')

    //console.log(selectAdmin)

    //Evento 'change'
    selectAdmin.addEventListener('change', () => {

      //Obtenemos el valor del id del option html
      let obtenerResultados = selectAdmin.value
      //console.log(obtenerResultados)

      //Guardamos el valor y la opcion del select en la variable
      let seleccionOptions = selectAdmin.options[selectAdmin.selectedIndex]

      //Llamamos las variables
      let valor = seleccionOptions.value
      //console.log ('Valor => ' + valor)
      let opcion = seleccionOptions.text
      //console.log ('Opcion => ' + opcion)
      
      //condicional de administracion
      if (valor === 'admin') {
        go.style.display = 'inline-block'
        // alert('Modo ' + opcion + ' seleccionado')
      } else if (valor === 'study') {
        go.style.display = 'none'
      }

    })

    go.addEventListener('click', () => {
      window.location.href = '../View/loginAdmin.html'
    })