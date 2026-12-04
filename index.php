
<?php

class Database
{
    private string $host = "localhost";
    private string $dbname = "my_database";
    private string $username = "root";
    private string $password = "";

    private ?PDO $connection = null;

    public function __construct()
    {
        $this->connect();
    }

    private function connect(): void
    {
        try {

            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ];

            $this->connection = new PDO(
                $dsn,
                $this->username,
                $this->password,
                $options
            );

        } catch (PDOException $e) {

            throw new RuntimeException(
                "Database connection failed.",
                0,
                $e
            );

        }
    }

    //  PDO
    public function getConnection(): PDO
    {
        return $this->connection;
    }

    //  SQL
    public function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }

    
    public function fetch(string $sql, array $params = []): array|false
    {
        return $this->query($sql, $params)->fetch();
    }

    
    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

   
    public function insert(string $sql, array $params = []): string|false
    {
        $this->query($sql, $params);

        return $this->connection->lastInsertId();
    }

    
    public function rowCount(string $sql, array $params = []): int
    {
        return $this->query($sql, $params)->rowCount();
    }

    
    public function beginTransaction(): bool
    {
        return $this->connection->beginTransaction();
    }

    
    public function commit(): bool
    {
        return $this->connection->commit();
    }

    
    public function rollBack(): bool
    {
        return $this->connection->rollBack();
    }
}
