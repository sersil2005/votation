<?php
session_start();

require_once('../config/conexion.php');
require_once('../Model/Login.php');
//require_once('../Controler/loginController.php');

if (!empty($_SESSION['usuario'])) {
    $user = $_SESSION['usuario'];
    //echo $user;
    $login = new Login($conn);
    $result = $login->getUser($user);

    if ($result !== false) {
        $nombre = $result['nombre'];
        $apellido = $result['apellido'];
        $id = $_SESSION['id'];
    } else {
        echo "No se encontraron los datos";
    }
} else {
    echo "Sesion vacia!!";
    echo "<a href='../public/index.html' style='text-decoration:none;'>
        <button type='button' style='cursor:pointer;'>Volver al inicio</button>
      </a>";
}



//echo $nombre . " ";
//echo $apellido . "<br/> ";
//echo $user . "<br/>";
//echo 'Id: ' . $id;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido</title>
    <link rel="stylesheet" href="./css/Bienvenido.css">
</head>

<body>
    <div class="headWelcome">
        <div class="welcome">
            <p>Bienvenido <strong style="text-transform: uppercase;"> <?php echo $nombre . '.'; ?></strong>
        </div>
        <div class="menu">
            <button type="button" class="btnWelcome" id="btnInfo">Info. Estudiante</button>
            <button type="button" class="btnWelcome" id="btnVoto">Votar</button>
        </div>
    </div>
    <div class="container">
        <!--Modal para mostrar la info del user-->
        <form class="infoDatos" action="../Controler/updateController.php" method="post">
            <h2>Mostrando Datos:</h2>
            <input type="text" class="nombre" name="name" value="<?php echo $nombre; ?>" maxlength="255">
            <input type="text" class="apellido" name="lastName" value="<?php echo $apellido; ?>" maxlength="255">
            <div class="infoBtn">
                <input type="submit" value="Editar" class="btnEdit">
                <input type="button" value="Cerrar" class="btnClose" id="btnClose">
            </div>
        </form>

        <!--Modal para votar-->
        <form class="modalVotar" action="" method="post">
            <h2>Votacion Estudiantil</h2>
            <div class="infoEstudiante">
                <div class="nombreV">
                    <p>Nombre:</p>
                    <input type="text" name="" id="" value="<?php echo $nombre; ?>">
                </div>
                <div class="apellidoV">
                    <p>Apellido:</p>
                    <input type="text" name="" id="" value="<?php echo $apellido; ?>">
                </div>
            </div>
            <div class="infoPartido">
                <div class="representanteP">
                    <p>Representante Político</p>
                    <input type="text" name="" id="candidatePolitic" value="">
                    <input type="hidden" id="idEstudiante" value="<?php echo $_SESSION['id'] ?>">
                </div>
                <div class="partidoP">
                    <p>Partido político</p>
                    <select name="partidoPolitico" id="partidoPolitico" class="partidoPolitico">
                        <option value="pSeleccionar">Seleccionar Partido Politico</option>
                    </select>
                </div>
            </div>
            <div class="votar">
                <input type="button" id="send" value="Votar">
                <input type="button" name="" id="close" value="Cerrar">
            </div>
        </form>
    </div>
</body>
<script src="./js/Bienvenido.js"></script>

</html>