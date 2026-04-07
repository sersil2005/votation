<?php
require_once "../config/conexion.php";

class recetearContrasenna
{
    private $db;

    public function __construct($conexion)
    {
        $this->db = $conexion;
    }

    //Creación del token
    public function getToken()
    {
        $token = bin2hex(random_bytes(32));
        $_SESSION['token'] = $token;
    }

    //insert en la base de datos passwordReset
    public function passwordReset()
    {
        $this->getToken();
        date_default_timezone_set('America/Bogota');
        $idEstudianteV = $_SESSION['id'];
        //Token generado de la función de arriba getToken()
        $token = $_SESSION['token'];
        $tokenHash = password_hash($token, PASSWORD_DEFAULT);
        $expiresAt = date('Y-m-d H:i:s', strtotime('+15 minutes'));
        //$used = true;
        $createdAt = date('Y-m-d H:i:s');

        $query = "INSERT INTO passwordReset (tokenHash, expiresAt, createdAt, fkEstudianteV) VALUES (:tokenHash, :expiresAt, :createdAt, :fkEstudianteV)";

        $result = $this->db->prepare($query);
        $result->execute([
            ':tokenHash' => $tokenHash,
            ':expiresAt' => $expiresAt,
            ':createdAt' => $createdAt,
            ':fkEstudianteV' => $idEstudianteV
        ]);

        if($result->rowCount() > 0)
            {
                return true;
            }
        return false;
    }

    //función que valida el token
    public function validateToken($token)
    {
        $tokenSql = false;
        //$token = $_SESSION['token'];
        $sql = "SELECT id, tokenHash, fkEstudianteV FROM passwordReset WHERE used = 0 AND expiresAt > NOW()";

        $query = $this->db->prepare($sql);
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_ASSOC);

        if (!$results){
            return false;
        }

        foreach ($results as $row) {
            $verToken = password_verify($token, $row['tokenHash']);
            if ($verToken) {
                $_SESSION['id'] = $row['id'];
                $_SESSION['fkEstudianteV'] = $row['fkEstudianteV'];
                $tokenSql = true;
                break;
            }
        }

        return $tokenSql;
    }

    //fución que mata los token
    public function desToken(){
        $idResetPass = $_SESSION['id'] ?? null;

        $sql = 'UPDATE passwordReset
        SET used = :used
        WHERE id = :id';

        $query = $this->db->prepare($sql);
        $query->execute([
            ':used' => TRUE,
            ':id' => $idResetPass
        ]);

        $result = $query->rowCount() > 0;

        if($result) {
            unset($_SESSION['id']);
            unset($_SESSION['fkEstudianteV']);
            return true;
        }
        return false;
    }
}