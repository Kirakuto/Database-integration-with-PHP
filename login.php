
<html>
    <head>
        <title>Login</title>
    </head>
    <body>
        <form action="proc_login.php" method="post">
            Nombre <input type="text" name="username" required><br>
            Contraseña <input type="password" name="password" required><br>
            <input type="submit" name="login" value="Iniciar sesion"><br>
            <a href="form_register.php">Si no tienes cuenta, pulsa aqui para registrarte</a>
            <?php
            require_once 'show_errors.php';
            ?>
        </form>
    </body>
</html>
