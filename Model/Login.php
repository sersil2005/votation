<?php
require_once "../config/conexion.php";

class Login
{
    private $db;

    public function __construct($conexion)
    {
        $this->db = $conexion;
    }

    //Función para validar si el usuario existe
    public function validarUsuario($usuario, $contraseña)
    {
        $sql = "SELECT id, usuario, contraseñaHash FROM estudianteV WHERE usuario = :user";
        $query = $this->db->prepare($sql);
        $query->execute([
            ':user' => $usuario
        ]);
        $result = $query->fetch(PDO::FETCH_ASSOC);

        if ($result) {

            $verified = password_verify($contraseña, $result['contraseñaHash']);

            if ($verified) {
                return $result;
            } else {
                return false;
            }
        }
        return false;
    }

    //Función para traer los datos del usuario
    public function getUser($email)
    {
        /*if (!empty($_SESSION['usuario'])) {
            echo "Session nula" . $_SESSION['usuario'];
        } else {
            echo "no concuerda: " . $_SESSION['usuario'] . "usuario";
        }*/
        $sql = "SELECT  nombre, apellido FROM estudianteV WHERE usuario = :user";
        $query = $this->db->prepare($sql);
        $query->execute([
            ':user' => $email
        ]);
        $result = $query->fetch(PDO::FETCH_ASSOC);

        if ($result > 0) {
            //echo $result['nombre'] . '<br>';
            //echo $result['apellido'] . '<br>';
            //echo 'registro encontrado <br/>';
            //$_SESSION['nombre'] = $result['nombre'];
            //$_SESSION['apellido'] = $result['apellido'];
            return $result;
        } else {
            return false;
        }
    }

    //Función para editar cualquier dato del usuario que ingrese al panel de votación
    public function edit($newName, $newLastName, $id)
    {
        try {
            $sql = "UPDATE votacionEstudiantil.estudianteV
                    SET nombre = :nombre, apellido = :apellido 
                    WHERE id = :id";
            $query = $this->db->prepare($sql);
            $query->execute([
                ':nombre' => $newName,
                ':apellido' => $newLastName,
                ':id' => $id
            ]);

            if ($query->rowCount() > 0) {
                header('location:../View/Bienvenido.php');
            }
        } catch (PDOException $pe) {
            echo "Error al intentar ejecutar la sentencia " . $pe->getMessage();
        }
    }

    //Función para validar si el usuario existe en chacePassword.php
    public function checkEmail($email)
    {
        $queryCheck = "SELECT id, nombre, apellido, usuario FROM estudianteV WHERE usuario = :usuario";
        $query = $this->db->prepare($queryCheck);
        $query->execute([
            ':usuario' => $email
        ]);
        $result = $query->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return false;
        }
        //Empty me permite validar si trae un array vacio
        $_SESSION['nombre'] = $result['nombre'];
        $_SESSION['apellido'] = $result['apellido'];
        $_SESSION['id'] = $result['id'];
        return $result;
    }

    //Función para realizar el cambio de contraseñas
    public function chancePass($id, $password)
    {
        $updateQuery = 'UPDATE estudianteV
        SET contraseñaHash = :contrasenaHash
        WHERE id = :id';
        $query = $this->db->prepare($updateQuery);
        $query->execute([
            ':contrasenaHash' => $password,
            ':id' => $id
        ]);

        $result = $query->rowCount();
        if ($result > 0) {
            return true;
        } else {
            return false;
        }
    }

    //Función para agregar un nuevo usuario
    public function addUser($name, $lastName, $user, $pass)
    {
        try {
            //code...
            $sql = "INSERT INTO estudianteV (nombre, apellido, usuario, contraseñaHash) 
        VALUES (:firstName, :lastName, :user, :passH)";

            $query = $this->db->prepare($sql);
            $query->execute([
                'firstName' => $name,
                'lastName' => $lastName,
                'user' => $user,
                'passH' => $pass
            ]);

            if ($query->rowCount() > 0) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $pe) {
            echo "Error al intentar ejecutar la sentencia " . $pe->getMessage();
        }
    }

    //Validación de contraseñas, creo que no la estoy utilizando
    public function validatePass($pass, $passVerified)
    {
        if ($pass !== $passVerified) {
            throw new Exception("No son iguales las contraseñas.");
        }
        return true;
    }
}
