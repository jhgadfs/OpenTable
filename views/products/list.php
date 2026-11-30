<?php

$counter = count($products);
$selectedCategory = $categoryId ?? null;
$jsCategory = json_encode($selectedCategory);

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$categoryQuery = $selectedCategory !== null ? '&categoria_id=' . $selectedCategory : '';
?>
<main>
<script src="public/js/categoryMemory.js" defer></script>
        <section class="intro">
            <p>Explore your menu</p>
            <h1>Something for every appetite</h1>
            <span>From comforting classics to flavours from around the world.</span>
        </section>

        <div class="categories">
            <a href="index.php?controller=product&action=index&page=1" class="category-button <?= $selectedCategory === null ? 'active' : '' ?>" value="null">All dishes</a>
            <a href="index.php?controller=product&action=index&page=1&categoria_id=1" class="category-button <?= $selectedCategory === 1 ? 'active' : '' ?>" value="1">Starters</a>
            <a href="index.php?controller=product&action=index&page=1&categoria_id=2" class="category-button <?= $selectedCategory === 2 ? 'active' : '' ?>" value="2">Main courses</a>
            <a href="index.php?controller=product&action=index&page=1&categoria_id=3" class="category-button <?= $selectedCategory === 3 ? 'active' : '' ?>" value="3">Desserts</a>
            <a href="index.php?controller=product&action=index&page=1&categoria_id=4" class="category-button <?= $selectedCategory === 4 ? 'active' : '' ?>" value="4">Drinks</a>
            <a href="index.php?controller=product&action=index&page=1&categoria_id=5" class="category-button <?= $selectedCategory === 5 ? 'active' : '' ?>" value="5">Drinks</a>
        </div>

        <section class="products-grid">
            <?php foreach ($products as $product):
                $imgName = $product->getName() . '.webp';
                $imgLink = 'public/img/productos/productosWebp/' . rawurlencode($imgName);
                $imgLocation = __DIR__ . '/../../public/img/productos/productosWebp/' . $imgName;
            ?>
                <article class="product-card">
                    <?php if (file_exists($imgLocation)): ?>
                        <img src="<?= $imgLink ?>" alt="<?= escape($product->getName()) ?>">
                    <?php else: ?>
                        <div class="image-placeholder">Image coming soon</div>
                    <?php endif; ?>
                    <p class="category-name"><?= escape($product->getCategory()) ?></p>
                    <h2><?= escape($product->getName()) ?></h2>
                    <p><?= escape($product->getDescription()) ?></p>
                    <div class="product-bottom">
                        <strong><?= number_format($product->getPrice(), 2) ?>€</strong>
                        <a href="index.php?controller=product&action=show&id=<?= $product->getId() ?>" class="cart-button">Add to cart</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>

        <?php if ($counter === 0): ?>
            <div class="more"><p>No products found in this category.</p></div>
            <div class="more"><?php if ($page > 1): ?>
                    <a href="index.php?controller=product&action=index&page=<?= $page - 1 ?><?= $categoryQuery ?>" class="cart-button">Previous page</a>
            <?php endif; ?></div>
        <?php else: ?>
            <div class="more">
                <?php if ($page > 1): ?>
                    <a href="index.php?controller=product&action=index&page=<?= $page - 1 ?><?= $categoryQuery ?>" class="cart-button">Previous page</a>
                <?php endif; ?>
                <?php if ($counter === $productsPerPage): ?>
                    <a href="index.php?controller=product&action=index&page=<?= $page + 1 ?><?= $categoryQuery ?>" class="cart-button">Next page</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
</main>
