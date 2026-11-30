<?php

require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/OrderDAO.php';
require_once __DIR__ . '/../models/UserDAO.php';

class OrderController
{
    public function index(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php?controller=user&action=login');
            exit;
        }

        $cart = new Cart();
        $items = $cart->getItems();

        if (empty($items)) {
            header('Location: index.php?controller=cart&action=index');
            exit;
        }

        $user = (new UserDAO())->getById((int) $_SESSION['user_id']);

        if ($user === null) {
            unset($_SESSION['user_id'], $_SESSION['user_role']);
            header('Location: index.php?controller=user&action=login');
            exit;
        }

        $subtotal = $cart->getSubtotal();
        $tax = $cart->getTax(0.015);
        $total = $subtotal + $tax;

        $view = __DIR__ . '/../views/orders/Checkout.php';
        require __DIR__ . '/../views/Main.php';
    }

    public function placeOrder(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=order&action=index');
            exit;
        }

        if (empty($_SESSION['user_id'])) {
            header('Location: index.php?controller=user&action=login');
            exit;
        }

        if (($_POST['payment_method'] ?? '') !== 'simulado') {
            header('Location: index.php?controller=order&action=index');
            exit;
        }

        $cart = new Cart();
        $items = $cart->getItems();

        if (empty($items)) {
            header('Location: index.php?controller=cart&action=index');
            exit;
        }

        $subtotal = $cart->getSubtotal();
        $total = $cart->getTotal(0.015);

        try {
            $orderId = (new OrderDAO())->createOrderWithItems(
                (int) $_SESSION['user_id'],
                $items,
                $subtotal,
                $total
            );
        } catch (Throwable $error) {
            error_log('Order creation failed: ' . $error->getMessage());
            showError(500, 'We could not place your order. Please try again.');
        }

        unset($_SESSION['cart']);
        $_SESSION['last_order_id'] = $orderId;

        header('Location: index.php?controller=order&action=confirmation');
        exit;
    }

    public function confirmation(): void
    {
        if (empty($_SESSION['last_order_id'])) {
            header('Location: index.php?controller=product&action=index');
            exit;
        }

        $orderId = (int) $_SESSION['last_order_id'];
        unset($_SESSION['last_order_id']);
        $view = __DIR__ . '/../views/orders/Confirmation.php';
        require __DIR__ . '/../views/Main.php';
    }
}
