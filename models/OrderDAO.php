<?php

require_once __DIR__ . '/../config/Database.php';

class OrderDAO
{
    private mysqli $database;

    public function __construct()
    {
        $this->database = getMysqliConnection();
    }

    public function getAllForAdmin(): array
    {
        $sql = "SELECT p.id, p.usuario_id, u.nombre AS usuario, p.estado,
                       p.fecha_pedido, p.subtotal, p.descuento, p.total,
                       p.metodo_pago, p.estado_pago
                FROM pedidos AS p
                INNER JOIN usuarios AS u ON u.id = p.usuario_id
                ORDER BY p.fecha_pedido DESC";

        $result = $this->database->query($sql);
        $orders = [];

        while ($order = $result->fetch_assoc()) {
            $orders[] = $order;
        }

        return $orders;
    }

    public function updateStatus(int $id, string $status): void
    {
        $sql = "UPDATE pedidos SET estado = ? WHERE id = ?";
        $statement = $this->database->prepare($sql);
        $statement->bind_param('si', $status, $id);
        $statement->execute();
        $statement->close();
    }

    public function createOrderWithItems(
        int $userId,
        array $items,
        float $subtotal,
        float $total
    ): int {
        $this->database->begin_transaction();

        try {
            $orderSql = "INSERT INTO pedidos
                            (usuario_id, estado, subtotal, descuento, total, metodo_pago, estado_pago)
                         VALUES (?, 'pendiente', ?, 0, ?, 'simulado', 'pendiente')";
            $orderStatement = $this->database->prepare($orderSql);
            $orderStatement->bind_param('idd', $userId, $subtotal, $total);
            $orderStatement->execute();
            $orderId = $this->database->insert_id;
            $orderStatement->close();

            $detailSql = "INSERT INTO pedido_detalle
                            (pedido_id, producto_id, nombre_producto, precio_unitario, cantidad, subtotal)
                          VALUES (?, ?, ?, ?, ?, ?)";
            $detailStatement = $this->database->prepare($detailSql);

            $ingredientSql = "INSERT INTO pedido_detalle_ingrediente
                                (pedido_detalle_id, ingrediente_id, nombre_ingrediente, precio_extra, accion)
                              VALUES (?, ?, ?, ?, 'añadido')";
            $ingredientStatement = $this->database->prepare($ingredientSql);

            foreach ($items as $item) {
                $product = $item['product'];
                $quantity = (int) $item['quantity'];
                $productId = $product->getId();
                $productName = $product->getName();
                $unitPrice = $product->getPrice();
                $lineTotal = $unitPrice * $quantity;
                $detailSubtotal = $lineTotal;

                foreach ($item['ingredients'] as $ingredient) {
                    $detailSubtotal += $ingredient->getPrice() * $quantity;
                }

                $detailStatement->bind_param(
                    'iisdid',
                    $orderId,
                    $productId,
                    $productName,
                    $unitPrice,
                    $quantity,
                    $detailSubtotal
                );
                $detailStatement->execute();
                $detailId = $this->database->insert_id;

                foreach ($item['ingredients'] as $ingredient) {
                    $ingredientId = $ingredient->getId();
                    $ingredientName = $ingredient->getName();
                    $ingredientPrice = $ingredient->getPrice();
                    $action = 'añadido';

                    $ingredientStatement->bind_param(
                        'iisds',
                        $detailId,
                        $ingredientId,
                        $ingredientName,
                        $ingredientPrice,
                        $action
                    );
                    $ingredientStatement->execute();
                }
            }

            $detailStatement->close();
            $ingredientStatement->close();
            $this->database->commit();

            return $orderId;
        } catch (Throwable $error) {
            $this->database->rollback();
            throw $error;
        }
    }
}
