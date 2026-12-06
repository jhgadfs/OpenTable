<link rel="stylesheet" href="public/css/checkout.css">

<main class="checkout-page">
    <section class="checkout-card">
        <p class="checkout-eyebrow">Something went wrong</p>
        <h1>Error <?= (int) $errorCode ?></h1>
        <p><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></p>
        <a class="checkout-submit" href="index.php?controller=cart&action=index">Back to cart</a>
    </section>
</main>
