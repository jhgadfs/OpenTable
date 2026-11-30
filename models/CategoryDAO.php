<?php

require_once __DIR__ . '/../config/Database.php';

class CategoryDAO
{
    private PDO $database;

    public function __construct()
    {
        $this->database = getDatabaseConnection();
    }

    public function getAllForAdmin(): array
    {
        $statement = $this->database->query(
            "SELECT id, nombre, descripcion, activa FROM categorias ORDER BY nombre"
        );
        $categories = [];
        while ($category = $statement->fetch(PDO::FETCH_ASSOC)) {
            $categories[] = $category;
        }
        return $categories;
    }

    public function create(string $name, ?string $description): int
    {
        $statement = $this->database->prepare(
            "INSERT INTO categorias (nombre, descripcion) VALUES (:name, :description)"
        );
        $statement->bindValue(':name', $name, PDO::PARAM_STR);
        $statement->bindValue(':description', $description, $description === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $statement->execute();
        return (int) $this->database->lastInsertId();
    }

    public function update(int $id, string $name, ?string $description): void
    {
        $statement = $this->database->prepare(
            "UPDATE categorias SET nombre = :name, descripcion = :description WHERE id = :id"
        );
        $statement->bindValue(':name', $name, PDO::PARAM_STR);
        $statement->bindValue(':description', $description, $description === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();
    }

    public function deactivate(int $id): void
    {
        $statement = $this->database->prepare("UPDATE categorias SET activa = FALSE WHERE id = :id");
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();
    }
}
