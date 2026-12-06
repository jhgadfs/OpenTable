<?php
function escapeOfferValue(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<link rel="stylesheet" href="public/css/offers.css">

<main class="offers-page">
    <header class="offers-heading">
        <p>Something special for you</p>
        <h1>Today's offers</h1>
        <span>Explore limited-time savings on some of our favourite dishes.</span>
    </header>

    <?php if (empty($offers)): ?>
        <p class="offers-empty">There are no active offers right now. Please check back soon.</p>
    <?php else: ?>
        <section class="offers-grid" aria-label="Available offers">
            <?php foreach ($offers as $offer):
                $imageName = $offer->getImageName() . '.webp';
                $imageUrl = 'public/img/productos/productosWebp/' . rawurlencode($imageName);
                $imagePath = __DIR__ . '/../../public/img/productos/productosWebp/' . $imageName;
                $type = $offer->getType();
                $regularPrice = $offer->getProductPrice();
                $offerPrice = $type === 'descuento'
                    ? $regularPrice * (1 - $offer->getValue() / 100)
                    : ($type === 'combo' ? $offer->getValue() : $regularPrice);
                $badge = $type === 'descuento'
                    ? number_format($offer->getValue(), 0) . '% off'
                    : ($type === '2x1' ? '2 for 1' : 'Combo price');
            ?>
                <article class="offer-card">
                    <?php if (file_exists($imagePath)): ?>
                        <img src="<?= $imageUrl ?>" alt="<?= escapeOfferValue($offer->getProductName()) ?>">
                    <?php else: ?>
                        <div class="offer-image-placeholder">Dish image coming soon</div>
                    <?php endif; ?>

                    <div class="offer-card-content">
                        <p class="offer-badge"><?= escapeOfferValue($badge) ?></p>
                        <p class="offer-category"><?= escapeOfferValue($offer->getCategoryName()) ?></p>
                        <h2><?= escapeOfferValue($offer->getName()) ?></h2>
                        <p class="offer-description"><?= escapeOfferValue($offer->getDescription()) ?></p>
                        <p class="offer-product-name"><?= escapeOfferValue($offer->getProductName()) ?></p>
                        <p class="offer-product-description"><?= escapeOfferValue($offer->getProductDescription()) ?></p>

                        <div class="offer-card-bottom">
                            <p>
                                <?php if ($type === '2x1'): ?>
                                    <del><?= number_format($regularPrice * 2, 2) ?>€</del>
                                <?php elseif ($type === 'combo' || $type === 'descuento'): ?>
                                    <del><?= number_format($regularPrice, 2) ?>€</del>
                                <?php endif; ?>
                                <strong><?= number_format($offerPrice, 2) ?>€</strong>
                            </p>
                            <form action="index.php?controller=cart&action=addOffer" method="post">
                                <input type="hidden" name="offer_id" value="<?= $offer->getId() ?>">
                                <button type="submit" class="offer-add-button">Add offer to cart</button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
</main>
