<?php
session_start();
require_once("Conexion.php");

if(!$_SERVER["REQUEST_METHOD"] == "POST"){
    http_response_code(403);
    header("Allow: post");
    exit;
}

if(!isset($_POST["username"],$_POST["password"])){
    $_SESSION["errors"][] = "Por favor introduzca usuario y contraseña";
    header("Location: login.php");
    exit;
}

$user = htmlspecialchars(trim($_POST["username"]));
$pass = htmlspecialchars(trim($_POST["password"]));


$sql = "SELECT * FROM usuario WHERE nombre_usuario = :user";;
$pdo = Conexion::getInstance();
$conn = $pdo->getConnection();


try {
    $stmt = $conn->prepare($sql);
    $res= $stmt->execute([
        ":user"=>$user,
    ]);
    
    if(!$res){
        $_SESSION["errors"][] = "Error al iniciar sesion";
    }else{
        $res = $stmt->fetch();
        if(password_verify($pass, $res["contra_hash"])){
            $_SESSION["username"] = $res["nombre_usuario"];
            header("Location: animes.php");
            exit;
        }else{
            $_SESSION["error"][] = "Error al iniciar sesión, revisa la contraseña y/o el email";
            header("Location: login.php");
            exit;
        }
    }
    
    
} catch (Exception $exc) {
    echo $exc->getMessage();
    echo $exc->getCode();
    header("Location: login.php");
    exit;
}



