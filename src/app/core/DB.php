<?php
namespace src\app\core;

use Symfony\Component\Yaml\Yaml;

class DB {
    private ?\PDO $connection = null;

    public function __construct() {
        $config = Yaml::parseFile(dirname(__DIR__, 3) . '/config/database.yaml')['database'];

        $servername = $config['host'];
        $username   = $config['username'];
        $password   = $config['password'];
        $dbname     = $config['dbname'];
        $charset    = $config['charset'] ?? 'utf8mb4';

        try {
            $dsn = "mysql:host=$servername;dbname=$dbname;charset=$charset";
            $this->connection = new \PDO($dsn, $username, $password);
            $this->connection->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        } catch (\PDOException $e) {
            throw new \RuntimeException("Datenbankverbindung fehlgeschlagen: " . $e->getMessage());
        }
    }

    public function query(string $query, int|null $fetchMode = null, mixed ...$fetchModeArgs) {
        return $this->connection->query($query, $fetchMode, $fetchModeArgs);
    }

    public function getConnection() {
        return $this->connection;
    }
}
