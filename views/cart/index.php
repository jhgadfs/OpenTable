<?php
function escapeCartValue(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<main class="cart-page">
        <a class="cart-back-link" href="index.php?controller=product&action=index">← Back to menu</a>

        <section class="cart-heading">
            <p>Your order</p>
            <h1>Your cart</h1>
        </section>

        <div>
            
        </div>
        <div class="cart-layout">
            <section class="cart-items" aria-label="Cart items">
                <?php
                if (!empty($items)):
                ?>
                    <?php foreach ($items as $cartIndex => $item): ?>
                        <article class="cart-item">
                            <img src="public/img/productos/productosWebp/<?php echo escapeCartValue($item['product']->getName()); ?>.webp" alt="<?php echo escapeCartValue($item['product']->getName()); ?>">

                            <div class="cart-item-info">
                                <p class="category-name"><?= escapeCartValue($item['product']->getCategory())?></p>
                                <h2><?php echo escapeCartValue($item['product']->getName()); ?></h2>
                                <?php if (!empty($item['offer'])): ?>
                                    <p class="cart-offer-label"><?= escapeCartValue($item['offer']['name']) ?> — <?= number_format((float) $item['offer']['discount'], 0) ?>% off</p>
                                <?php endif; ?>
                                <p><?php echo escapeCartValue($item['product']->getDescription()); ?></p>
                                <p>Additional Ingredients: |
                                <?php if(!empty($item['ingredients'])): ?>
                                    <?php foreach($item['ingredients'] as $ingredient): ?>
                                        <?php echo escapeCartValue($ingredient -> getName());?> {
                                        <?php echo escapeCartValue(number_format($ingredient -> getPrice(), 2)) ?> € 
                                        } |
                                    <?php endforeach ?>
                                <?php else: ?>
                                    None |
                                <?php endif ?>
                                </p>
                                <div class="cart-forms">
                                    <form class="cart-item-controls" action="index.php?controller=cart&action=updateQuantity" method="post">
                                        <input type="hidden" name="cart_index" value="<?= $cartIndex ?>">
                                        <label for="quantity-<?php echo $cartIndex; ?>">Quantity</label>
                                        <input type="number" id="quantity-<?php echo $cartIndex; ?>" name="quantity" min="1" value="<?php echo escapeCartValue($item['quantity']); ?>">
                                        <button type="submit" name="action" value="update">Update quantity</button>
                                    </form>
                                    <form class="cart-item-controls" action="index.php?controller=cart&action=remove" method="post">
                                        <input type="hidden" name="cart_index" value="<?= $cartIndex ?>">
                                        <button type="submit" name="action" value="remove">Remove</button>
                                    </form>
                                </div>
                            </div>
                                <strong><?php echo escapeCartValue(number_format($cart -> getItemTotal($item), 2)); ?>€</strong>
                            </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Your cart is empty.</p>
                <?php endif; ?>
            </section>
                <?php if(!empty($items)): ?>
                <aside class="cart-summary">
                    <h2>Order summary</h2>
                    <div class="summary-row"><span>Subtotal</span><strong><?php echo escapeCartValue(number_format($subtotal, 2)); ?>€</strong></div>
                    <div class="summary-row"><span>Delivery fee</span><strong>0.00€</strong></div>
                    <div class="summary-row"><span>Tax</span><strong><?php echo escapeCartValue(number_format($tax, 2))?> €</strong></div>
                    <hr>
                    <div class="summary-row summary-total"><span>Total</span><strong><?php echo escapeCartValue(number_format($total, 2)); ?>€</strong></div>
                    <a href="index.php?controller=order&action=index" class="cart-button checkout-button">Continue to checkout</a>
                </aside>
            <?php else: ?>
            <p></p>
            <?php endif; ?>
        </div>
</main>
