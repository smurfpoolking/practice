<?php

class Database
{
    private $host = "localhost";
    private $database = "quasar";
    private $username = "root";
    private $password = "";

    private $connection;

    public function __construct()
    {
        try
        {
            $this->connection = new PDO(
                "mysql:host={$this->host};dbname={$this->database};charset=utf8",
                $this->username,
                $this->password
            );

            $this->connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        }
        catch (PDOException $exception)
        {
            die("Connection failed: " . $exception->getMessage());
        }
    }

    public function query($sql)
    {
        $statement = $this->connection->query($sql);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getConnection()
    {
        return $this->connection;
    }
}

?>