<?php
function escapeHome(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<main class="home-page container-xl px-3 px-lg-4">
    <section class="home-hero row g-0 align-items-center">
        <div class="home-hero-copy col-12 col-md-6">
            <p class="home-eyebrow">Welcome to OpenTable</p>
            <h1>Good food.<br>Good moments.</h1>
            <p>Freshly prepared dishes inspired by flavours from around the world.</p>
            <a class="home-button" href="index.php?controller=product&action=index">Explore our menu</a>
        </div>
        <div class="home-hero-visual col-12 col-md-6">
            <img src="public/img/productos/productosWebp/Herb%20roasted%20chicken.webp" alt="Herb roasted chicken served with vegetables">
        </div>
    </section>

    <section class="home-story row align-items-center g-4 g-lg-5" id="story">
        <div class="home-story-image col-12 col-md-6">
            <img src="public/img/productos/productosWebp/Mediterranean%20salad.webp" alt="Fresh Mediterranean salad">
        </div>
        <div class="home-story-copy col-12 col-md-6">
            <p class="home-eyebrow">Our story</p>
            <h2>A table for everyone</h2>
            <p>We bring comforting classics and new flavours together, using simple ingredients to make food worth sharing.</p>
            <a class="home-text-link" href="index.php?controller=product&action=index">Meet the menu <span aria-hidden="true">→</span></a>
        </div>
    </section>

    <section class="home-featured">
        <div class="home-section-heading">
            <div>
                <p class="home-eyebrow">From our kitchen</p>
                <h2>Customer favourites</h2>
            </div>
            <a class="home-text-link" href="index.php?controller=product&action=index">View all dishes <span aria-hidden="true">→</span></a>
        </div>

        <?php if (!empty($featuredProducts)): ?>
            <div class="home-featured-grid row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
                <?php foreach ($featuredProducts as $product):
                    $imageName = $product->getName() . '.webp';
                    $imagePath = __DIR__ . '/../../public/img/productos/productosWebp/' . $imageName;
                    $imageUrl = 'public/img/productos/productosWebp/' . rawurlencode($imageName);
                ?>
                    <article class="col">
                        <div class="home-dish-card">
                            <a href="index.php?controller=product&action=show&id=<?= $product->getId() ?>">
                                <?php if (file_exists($imagePath)): ?>
                                    <img src="<?= $imageUrl ?>" alt="<?= escapeHome($product->getName()) ?>">
                                <?php else: ?>
                                    <div class="home-image-placeholder">Image coming soon</div>
                                <?php endif; ?>
                                <div class="home-dish-copy">
                                    <h3><?= escapeHome($product->getName()) ?></h3>
                                    <p><?= escapeHome($product->getDescription()) ?></p>
                                    <strong><?= number_format($product->getPrice(), 2) ?>€</strong>
                                </div>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="home-empty">Our dishes will be here soon.</p>
        <?php endif; ?>
    </section>

    <section class="home-offers d-flex flex-column flex-md-row align-items-md-center justify-content-between">
        <div>
            <p class="home-eyebrow">A little something extra</p>
            <h2>Good food, better deals.</h2>
            <p>Take a look at our current offers and find something new to enjoy.</p>
        </div>
        <a class="home-button home-button-light" href="index.php?controller=offer&action=index">See current offers</a>
    </section>
</main>
