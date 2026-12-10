<?php
session_start();
?>

<html>
    <head>
        <title>Registro</title>
    </head>
    <body>
        <?php
        require_once 'show_errores.php';
        ?>
        <form action="proc_registro.php" method="post">
            <p>Nombre:<input type="text" name="username"><p>
            <p>Contraseña:<input type="password" name="password[]"><p>
            <p>Repetir contraseña:<input type="password" name="password[]"><p>
                <input type="submit" name="enviar" value="Autentificar">
        </form>
        <a href="login.php">Si ya tienes cuenta pulsa aqui</a>
    </body>
</html>
