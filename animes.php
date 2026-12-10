<?php
session_start();
require_once 'Conexion.php';

if (!isset($_SESSION["username"])) {
    $_SESSION["errors"] [] = "La sesion ha caducado, por favor inicie sesion de nuevo";
    header("Location: login.php");
    exit;
}

$pdo = Conexion::getInstance();
$conn = $pdo->getConnection();
$sql = "SELECT * FROM anime;";
$stmt = $conn->prepare($sql);


if($_SESSION["message"]){
    echo "Añadido a tu lista con exito";
    unset($_SESSION["message"]);
}

?>


<html>
    <head>
        <title>Animes</title>
    </head>
    <body>
        <a href="my_animes.php"><button>Mi perfil</button></a>
        <table>
            <tr>
                <th>Nombre</th>
                <th>Episodios</th>
                <th>Fecha de publicacion</th>
            </tr>
            
            <?php
            try {
                $res = $stmt->execute();
                if (!$res) {
                    $_SESSION["errors"][] = "Error al recuperar la informacion";
                    echo "Error al recuperar la informacion";
                    exit;
                } else {
                    $animes = $stmt->fetchAll();
                    if (count($animes) != 0) {
                        foreach ($animes as $anime) {
                            $name = htmlspecialchars($anime['nombre'], ENT_QUOTES, 'UTF-8');
                            $eps = htmlspecialchars($anime['num_episodios'], ENT_QUOTES, 'UTF-8');
                            $date = htmlspecialchars($anime['fecha_pub'], ENT_QUOTES, 'UTF-8');
                            echo "<tr>"
                            . "<td>{$name}</td>"
                            . "<td>{$eps}</td>"
                            . "<td>{$date}</td>"
                            . "<td>"
                            . "<form action='proc_viewing.php' method='post'>"
                            . "<input type='hidden' name='nombre' value='{$name}'>"
                            . "<input type='submit' name='favorito' value='Añadir a mis animes'>"
                            . "</form>"
                            . "</td>"
                            . "</tr>";
                        }
                    } else {
                        echo "Aun no hay animes";
                    }
                }
            } catch (Exception $exc) {
                echo $exc->getMessage();
                echo $exc->getLine();
            }
            ?>
        </table>

    </body>
</html>
