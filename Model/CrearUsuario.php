<?php

require_once "../config/conexion.php";

//NO SE ESTA UTILIZANDO LA CLASE. PERO NO SE ELIMINA COMPLETAMENTE

class CrearUsuario
{

    private $contraseñaHash;

    private $db;

    public function __construct($conn)
    {
        $this->db = $conn;
    }

    //Verificación de la contraseña antes de votar
    public function verificarContraseña($contraseña, $verificarContraseña)
    {
        if ($contraseña !== $verificarContraseña) {
            throw new Exception("No son iguales las contraseñas.");
        } else {
            return true;
        }
    }

    //Fución de insertar un nuevo alumno
    public function insertar($nombre, $apellido, $usuario, $contraseña)
    {
        try {
            $contraseñaHash = password_hash($contraseña, PASSWORD_DEFAULT);

            echo $contraseñaHash . "<br>";

            $sql = "INSERT INTO estudianteV (nombre, apellido, usuario, contraseña, contraseñaHash) 
            VALUES (:nombre, :apellido, :usuario, :contrasena, :contrasenaHash)";

            $query = $this->db->prepare($sql);

            $query->execute([
                    ":nombre" => $nombre,
                    ":apellido" => $apellido,
                    ":usuario" => $usuario,
                    ":contrasena" => $contraseña,
                    ":contrasenaHash" => $contraseñaHash
                ]);


            if ($query->rowCount() > 0) {
                echo "Registro agregado";
            } else {
                echo "No se agrego un registro";
            }
        } catch (PDOException $pe) {
            echo "Error al intentar: " . $pe->getMessage();
        }
    }
}

    



























    /*
    private string $hash;

    public function setHash($pass){
        $this->hash = password_hash($pass,PASSWORD_DEFAULT);
    }

    public function getHash(){
        return $this->hash;
    }



    public function verify($passIn){
        return password_verify($passIn, $this->hash);
    }
}

$pass = '2005';
$passIn = '2005';

$gestor = new CrearUsuario();
$gestor->setHash($pass);

echo "Hash generado " . $gestor->getHash() . "<br>";

if ($gestor->verify($passIn)) {
    echo "Valida.";
} else {
    echo "No valida.";
}



*/