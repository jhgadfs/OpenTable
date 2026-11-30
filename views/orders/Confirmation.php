<link rel="stylesheet" href="public/css/checkout.css">

<main class="checkout-page">
    <section class="checkout-card">
        <p class="checkout-eyebrow">Order received</p>
        <h1>Thank you for your order!</h1>
        <p>Your order number is <strong>#<?= (int) $orderId ?></strong>.</p>
        <a class="checkout-submit" href="index.php?controller=product&action=index">Back to menu</a>
    </section>
</main>
