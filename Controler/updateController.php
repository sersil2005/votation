<?php
session_start();

require_once('../config/conexion.php');
require_once('../Model/Login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_POST['name']) && isset($_POST['lastName'])){
        $name = $_POST['name'];
        $lastName = $_POST['lastName'];
        $id = $_SESSION['id'];

        $update = new Login($conn);
        $update->edit($name, $lastName, $id);
    }
}