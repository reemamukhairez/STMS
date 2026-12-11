
<?php

class DatabaseConnection
{
    private string $host = "localhost";
    private string $databaseName = "stms";
    private string $username = "root";
    private string $password = "";

    public function connect(): PDO
    {
        $dsn = "mysql:host={$this->host};dbname={$this->databaseName};charset=utf8mb4";

        return new PDO(
            $dsn,
            $this->username,
            $this->password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
    }

    public function disconnect(): void
    {
        // PDO connection is released when no references remain.
    }
}
