<?php

require_once __DIR__ . '/Offer.php';
require_once __DIR__ . '/../config/Database.php';

class OfferDAO
{
    private PDO $database;

    public function __construct()
    {
        $this->database = getDatabaseConnection();
    }

    public function getActiveDiscountOffers(): array
    {
        $sql = "SELECT o.id AS offer_id, o.nombre AS offer_name,
                       o.descripcion AS offer_description, o.tipo AS offer_type,
                       o.valor AS offer_value, MIN(p.id) AS product_id,
                       GROUP_CONCAT(p.id ORDER BY p.id) AS product_ids,
                       GROUP_CONCAT(p.nombre ORDER BY p.id SEPARATOR ' + ') AS product_name,
                       SUBSTRING_INDEX(GROUP_CONCAT(p.nombre ORDER BY p.id SEPARATOR '|'), '|', 1) AS image_name,
                       GROUP_CONCAT(COALESCE(p.descripcion, '') ORDER BY p.id SEPARATOR ' · ') AS product_description,
                       SUM(p.precio) AS product_price, MIN(p.imagen) AS product_image,
                       GROUP_CONCAT(DISTINCT c.nombre ORDER BY c.nombre SEPARATOR ', ') AS category_name
                FROM ofertas AS o
                INNER JOIN oferta_producto AS op ON op.oferta_id = o.id
                INNER JOIN productos AS p ON p.id = op.producto_id
                INNER JOIN categorias AS c ON c.id = p.categoria_id
                WHERE o.activa = TRUE
                  AND ((o.tipo = 'descuento' AND o.valor > 0 AND o.valor <= 100)
                       OR o.tipo = '2x1'
                       OR (o.tipo = 'combo' AND o.valor > 0))
                  AND o.fecha_inicio <= CURRENT_TIMESTAMP
                  AND (o.fecha_fin IS NULL OR o.fecha_fin >= CURRENT_TIMESTAMP)
                  AND p.activo = TRUE
                  AND c.activa = TRUE
                GROUP BY o.id, o.nombre, o.descripcion, o.tipo, o.valor, o.fecha_fin
                ORDER BY o.fecha_fin IS NULL, o.fecha_fin, o.nombre";

        $statement = $this->database->query($sql);
        $offers = [];

        while ($offer = $statement->fetchObject(Offer::class)) {
            $offers[] = $offer;
        }

        return $offers;
    }

    public function getActiveOfferById(int $offerId): ?Offer
    {
        foreach ($this->getActiveDiscountOffers() as $offer) {
            if ($offer->getId() === $offerId) {
                return $offer;
            }
        }
        return null;
    }

    public function getActiveDiscountForProduct(int $offerId, int $productId): ?Offer
    {
        $sql = "SELECT o.id AS offer_id, o.nombre AS offer_name,
                       o.descripcion AS offer_description, o.tipo AS offer_type,
                       o.valor AS offer_value, p.id AS product_id,
                       p.nombre AS product_name, p.descripcion AS product_description,
                       p.precio AS product_price, p.imagen AS product_image,
                       c.nombre AS category_name
                FROM ofertas AS o
                INNER JOIN oferta_producto AS op ON op.oferta_id = o.id
                INNER JOIN productos AS p ON p.id = op.producto_id
                INNER JOIN categorias AS c ON c.id = p.categoria_id
                WHERE o.id = :offer_id
                  AND p.id = :product_id
                  AND o.activa = TRUE
                  AND o.tipo = 'descuento'
                  AND o.valor > 0 AND o.valor <= 100
                  AND o.fecha_inicio <= CURRENT_TIMESTAMP
                  AND (o.fecha_fin IS NULL OR o.fecha_fin >= CURRENT_TIMESTAMP)
                  AND p.activo = TRUE AND c.activa = TRUE
                LIMIT 1";

        $statement = $this->database->prepare($sql);
        $statement->bindValue(':offer_id', $offerId, PDO::PARAM_INT);
        $statement->bindValue(':product_id', $productId, PDO::PARAM_INT);
        $statement->execute();
        $offer = $statement->fetchObject(Offer::class);

        return $offer ?: null;
    }
}
