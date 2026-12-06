<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/Order.php';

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

    public function getOrderDetailsForAdmin(int $orderId): array
    {
        $sql = "SELECT id, pedido_id, producto_id, nombre_producto,
                       precio_unitario, cantidad, subtotal
                FROM pedido_detalle
                WHERE pedido_id = ?
                ORDER BY id ASC";
        $statement = $this->database->prepare($sql);
        $statement->bind_param('i', $orderId);
        $statement->execute();
        $result = $statement->get_result();
        $details = [];

        while ($detail = $result->fetch_assoc()) {
            $detail['ingredients'] = $this->getOrderIngredients((int) $detail['id']);
            $details[] = $detail;
        }

        $statement->close();
        return $details;
    }

    public function addProductToOrder(int $orderId, int $productId, int $quantity): void
    {
        $productStatement = $this->database->prepare(
            "SELECT nombre, precio FROM productos WHERE id = ? AND activo = TRUE"
        );
        $productStatement->bind_param('i', $productId);
        $productStatement->execute();
        $product = $productStatement->get_result()->fetch_assoc();
        $productStatement->close();

        if ($product === null) {
            throw new InvalidArgumentException('Product not found or inactive.');
        }

        $unitPrice = (float) $product['precio'];
        $productName = (string) $product['nombre'];
        $lineTotal = $unitPrice * $quantity;
        $statement = $this->database->prepare(
            "INSERT INTO pedido_detalle
                (pedido_id, producto_id, nombre_producto, precio_unitario, cantidad, subtotal)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $statement->bind_param('iisdid', $orderId, $productId, $productName, $unitPrice, $quantity, $lineTotal);
        $statement->execute();
        $statement->close();
        $this->recalculateOrderTotal($orderId);
    }

    public function removeProductFromOrder(int $orderId, int $detailId): void
    {
        $this->database->begin_transaction();

        try {
            $ingredientStatement = $this->database->prepare(
                "DELETE i FROM pedido_detalle_ingrediente AS i
                 INNER JOIN pedido_detalle AS d ON d.id = i.pedido_detalle_id
                 WHERE d.id = ? AND d.pedido_id = ?"
            );
            $ingredientStatement->bind_param('ii', $detailId, $orderId);
            $ingredientStatement->execute();
            $ingredientStatement->close();

            $detailStatement = $this->database->prepare(
                "DELETE FROM pedido_detalle WHERE id = ? AND pedido_id = ?"
            );
            $detailStatement->bind_param('ii', $detailId, $orderId);
            $detailStatement->execute();
            $deleted = $detailStatement->affected_rows;
            $detailStatement->close();

            if ($deleted === 0) {
                throw new InvalidArgumentException('Order item not found.');
            }

            $this->recalculateOrderTotal($orderId);
            $this->database->commit();
        } catch (Throwable $error) {
            $this->database->rollback();
            throw $error;
        }
    }

    private function recalculateOrderTotal(int $orderId): void
    {
        $statement = $this->database->prepare(
            "SELECT COALESCE(SUM(subtotal), 0) AS subtotal
             FROM pedido_detalle WHERE pedido_id = ?"
        );
        $statement->bind_param('i', $orderId);
        $statement->execute();
        $subtotal = (float) $statement->get_result()->fetch_assoc()['subtotal'];
        $statement->close();

        $total = $subtotal * 1.015;
        $update = $this->database->prepare(
            "UPDATE pedidos SET subtotal = ?, total = ? WHERE id = ?"
        );
        $update->bind_param('ddi', $subtotal, $total, $orderId);
        $update->execute();
        $update->close();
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
                              VALUES (?, ?, ?, ?, ?)";
            $ingredientStatement = $this->database->prepare($ingredientSql);

            foreach ($items as $item) {
                $product = $item['product'];
                $quantity = (int) $item['quantity'];
                $productId = $product->getId();
                $productName = $product->getName();
                $unitPrice = $product->getPrice();

                if (!empty($item['offer'])) {
                    $offerType = $item['offer']['type'] ?? 'descuento';
                    if ($offerType === 'descuento') {
                        $discount = (float) ($item['offer']['discount'] ?? 0);
                        $unitPrice *= 1 - ($discount / 100);
                    } elseif ($offerType === 'combo') {
                        $unitPrice = (float) ($item['offer']['allocated_price'] ?? 0);
                    } elseif ($offerType === '2x1') {
                        $unitPrice *= (int) ceil($quantity / 2) / $quantity;
                    }
                }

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
    public function getOrder(int $userId): ?Order
    {
        $sql = "SELECT * FROM pedidos WHERE usuario_id = ?
                ORDER BY id DESC
                LIMIT 1";
        $statement = $this->database->prepare($sql);
        $statement->bind_param('i', $userId);
        $statement->execute();
        $result = $statement->get_result();
        $orderData = $result->fetch_assoc();
        $statement->close();

        if ($orderData) {
            $order = new Order();
            $order->id = (int) $orderData['id'];
            $order->fecha = (string) $orderData['fecha_pedido'];
            $order->total = (float) $orderData['total'];
            $order->estado = (string) $orderData['estado'];
            $order->usuario_id = (int) $orderData['usuario_id'];
            return $order;
        }

        return null;
    }

    public function getOrdersByUserId(int $userId): array
    {
        $sql = "SELECT id, usuario_id, estado, fecha_pedido, subtotal,
                       descuento, total, metodo_pago, estado_pago
                FROM pedidos
                WHERE usuario_id = ?
                ORDER BY fecha_pedido DESC, id DESC";
        $statement = $this->database->prepare($sql);
        $statement->bind_param('i', $userId);
        $statement->execute();
        $result = $statement->get_result();
        $orders = [];

        while ($order = $result->fetch_assoc()) {
            $orders[] = $order;
        }

        $statement->close();
        return $orders;
    }

    public function getOrderDetailsForUser(int $orderId, int $userId): array
    {
        $sql = "SELECT d.id, d.pedido_id, d.producto_id, d.nombre_producto,
                       d.precio_unitario, d.cantidad, d.subtotal
                FROM pedido_detalle AS d
                INNER JOIN pedidos AS p ON p.id = d.pedido_id
                WHERE d.pedido_id = ? AND p.usuario_id = ?
                ORDER BY d.id ASC";
        $statement = $this->database->prepare($sql);
        $statement->bind_param('ii', $orderId, $userId);
        $statement->execute();
        $result = $statement->get_result();
        $details = [];

        while ($detail = $result->fetch_assoc()) {
            $details[] = $detail;
        }

        $statement->close();
        return $details;
    }

    public function getOrderDetail(int $orderId): array
    {
        $sql = "SELECT id, pedido_id, producto_id, nombre_producto, precio_unitario, cantidad, subtotal
                FROM pedido_detalle
                WHERE pedido_id = ?
                ORDER BY id ASC";
        $statement = $this->database->prepare($sql);
        $statement->bind_param('i', $orderId);
        $statement->execute();
        $result = $statement->get_result();
        $orderDetails = [];

        while ($detailData = $result->fetch_assoc()) {
            $orderDetails[] = $detailData;
        }

        $statement->close();
        return $orderDetails;
    }
    public function getOrderIngredients(int $detailId): array
    {
        $sql = "SELECT id, pedido_detalle_id, ingrediente_id, nombre_ingrediente, precio_extra, accion
                FROM pedido_detalle_ingrediente
                WHERE pedido_detalle_id = ?
                ORDER BY id ASC";
        $statement = $this->database->prepare($sql);
        $statement->bind_param('i', $detailId);
        $statement->execute();
        $result = $statement->get_result();
        $orderDetails = [];

        while ($detailData = $result->fetch_assoc()) {
            $orderDetails[] = $detailData;
        }

        $statement->close();
        return $orderDetails;
    }
}
