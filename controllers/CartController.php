<?php

require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/IngredientDAO.php';
require_once __DIR__ . '/../models/ProductDAO.php';
require_once __DIR__ . '/../models/OfferDAO.php';
class CartController
{
    public function index(): void
    {
    $cart = new Cart();

    $items = $cart->getItems();
    $subtotal = $cart->getSubtotal();
    $tax = $cart->getTax(0.015);
    $total = $cart->getTotal(0.015);
    $view = __DIR__ . '/../views/cart/index.php';
    require __DIR__ . '/../views/Main.php';
    }

    public function add(): void
    {
        $productId = filter_input(
            INPUT_POST,
            'product_id',
            FILTER_VALIDATE_INT
        );

        $quantity = filter_input(
            INPUT_POST,
            'quantity',
            FILTER_VALIDATE_INT
        );

        $ingredientIds = filter_input(
            INPUT_POST,
            'ingredient_ids',
            FILTER_UNSAFE_RAW,
            FILTER_REQUIRE_ARRAY
        );

        if ($productId === false || $productId === null || $productId < 1) {
            header('Location: index.php?controller=product&action=index');
            exit;
        }

        if ($quantity === false || $quantity === null || $quantity < 1) {
            $quantity = 1;
        }

        $productDAO = new ProductDAO();
        $ingredientDAO = new IngredientDAO();

        $product = $productDAO->getById($productId);

        if ($product === null) {
            showError(404, 'Product not found');
        }

        $ingredients = [];

        if (!empty($ingredientIds)) {
            foreach ($ingredientIds as $ingredientId) {
                $ingredient = $ingredientDAO->getById((int) $ingredientId);

                if ($ingredient !== null) {
                    $ingredients[] = $ingredient;
                }
            }
        }

        $cart = new Cart;
         
        $cart -> add(
            $product,
            $quantity,
            $ingredients
        );
        header('Location: index.php?controller=cart&action=index');
        exit;
    }

    public function addOffer(): void
    {
        $offerId = filter_input(INPUT_POST, 'offer_id', FILTER_VALIDATE_INT);
        if (!$offerId || $offerId < 1) {
            header('Location: index.php?controller=offer&action=index');
            exit;
        }

        $offer = (new OfferDAO())->getActiveOfferById($offerId);
        if ($offer === null) {
            header('Location: index.php?controller=offer&action=index');
            exit;
        }

        $productDAO = new ProductDAO();
        $products = [];
        foreach ($offer->getProductIds() as $productId) {
            $product = $productDAO->getById($productId);
            if ($product !== null) {
                $products[] = $product;
            }
        }
        if (empty($products)) {
            header('Location: index.php?controller=offer&action=index');
            exit;
        }

        $cart = new Cart();
        $type = $offer->getType();
        $baseTotal = array_sum(array_map(fn($product) => $product->getPrice(), $products));
        foreach ($products as $product) {
            $cartOffer = ['id' => $offer->getId(), 'name' => $offer->getName(), 'type' => $type];
            $quantity = 1;

            if ($type === 'descuento') {
                $cartOffer['discount'] = $offer->getValue();
            } elseif ($type === '2x1') {
                $quantity = 2;
            } elseif ($type === 'combo') {
                $cartOffer['allocated_price'] = $baseTotal > 0
                    ? $offer->getValue() * ($product->getPrice() / $baseTotal)
                    : 0;
            }

            $cart->add($product, $quantity, [], $cartOffer);
        }

        header('Location: index.php?controller=cart&action=index');
        exit;
    }

    public function remove(): void
    {
    $cartIndex = filter_input(
        INPUT_POST,
        'cart_index',
        FILTER_VALIDATE_INT
    );

    if (
    $cartIndex === false ||
    $cartIndex === null
    ) {
        header('Location: index.php?controller=cart&action=index');
        exit;
    }

    $cart = new Cart();
    $cart->remove($cartIndex);

    header('Location: index.php?controller=cart&action=index');
    exit;
    }
    public function updateQuantity(): void
    {
    $cartIndex = filter_input(
        INPUT_POST,
        'cart_index',
        FILTER_VALIDATE_INT
    );

    $updatedQuantity = filter_input(
        INPUT_POST,
        'quantity',
        FILTER_VALIDATE_INT
    );

    if (
    $cartIndex === false ||
    $cartIndex === null ||
    $updatedQuantity === false ||
    $updatedQuantity === null ||
    $updatedQuantity < 1
    ) {
        header('Location: index.php?controller=cart&action=index');
        exit;
    }

    $cart = new Cart();
    $cart->updateQuantity($cartIndex, $updatedQuantity);
    header('Location: index.php?controller=cart&action=index');
    exit;
    }
}
