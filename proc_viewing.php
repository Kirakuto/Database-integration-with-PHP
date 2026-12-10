<?php
require_once("Conexion.php");
session_start();

if($_SERVER["REQUEST_METHOD"] != "POST"){
    http_response_code(403);
    header("Allow: post");
    exit;
}

if(isset($_POST["nombre"])){
    $sql = "INSERT IGNORE INTO siguiendo (usuario,anime) VALUES (?,?)";
    $pdo = Conexion::getInstance();
    $conn = $pdo->getConnection();
    $user = $_SESSION["username"];
    $anime = $_POST["nombre"];
    
    try {
        $stmt = $conn->prepare($sql);
        $res = $stmt->execute([
            $user,
            $anime,
        ]);  
    } catch (Exception $exc) {
        echo $exc->getMessage();
        echo $exc->getCode();
    }
}
$_SESSION["message"] = "Añadido con exito";
header("Location: animes.php");
exit;