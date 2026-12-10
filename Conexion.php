<?php

class Conexion{
    private static ?Conexion $instance = null;
    private PDO $conn;

    // Constructor privado para evitar "new Conexion()"
    private function __construct(
        string $host,
        string $username,
        string $password,
        string $db,
        int $port = 3306
    ) {
        $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";

        $this->conn = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_PERSISTENT => false,
        ]);
    }

    // Método estático para obtener la única instancia
    public static function getInstance(
        string $host = 'localhost',
        string $username = 'root',
        string $password = '',
        string $db = 'animes_list',
        int $port = 3307
    ): Conexion {
        if (self::$instance === null) {
            self::$instance = new self($host, $username, $password, $db, $port);
        }

        return self::$instance;
    }

    // Acceso a la conexión real
    public function getConnection(): PDO
    {
        return $this->conn;
    }

    // Prevenir clonación
    private function __clone() {}

    // Prevenir deserialización
    public function __wakeup()
    {
        throw new Exception("No se puede deserializar un Singleton");
    }
}