<?php

require_once('../config/conexion.php');

class LoginAdministrador
{
    private $db;

    public function __construct($conn)
    {
        $this->db = $conn;
    }

    public function crearAdmin($nombre, $apellido, $documento)
    {
        try 
        {

            $password = password_hash($documento, PASSWORD_DEFAULT);

            $sql = "INSERT INTO administrador (nombres, apellidos, documento) VALUES (:nombre, :apellido, :documento)";

            $query = $this->db->prepare($sql);

            $query->execute([
                ':nombre' => $nombre,
                ':apellido' => $apellido,
                ':documento' => $password
            ]);


            if ($query->rowCount() > 0) {
                echo "Registro agregado";
            } else {
                echo "No se agrego un registro";
            }
        } catch (PDOException $pe) 
        {
            echo "Error al intentar: " . $pe->getMessage();
        }
    }

    public function logInAdmin($nombre, $contrasena)
    {
        try
        {
            $sql = 'SELECT * FROM administrador WHERE nombres = :nombres AND documento = :contrasena';
            $query = $this->db->prepare($sql);
            $query->execute([
                ':nombres' => $nombre,
                ':contrasena' => $contrasena
            ]);
            $result = $query->fetch(PDO::FETCH_ASSOC);

            return $result;

        }catch(PDOException $pe)
        {  
            return $pe->getMessage();
        }
    }
}