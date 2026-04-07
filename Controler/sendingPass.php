<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "../config/conexion.php";
require_once "../Model/Login.php";
require_once "../Model/recetearContrasenna.php";

header('Content-Type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

try {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
    }

    if (!$data) {
        echo json_encode([
            'status' => 'error',
            'message' => 'JSON inválido'
        ]);
        exit;
    }
    $user = $data['user'];

    if (!empty($user)) {
        $login = new Login($conn);
        $result = $login->checkEmail($user);

        $name = $_SESSION['nombre'];
        $lastName = $_SESSION['apellido'];

        $completeName = $name . " " . $lastName;

        if ($result === false) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Si el correo existe, se enviará un email.'
            ]);
            exit;
        }
        $rContrasenna = new recetearContrasenna($conn);
        $result = $rContrasenna->passwordReset();

        if ($result === false) {
            echo json_encode([
                'status' => 'errInsert',
                'message' => 'Hubo un error en el envío'
            ]);
            return;
        } else {
            echo json_encode([
                'status' => 'success',
                'message' => 'El mensaje ha sido enviado'
            ]);
            $token = $_SESSION['token'];
        }
    }
} catch (PDOException $pe) {
    echo json_encode([
        'status' => 'err',
        'msg' => 'Error en en servidor'
    ]);
}
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require '../libs/vendor/autoload.php';
//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    #$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'serrejhon@gmail.com';                     //SMTP username
    $mail->Password   = 'sozdfhdpdqvnplwh';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('remitente@gmail.com', 'Serrezuela');
    $mail->addAddress($user, $completeName);     //Add a recipient
    #$mail->addAddress('ellen@example.com');               //Name is optional
    #$mail->addReplyTo('info@example.com', 'Information');
    #$mail->addCC('cc@example.com');
    #$mail->addBCC('bcc@example.com');

    //Attachments
    #$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    #$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'This is the sending message email by' . " " . $user . " " . $name . " " . $lastName;
    $mail->Body    = "Hello ' . $user . ' reset you password in this link: <a href='localhost/Principal/votacionEstudiantill/View/cambiarClave.html?token=$token'> Reset you password</a>";
    #$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->send();
    /*echo json_encode([
        'status' => 'success',
        'message' => 'Message has been send :)'
    ]);*/
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"
    ]);
}
