<?php
session_start();
require_once 'Conexion.php';

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

$pdo = Conexion::getInstance();
$conn = $pdo->getConnection();
$sql = "SELECT anime,num_episodio FROM siguiendo WHERE usuario = ?;";
$stmt = $conn->prepare($sql);
$user = $_SESSION["username"];
?>

<html>
    <head>
        <title>Mis animes</title>
    </head>
    <body>
        <table>
            <tr>
                <th>Nombre</th>
                <th>Anime</th>
                <th>Episodio</th>
            </tr>

            <?php
            try {
                $res = $stmt->execute([
                    $user,
                ]);
                if (!$res) {
                    $_SESSION["errors"][] = "Error al recuperar la informacion";
                    echo "Error al recuperar la informacion";
                    exit;
                } else {
                    $animes = $stmt->fetchAll();
                    if (count($animes) != 0) {
                        foreach ($animes as $anime) {
                            $user = htmlspecialchars($anime['usuario'], ENT_QUOTES, 'UTF-8');
                            $name = htmlspecialchars($anime['anime'], ENT_QUOTES, 'UTF-8');
                            $eps = htmlspecialchars($anime['num_episodio'], ENT_QUOTES, 'UTF-8');
                            echo "<tr>"
                            . "<td>{$user}</td>"
                            . "<td>{$name}</td>"
                            . "<td>{$eps}</td>"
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
