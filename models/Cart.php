<?php
require_once __DIR__ . '/Product.php';
class Cart
{
    private array $items;

    public function __construct()
    {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $this->items = &$_SESSION['cart'];
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function add(
        Product $product,
        int $quantity,
        array $ingredients,
        ?array $offer = null
    ): void {
        $this->items[] = [
            'product' => $product,
            'quantity' => $quantity,
            'ingredients' => $ingredients,
            'offer' => $offer
        ];
    }

    public function remove(int $index): void
    {
        if (isset($this->items[$index])) {
            unset($this->items[$index]);
            $this->items = array_values($this->items);
        }
    }

    public function updateQuantity(int $index, int $quantity): void
    {
        if (isset($this->items[$index]) && $quantity > 0) {
            $this->items[$index]['quantity'] = $quantity;
        }
    }

    public function getItemTotal(array $item): float
    {
        $price = $item['product']->getPrice();

        if (!empty($item['offer'])) {
            $type = $item['offer']['type'] ?? 'descuento';
            if ($type === 'descuento') {
                $discount = (float) ($item['offer']['discount'] ?? 0);
                $price *= 1 - ($discount / 100);
            } elseif ($type === 'combo') {
                $price = (float) ($item['offer']['allocated_price'] ?? 0);
            } elseif ($type === '2x1') {
                $quantity = (int) $item['quantity'];
                $price *= (int) ceil($quantity / 2);
                foreach ($item['ingredients'] as $ingredient) {
                    $price += $ingredient->getPrice() * $quantity;
                }
                return $price;
            }
        }

        foreach ($item['ingredients'] as $ingredient) {
            $price += $ingredient->getPrice();
        }

        return $price * $item['quantity'];
    }

    public function getSubtotal(): float
    {
        $subtotal = 0;

        foreach ($this->items as $item) {
            $subtotal += $this->getItemTotal($item);
        }

        return $subtotal;
    }

    public function getTax(float $taxRate): float
    {
        return $this->getSubtotal() * $taxRate;
    }

    public function getTotal(float $taxRate): float
    {
        return $this->getSubtotal() + $this->getTax($taxRate);
    }
}
