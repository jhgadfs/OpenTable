<?php

require_once __DIR__ . '/../config/Database.php';
class AdminDAO{
    private PDO $database;
    public function __construct()
    {
        $this->database = getDatabaseConnection();
    }

    public function countAllProducts(): int
    {
        $sql = "SELECT COUNT(*) FROM productos";
        $statement = $this->database->prepare($sql);
        $statement->execute();

        return (int) $statement->fetchColumn();
    }
    public function countAllCategories(): int
    {
        $sql = "SELECT COUNT(*) FROM categorias";
        $statement = $this->database->prepare($sql);
        $statement->execute();

        return (int) $statement->fetchColumn();
    }
    public function countAllingredients(): int
    {
        $sql = "SELECT COUNT(*) FROM ingedients";
        $statement = $this->database->prepare($sql);
        $statement->execute();

        return (int) $statement->fetchColumn();
    }
    public function countAllUsers(): int
    {
        $sql = "SELECT COUNT(*) FROM usuarios";
        $statement = $this->database->prepare($sql);
        $statement->execute();

        return (int) $statement->fetchColumn();
    }
    public function countAllOrders(): int
    {
        $sql = "SELECT COUNT(*) FROM pedidos";
        $statement = $this->database->prepare($sql);
        $statement->execute();

        return (int) $statement->fetchColumn();
    }
}