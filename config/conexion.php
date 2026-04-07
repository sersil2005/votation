<?php

require_once "config.php";

try {
    $conn = new PDO("mysql:host=$host; dbname=$dbname; charset=$charset", $username, $pass);
    //echo "Connected to $dbname at $host successfully";
} catch (PDOException $pe) {
    die("No pudimos conectar a $dbname :  "  .$pe->getMessage());
}
