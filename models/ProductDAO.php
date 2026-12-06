<?php

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/../config/Database.php';
class ProductDAO{
    private PDO $database;

    public function __construct()
    {
        $this->database = getDatabaseConnection();
    }

    public function getAllActiveProducts(int $limit, int $offset): array
    {
        $sql = "SELECT p.id, p.categoria_id, p.nombre, p.descripcion,
                       p.precio, p.imagen, p.activo, c.nombre AS categoria
                FROM productos AS p
                INNER JOIN categorias AS c ON p.categoria_id = c.id
                WHERE p.activo = TRUE AND c.activa = TRUE
                ORDER BY c.nombre, p.nombre
                LIMIT :limit OFFSET :offset";

        return $this->executeListQuery($sql, $limit, $offset);
    }
    public function getActiveProductById(int $id): ?Product
    {
        $sql = "SELECT p.id, p.categoria_id, p.nombre, p.descripcion,
                       p.precio, p.imagen, p.activo, c.nombre AS categoria
                FROM productos AS p
                INNER JOIN categorias AS c ON p.categoria_id = c.id
                WHERE p.activo = TRUE AND c.activa = TRUE AND p.id = :id";
        $statement = $this->database->prepare($sql);
        $statement->bindValue(':product_id', $id, PDO::PARAM_INT);
        $statement->execute();

        $product = $statement->fetchObject(Product::class);

        return $product ?: null;
    }
    public function getAllProductsjson(): array
    {
        $sql = "SELECT p.id, p.categoria_id, p.nombre, p.descripcion,
                p.precio, p.imagen, p.activo, c.nombre AS categoria
                FROM productos AS p
                INNER JOIN categorias AS c ON p.categoria_id = c.id
                ORDER BY p.nombre";
        $statement = $this->database->prepare($sql);
        $statement->execute();
        return $this->fetchProductsJson($statement);
    }

    public function createAdminProduct(int $categoryId, string $name, ?string $description, float $price, ?string $image): int
    {
        $sql = "INSERT INTO productos (categoria_id, nombre, descripcion, precio, imagen)
                VALUES (:category_id, :name, :description, :price, :image)";
        $statement = $this->database->prepare($sql);
        $statement->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        $statement->bindValue(':name', $name, PDO::PARAM_STR);
        $statement->bindValue(':description', $description, $description === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $statement->bindValue(':price', $price);
        $statement->bindValue(':image', $image, $image === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $statement->execute();

        return (int) $this->database->lastInsertId();
    }

    public function updateAdminProduct(int $id, int $categoryId, string $name, ?string $description, float $price, ?string $image): void
    {
        $sql = "UPDATE productos
                SET categoria_id = :category_id,
                    nombre = :name,
                    descripcion = :description,
                    precio = :price,
                    imagen = :image
                WHERE id = :id";
        $statement = $this->database->prepare($sql);
        $statement->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        $statement->bindValue(':name', $name, PDO::PARAM_STR);
        $statement->bindValue(':description', $description, $description === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $statement->bindValue(':price', $price);
        $statement->bindValue(':image', $image, $image === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();
    }

    public function deactivateAdminProduct(int $id): void
    {
        $statement = $this->database->prepare("UPDATE productos SET activo = 0 WHERE id = :id");
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();
    }
    public function activateAdminProduct(int $id): void
    {
        $statement = $this->database->prepare("UPDATE productos SET activo = 1 WHERE id = :id");
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();
    }

    public function getThreeRandomActiveProducts(int $limit, int $offset): array
    {
        $sql = "SELECT p.id, p.categoria_id, p.nombre, p.descripcion,
                       p.precio, p.imagen, p.activo, c.nombre AS categoria
                FROM productos AS p
                INNER JOIN categorias AS c ON p.categoria_id = c.id
                WHERE p.activo = TRUE AND c.activa = TRUE
                ORDER BY RAND()
                LIMIT :limit OFFSET :offset";

        return $this->executeListQuery($sql, $limit, $offset);
    }

    public function getActiveProducts(int $limit, int $offset, int $categoryId): array
    {
        $sql = "SELECT p.id, p.categoria_id, p.nombre, p.descripcion,
                       p.precio, p.imagen, p.activo, c.nombre AS categoria
                FROM productos AS p
                INNER JOIN categorias AS c ON p.categoria_id = c.id
                WHERE p.activo = TRUE AND c.activa = TRUE
                    AND p.categoria_id = :category_id
                ORDER BY c.nombre, p.nombre
                LIMIT :limit OFFSET :offset";

        $statement = $this->database->prepare($sql);
        $statement->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return $this->fetchProducts($statement);
    }
    public function getById(int $productId): ?Product{
        $sql = "SELECT p.id, p.categoria_id, p.nombre, p.descripcion,
                       p.precio, p.imagen, p.activo, c.nombre AS categoria
                FROM productos AS p
                INNER JOIN categorias AS c ON p.categoria_id = c.id
                WHERE p.id = :product_id
                    AND p.activo = TRUE
                    AND c.activa = TRUE";

        $statement = $this->database->prepare($sql);
        $statement->bindValue(':product_id', $productId, PDO::PARAM_INT);
        $statement->execute();

        $product = $statement->fetchObject(Product::class);

        return $product ?: null;
    }

    private function executeListQuery(string $sql, int $limit, int $offset): array
    {
        $statement = $this->database->prepare($sql);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();
        return $this->fetchProducts($statement);
    }

    private function fetchProducts(PDOStatement $statement): array
    {
        $products = [];
        while ($product = $statement->fetchObject(Product::class)) {
            $products[] = $product;
        }
        return $products;
    }
    private function fetchProductsJson(PDOStatement $statement): array
    {
        $products = [];
        while ($product = $statement->fetch(PDO::FETCH_ASSOC)) {
            $products[] = $product;
        }
        return $products;
    }
}

