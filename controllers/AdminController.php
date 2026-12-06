<?php

require_once __DIR__ . '/../models/ProductDAO.php';
require_once __DIR__ . '/../models/CategoryDAO.php';
require_once __DIR__ . '/../models/OrderDAO.php';
require_once __DIR__ . '/../models/UserDAO.php';
require_once __DIR__ . '/../models/AdminDAO.php';

class AdminController
{
    public function index(): void
    {
        $view = __DIR__ . '/../views/admin/Admin.php';
        require __DIR__ . '/../views/Main.php';
    }

    public function api(): void
    {
        $function = $_GET['function'] ?? '';
        $method = $_SERVER['REQUEST_METHOD'];
        $data = in_array($method, ['POST', 'PUT', 'DELETE'], true)
            ? json_decode(file_get_contents('php://input'), true)
            : [];
        if (!is_array($data)) {
            $data = [];
        }

        try {
            if ($method === 'POST' && $function === 'login') {
                $email = filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL);
                $password = (string) ($data['password'] ?? '');

                if ($email === false || $password === '') {
                    $this->sendJson(422, ['error' => 'Enter a valid email and password.']);
                    return;
                }

                $user = (new UserDAO())->getByEmail($email);
                if ($user === null || $user->getRole() !== 'admin'
                    || !password_verify($password, $user->getPassword())) {
                    $this->sendJson(401, ['error' => 'Invalid login or admin access is not allowed.']);
                    return;
                }

                session_regenerate_id(true);
                $_SESSION['user_id'] = $user->getId();
                $_SESSION['user_role'] = $user->getRole();
                $this->sendJson(200, ['message' => 'Admin login successful.']);
                return;
            }

            if ($method === 'GET' && $function === 'session') {
                if (($_SESSION['user_role'] ?? '') === 'admin') {
                    $this->sendJson(200, ['loggedIn' => true]);
                } else {
                    $this->sendJson(401, ['error' => 'Admin login required.']);
                }
                return;
            }

            if ($method === 'POST' && $function === 'logout') {
                unset($_SESSION['user_id'], $_SESSION['user_role']);
                session_regenerate_id(true);
                $this->sendJson(200, ['message' => 'Logged out.']);
                return;
            }

            if (($_SESSION['user_role'] ?? '') !== 'admin') {
                $this->sendJson(403, ['error' => 'Admin access required.']);
                return;
            }

            if ($method === 'GET' && $function === 'todos') {
                $adminDAO = new AdminDAO();
                $this->sendJson(200, [
                    'products' => $adminDAO->countAllProducts(),
                    'users' => $adminDAO->countAllUsers(),
                    'categories' => $adminDAO->countAllCategories(),
                    'orders' => $adminDAO->countAllOrders(),
                ]);
                return;
            }

            if ($method === 'GET' && $function === 'products') {
                $this->sendJson(200, (new ProductDAO())->getAllProductsjson());
                return;
            }
            if ($method === 'GET' && $function === 'categories') {
                $this->sendJson(200, (new CategoryDAO())->getAllForAdmin());
                return;
            }
            if ($method === 'GET' && $function === 'orders') {
                $this->sendJson(200, (new OrderDAO())->getAllForAdmin());
                return;
            }
            if ($method === 'GET' && $function === 'users') {
                $this->sendJson(200, (new UserDAO())->getAllForAdmin());
                return;
            }

            if ($method === 'GET' && $function === 'user-orders') {
                $userId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
                if ($userId === false || $userId === null || $userId < 1) {
                    $this->sendJson(422, ['error' => 'Invalid user ID.']);
                    return;
                }

                $orderDAO = new OrderDAO();
                $orders = $orderDAO->getOrdersByUserId($userId);
                foreach ($orders as $orderIndex => $order) {
                    $orders[$orderIndex]['details'] = $orderDAO->getOrderDetailsForAdmin((int) $order['id']);
                }
                $this->sendJson(200, $orders);
                return;
            }

            if ($method === 'GET' && $function === 'order-details') {
                $orderId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
                if ($orderId === false || $orderId === null || $orderId < 1) {
                    $this->sendJson(422, ['error' => 'Invalid order ID.']);
                    return;
                }

                $this->sendJson(200, (new OrderDAO())->getOrderDetailsForAdmin($orderId));
                return;
            }

            if ($method === 'POST' && $function === 'order-items') {
                $orderId = filter_var($data['order_id'] ?? null, FILTER_VALIDATE_INT);
                $productId = filter_var($data['product_id'] ?? null, FILTER_VALIDATE_INT);
                $quantity = filter_var($data['quantity'] ?? 1, FILTER_VALIDATE_INT);
                if (!$orderId || !$productId || !$quantity || $orderId < 1 || $productId < 1 || $quantity < 1) {
                    $this->sendJson(422, ['error' => 'Enter valid order, product, and quantity values.']);
                    return;
                }

                (new OrderDAO())->addProductToOrder($orderId, $productId, $quantity);
                $this->sendJson(200, ['message' => 'Product added and order total updated.']);
                return;
            }

            if ($method === 'DELETE' && $function === 'order-items') {
                $orderId = filter_var($data['order_id'] ?? null, FILTER_VALIDATE_INT);
                $detailId = filter_var($data['detail_id'] ?? null, FILTER_VALIDATE_INT);
                if (!$orderId || !$detailId || $orderId < 1 || $detailId < 1) {
                    $this->sendJson(422, ['error' => 'Invalid order or item ID.']);
                    return;
                }

                (new OrderDAO())->removeProductFromOrder($orderId, $detailId);
                $this->sendJson(200, ['message' => 'Product removed and order total updated.']);
                return;
            }

            if ($method === 'POST' && $function === 'activate-product') {
                $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
                if ($id === false || $id === null || $id < 1) {
                    $this->sendJson(422, ['error' => 'Invalid product ID.']);
                    return;
                }

                (new ProductDAO())->activateAdminProduct($id);
                $this->sendJson(200, ['message' => 'Product activated.']);
                return;
            }

            if ($method === 'POST' && $function === 'products') {
                if (!$this->validProductData($data)) {
                    $this->sendJson(422, ['error' => 'Enter a product name, valid category ID, and non-negative price.']);
                    return;
                }
                $productId = (new ProductDAO())->createAdminProduct(
                    (int) ($data['categoria_id'] ?? 0),
                    trim((string) ($data['nombre'] ?? '')),
                    $this->nullableText($data['descripcion'] ?? null),
                    (float) ($data['precio'] ?? 0),
                    $this->nullableText($data['imagen'] ?? null)
                );
                $this->sendJson(201, ['id' => $productId, 'message' => 'Product added.']);
                return;
            }
            if ($method === 'PUT' && $function === 'products') {
                if (!$this->validProductData($data) || (int) ($data['id'] ?? 0) < 1) {
                    $this->sendJson(422, ['error' => 'Enter a valid product ID, name, category ID, and price.']);
                    return;
                }
                (new ProductDAO())->updateAdminProduct(
                    (int) ($data['id'] ?? 0),
                    (int) ($data['categoria_id'] ?? 0),
                    trim((string) ($data['nombre'] ?? '')),
                    $this->nullableText($data['descripcion'] ?? null),
                    (float) ($data['precio'] ?? 0),
                    $this->nullableText($data['imagen'] ?? null)
                );
                $this->sendJson(200, ['message' => 'Product updated.']);
                return;
            }
            if ($method === 'DELETE' && $function === 'products') {
                $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
                if ($id === false || $id === null || $id < 1) {
                    $this->sendJson(422, ['error' => 'Invalid product ID.']);
                    return;
                }
                (new ProductDAO())->deactivateAdminProduct($id);
                $this->sendJson(200, ['message' => 'Product deactivated.']);
                return;
            }
            if ($method === 'POST' && $function === 'categories') {
                if (trim((string) ($data['nombre'] ?? '')) === '') {
                    $this->sendJson(422, ['error' => 'Category name is required.']);
                    return;
                }
                $id = (new CategoryDAO())->create(
                    trim((string) ($data['nombre'] ?? '')),
                    $this->nullableText($data['descripcion'] ?? null)
                );
                $this->sendJson(201, ['id' => $id, 'message' => 'Category added.']);
                return;
            }
            if ($method === 'PUT' && $function === 'categories') {
                if ((int) ($data['id'] ?? 0) < 1 || trim((string) ($data['nombre'] ?? '')) === '') {
                    $this->sendJson(422, ['error' => 'A valid category ID and name are required.']);
                    return;
                }
                (new CategoryDAO())->update(
                    (int) ($data['id'] ?? 0),
                    trim((string) ($data['nombre'] ?? '')),
                    $this->nullableText($data['descripcion'] ?? null)
                );
                $this->sendJson(200, ['message' => 'Category updated.']);
                return;
            }
            if ($method === 'DELETE' && $function === 'categories') {
                $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
                if ($id === false || $id === null || $id < 1) {
                    $this->sendJson(422, ['error' => 'Invalid category ID.']);
                    return;
                }
                (new CategoryDAO())->deactivate($id);
                $this->sendJson(200, ['message' => 'Category deactivated.']);
                return;
            }

            if ($method === 'PUT' && $function === 'orders') {
                $validStatuses = ['pendiente', 'confirmado', 'preparando', 'enviado', 'entregado', 'cancelado'];
                $status = (string) ($data['estado'] ?? '');
                if (!in_array($status, $validStatuses, true)) {
                    $this->sendJson(422, ['error' => 'Invalid order status.']);
                    return;
                }
                $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
                if ($id === false || $id === null || $id < 1) {
                    $this->sendJson(422, ['error' => 'Invalid order ID.']);
                    return;
                }
                (new OrderDAO())->updateStatus($id, $status);
                $this->sendJson(200, ['message' => 'Order status updated.']);
                return;
            }

            if ($method === 'POST' && $function === 'users') {
                $name = trim((string) ($data['nombre'] ?? ''));
                $email = filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL);
                $password = (string) ($data['password'] ?? '');
                if ($name === '' || $email === false || strlen($password) < 8) {
                    $this->sendJson(422, ['error' => 'Provide a name, valid email, and password of at least 8 characters.']);
                    return;
                }
                $id = (new UserDAO())->create(
                    $name,
                    $email,
                    password_hash($password, PASSWORD_DEFAULT),
                    $this->nullableText($data['telefono'] ?? null),
                    $this->nullableText($data['direccion'] ?? null),
                    null
                );
                $this->sendJson(201, ['id' => $id, 'message' => 'User added.']);
                return;
            }
            if ($method === 'PUT' && $function === 'users') {
                $name = trim((string) ($data['nombre'] ?? ''));
                $email = filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL);
                $role = (string) ($data['rol'] ?? '');
                if ($name === '' || $email === false || !in_array($role, ['usuario', 'admin'], true)) {
                    $this->sendJson(422, ['error' => 'Provide a name, valid email, and valid role.']);
                    return;
                }
                $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
                if ($id === false || $id === null || $id < 1) {
                    $this->sendJson(422, ['error' => 'Invalid user ID.']);
                    return;
                }
                (new UserDAO())->updateAdminUser(
                    $id, $name, $email,
                    $this->nullableText($data['telefono'] ?? null),
                    $this->nullableText($data['direccion'] ?? null), $role
                );
                $this->sendJson(200, ['message' => 'User updated.']);
                return;
            }
            if ($method === 'DELETE' && $function === 'users') {
                $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
                if ($id === false || $id === null || $id < 1 || $id === (int) ($_SESSION['user_id'] ?? 0)) {
                    $this->sendJson(422, ['error' => 'Invalid user ID or you cannot delete your own account here.']);
                    return;
                }
                (new UserDAO())->deleteById($id);
                $this->sendJson(200, ['message' => 'User deleted.']);
                return;
            }

            $this->sendJson(400, ['error' => 'Unknown API operation.']);
        } catch (PDOException $exception) {
            $this->sendJson(409, ['error' => 'The change could not be saved. Check for duplicate values or records linked to this one.']);
        } catch (InvalidArgumentException $exception) {
            $this->sendJson(422, ['error' => $exception->getMessage()]);
        } catch (Throwable $exception) {
            $this->sendJson(500, ['error' => 'The request could not be completed.']);
        }
    }

    private function nullableText(mixed $value): ?string
    {
        $value = trim((string) ($value ?? ''));
        return $value === '' ? null : $value;
    }

    private function validProductData(array $data): bool
    {
        $categoryId = filter_var($data['categoria_id'] ?? null, FILTER_VALIDATE_INT);
        $price = filter_var($data['precio'] ?? null, FILTER_VALIDATE_FLOAT);
        return trim((string) ($data['nombre'] ?? '')) !== ''
            && $categoryId !== false && $categoryId !== null && $categoryId > 0
            && $price !== false && $price >= 0;
    }

    private function sendJson(int $status, array $data): void
    {
        http_response_code($status);
        echo json_encode($data);
    }
}
