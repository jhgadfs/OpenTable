<?php
function escapeCartValue(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>

<link rel="stylesheet" href="public/css/checkout.css">

<main class="checkout-page">
    <a class="checkout-back-link" href="index.php?controller=cart&action=index">← Back to cart</a>

    <header class="checkout-heading">
        <p class="checkout-eyebrow">Almost there</p>
        <h1>Checkout</h1>
        <p>Confirm where your order should go and review it before placing the order.</p>
    </header>

    <form class="checkout-layout" action="index.php?controller=order&action=placeOrder" method="post">
        <div class="checkout-form-column">
            <section class="checkout-card">
                <div class="checkout-card-heading">
                    <span class="checkout-step">1</span>
                    <div>
                        <h2>Contact and delivery</h2>
                        <p>We’ll use these details for this order.</p>
                    </div>
                </div>

                <div class="checkout-fields">
                    <div class="checkout-field">
                        <label for="checkout-name">Full name</label>
                        <input type="text" id="checkout-name" name="name" autocomplete="name" required>
                    </div>
                    <div class="checkout-field">
                        <label for="checkout-email">Email address</label>
                        <input type="email" id="checkout-email" name="email" autocomplete="email" required>
                    </div>
                    <div class="checkout-field">
                        <label for="checkout-phone">Phone number</label>
                        <input type="tel" id="checkout-phone" name="phone" autocomplete="tel" required>
                    </div>
                    <div class="checkout-field checkout-field-wide">
                        <label for="checkout-address">Delivery address</label>
                        <input type="text" id="checkout-address" name="address" autocomplete="street-address" required>
                    </div>
                    <div class="checkout-field checkout-field-wide">
                        <label for="checkout-notes">Delivery notes <span>(optional)</span></label>
                        <textarea id="checkout-notes" name="delivery_notes" rows="3" placeholder="Anything the restaurant should know?"></textarea>
                    </div>
                </div>
            </section>

            <section class="checkout-card">
                <div class="checkout-card-heading">
                    <span class="checkout-step">2</span>
                    <div>
                        <h2>Payment</h2>
                        <p>This project currently uses simulated payment.</p>
                    </div>
                </div>

                <label class="checkout-payment-option">
                    <input type="radio" name="payment_method" value="simulado" checked>
                    <span>
                        <strong>test</strong>
                    </span>
                </label>
            </section>
        </div>

        <aside class="checkout-summary">
            <h2>Your order</h2>

            <div class="checkout-order-items">
                <?php if (!empty($items)): ?>
                    <?php foreach ($items as $item): ?>
                        <div class="checkout-order-item">
                            <div>
                                <strong><?= htmlspecialchars($item['product']->getName(), ENT_QUOTES, 'UTF-8') ?></strong>
                                <?php if (!empty($item['offer'])): ?>
                                    <span><?= htmlspecialchars($item['offer']['name'], ENT_QUOTES, 'UTF-8') ?> — <?= number_format((float) $item['offer']['discount'], 0) ?>% off</span>
                                <?php endif; ?>
                                <span>Quantity: <?= (int) $item['quantity'] ?></span>
                            </div>
                            <strong><?= number_format($cart->getItemTotal($item), 2) ?>€</strong>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="checkout-empty">Your cart is empty.</p>
                <?php endif; ?>
            </div>

            <div class="checkout-totals">
                <div><span>Subtotal</span><strong><?= number_format((float) ($subtotal ?? 0), 2) ?>€</strong></div>
                <div><span>Delivery</span><strong>0.00€</strong></div>
                <div><span>Tax</span><strong><?= number_format((float) ($tax ?? 0), 2) ?>€</strong></div>
                <div class="checkout-grand-total"><span>Total</span><strong><?= number_format((float) ($total ?? 0), 2) ?>€</strong></div>
            </div>

            <button class="checkout-submit" type="submit" <?= empty($items) ? 'disabled' : '' ?>>Place order</button>
            <p class="checkout-terms">By placing your order, you confirm the details above are correct.</p>
        </aside>
    </form>
</main>
