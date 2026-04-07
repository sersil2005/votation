<?php

require_once('../config/conexion.php');

class PanelAdministrativo
{
    private $db;
    //Constructor del aplicativo
    public function __construct($conn)
    {
        $this->db = $conn;
    }

    //Metodo para obtener la información de los estudiantes
    public function getStudentsData()
    {
        try {
            $sql = "SELECT id, nombre, apellido, usuario FROM estudianteV WHERE habilitado = :habilitado";
            $query = $this->db->prepare($sql);
            $query->execute([
                ':habilitado' => 1
            ]);
            $result = $query->fetchAll(PDO::FETCH_ASSOC);

            if ($result > 0) {
                return $result;
            } else {
                return false;
            }
        } catch (PDOException $pe) {
            return $pe->getMessage();
        }
    }

    //Metodo para obtener la información del partido politico en el panel administrativo
    public function getPartyData()
    {
        try {
            $sql = "SELECT partidoPolitico.id, partidoPolitico.nombre, partidoPolitico.fechaDeCreaciaon, partidoPolitico.logotipo, partidoPolitico.fkAlumno, alumnoP.nombres, alumnoP.apellidos 
            FROM partidoPolitico
            INNER JOIN alumnoP
            ON partidoPolitico.fkAlumno = alumnoP.id";
            $query = $this->db->prepare($sql);
            $query->execute();
            $result = $query->fetchAll(PDO::FETCH_ASSOC);

            return $result;
        } catch (PDOException $pe) {
            return $pe->getMessage();
        }
    }
    //Metodo para traer la información de los candidatos de los partidos politicos  
    public function getPoliticaCandidateData()
    {
        try {
            $sql = "SELECT * FROM alumnoP";
            $query = $this->db->prepare($sql);
            $query->execute();
            $result = $query->fetchAll(PDO::FETCH_ASSOC);

            return $result;
        } catch (PDOException $pe) {
            return $pe->getMessage();
        }
    }

    //Metodo para traer las votaciones de los estudiantes
    public function getStudentVote()
    {
        $sqlGetVote = "SELECT voto.id, 
        estudianteV.nombre AS nameStudent, 
        estudianteV.apellido, 
        partidoPolitico.nombre AS nameParty 
        FROM voto
        JOIN estudianteV ON voto.fkEstudiantev = estudianteV.id
        JOIN partidoPolitico ON voto.fkPartidoPOlitico = partidoPolitico.id";

        try {
            $sqlGetVote;
            $query = $this->db->prepare($sqlGetVote);
            $query->execute();
            $result = $query->fetchAll(PDO::FETCH_ASSOC);

            return $result;
        } catch (PDOException $pe) {
            return $pe->getMessage();
        }
    }

    //Metodo para agregar candidatos a la db -- No tiene ningun uso en el resto del código. Se puede modificar sin ninguna preocupación
    public function addPoliticalCandidate($name, $lastname)
    {
        try {
            /*alumnoP "corregir"*/
            $sql = "INSERT INTO alumnoP (nombres, apellidos) VALUES (:namepolitic, :lastnamepolitic)";
            $query = $this->db->prepare($sql);

            $result = $query->execute([
                'namepolitic' => $name,
                'lastnamepolitic' => $lastname
            ]);

            if ($result) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $pe) {
            throw new Exception("Error al añadir candidato: " . $pe->getMessage());
        }
    }

    //Metodo para obtener el partido politico en el panel de votación
    public function getPoliticalParty()
    {
        try {
            $sqlParty = "SELECT * FROM partidoPolitico";
            $query = $this->db->prepare($sqlParty);
            $query->execute();
            $result = $query->fetchAll(PDO::FETCH_ASSOC);

            return $result;
        } catch (PDOException $pe) {
            return $pe->getMessage();
        }
    }

    //Metodo para traer los datos del candidato politico cuando se seleccione un partido en el panel de votación del estudiante
    public function getPoliticaCandidate($idPartido)
    {
        try {
            $sqlJoin = "SELECT partidoPolitico.nombre , alumnoP.nombres, alumnoP.apellidos 
        FROM partidoPolitico 
        INNER JOIN alumnoP ON partidoPolitico.fkAlumno =alumnoP.id WHERE partidoPolitico.id = :idPartido";

            $query = $this->db->prepare($sqlJoin);
            $query->bindParam(':idPartido', $idPartido, PDO::PARAM_INT);
            $query->execute();
            $result = $query->fetch(PDO::FETCH_ASSOC);

            return $result;
        } catch (PDOException $pe) {
            return $pe->getMessage();
        }
    }
    //Metodo para que se almacene los datos de votación en la db
    public function vote($studentVote, $politicParty)
    {

        try {
            //Verificación si el estudiante ya votó
            $check = $this->db->prepare("SELECT COUNT(*) FROM voto WHERE fkEstudiantev = :studentVote");
            $check->execute([
                ':studentVote' => $studentVote
            ]);

            $hasVote = $check->fetchColumn();

            if ($hasVote > 0) {
                return false;
            }

            //Codigo para que el estudiante vote
            $sqlInsert = "INSERT INTO voto (fkEstudiantev, fkPartidoPOlitico) VALUES (:studentVote, :politicParty)";
            $query = $this->db->prepare($sqlInsert);
            $result = $query->execute([
                ':studentVote' => $studentVote,
                ':politicParty' => $politicParty
            ]);

            if ($result) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $pe) {
            return $pe->getMessage();
        }
    }

    //Metodo para agregar un alumno
    public function addStudent($name, $lastName, $user)
    {
        try {
            $sql = "INSERT INTO estudianteV (nombre, apellido, usuario) VALUES (:oneName, :lastName, :user)";
            $query = $this->db->prepare($sql);
            $result = $query->execute([
                ':oneName' => $name,
                ':lastName' => $lastName,
                ':user' => $user
            ]);

            if ($result) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $pe) {
            return $pe->getMessage();
        }
    }

    //Metodo para quitar las sesiones
    public function destroySesion()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = array();

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                -42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    }

    //Metodo para eliminar un alumno
    public function deleteStudents($id)
    {
        try {
            $sql =  "UPDATE estudianteV 
            SET habilitado = :habilitado
            WHERE id = :id";
            $query = $this->db->prepare($sql);
            $query->execute([
                ':habilitado' => 0,
                ':id' => $id
            ]);
            $result = $query->rowCount();

            if ($result > 0) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $pe) {
            echo $pe->getMessage();
        }
    }

    //Metodo para editar un usuario
    public function editStudents($id, $name, $lastName, $user)
    {
        try {
            $sql = "UPDATE estudianteV
            SET nombre = :oneName, apellido = :lastName, usuario = :user
            WHERE id = :id";

            $query = $this->db->prepare($sql);
            $query->execute([
                ':id' => $id,
                ':oneName' => $name,
                ':lastName' => $lastName,
                ':user' => $user
            ]);

            $result = $query->rowCount();

            if ($result > 0) {
                return $result;
            } else {
                return false;
            }
        } catch (PDOException $pe) {
            return $pe->getMessage();
        }
    }

    //Metodo para traer usuarios (con parametros)
    public function getStudentsDataParameter($id)
    {
        try {
            $sql = "SELECT id, nombre, apellido, usuario FROM estudianteV WHERE id = :id";
            $query = $this->db->prepare($sql);
            $query->execute([
                ':id' => $id
            ]);
            $result = $query->fetch(PDO::FETCH_ASSOC);

            if ($result > 0) {
                return $result;
            } else {
                return false;
            }
        } catch (PDOException $pe) {
            return $pe->getMessage();
        }
    }
}
