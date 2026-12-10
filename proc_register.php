<?php

session_start();
require_once("Conexion.php");

//Method check
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header("ALLOW: POST");
    exit;
}

$username = "";
$password = "";
//Checks inputs to validate them
if (!isset($_POST["username"], $_POST["password"])) {
    $_SESSION["errors"][] = "Hay campos vacios";
} else {

    if (mb_strlen(htmlspecialchars(trim($_POST["username"]))) <= 3) {
        $_SESSION["errors"] [] = "El nombre debe tener al menos 3 caracteres";
    }else{
        $username= $_POST["username"];
    }
    if(is_array($_POST["password"]) && count($_POST["password"]) == 2){
        if($_POST["password"][0] != $_POST["password"][1]){
            $_SESSION["errors"][] = "Las contraseñas deben coincidir";
        }else{
            $password = $_POST["password"];
        }
    }
}

//We stablish the connection with the db
$pdo = Conexion::getInstance();
$conn = $pdo->getConnection();

$password = password_hash($password[0], PASSWORD_DEFAULT);

try {
    $sql = "INSERT INTO usuario (nombre_usuario,contra_hash) VALUES(?,?);";
    $stmt = $conn->prepare($sql);
    $res =$stmt->execute([
            $username,
            $password,
    ]);
    if(!$res){
        $_SESSION["errors"] [] = "Error al crear la cuenta";
    }
     $_SESSION["username"] = $username;
    
} catch (PDOException $exc) {
    $_SESSION["errors"] [] = "El usuario ya esta registrado";
}

header("Location: animes.php");
exit;
