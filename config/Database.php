<?php

class Database {
    private $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $url = getenv('DATABASE_URL');

            // Ejemplo: mysql://user:pass@host:port/dbname
            $dbparts = parse_url($url);

            $host = $dbparts['host'];
            $port = $dbparts['port'];
            $user = $dbparts['user'];
            $pass = $dbparts['pass'];
            $dbname = ltrim($dbparts['path'], '/');

            $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";

            $this->conn = new PDO($dsn, $user, $pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {
            echo "Error de conexión: " . $e->getMessage();
        }

        return $this->conn;
    }
}
?>
