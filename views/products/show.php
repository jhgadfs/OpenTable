<?php
function escapeProductValue(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$imageName = $product->getName() . '.webp';
$imagePath = __DIR__ . '/../../public/img/productos/productosWebp/' . $imageName;
$imageUrl = 'public/img/productos/productosWebp/' . rawurlencode($imageName);
?>
<script src="public/js/chprice.js" defer></script>

<main class="product-detail">
        <a href="index.php?controller=product&action=index">← Back to menu</a>

        <section class="product-detail-layout">
            <div class="product-detail-image">
                <?php if (file_exists($imagePath)): ?>
                    <img src="<?= $imageUrl ?>" alt="<?= escapeProductValue($product->getName()) ?>">
                <?php else: ?>
                    <div class="image-placeholder">Image coming soon</div>
                <?php endif; ?>
            </div>

            <div class="product-detail-info">
                <p class="category-name"><?= escapeProductValue($product->getCategory()) ?></p>
                <h1><?= escapeProductValue($product->getName()) ?></h1>
                <p class="product-price" id="price"><?= number_format($product->getPrice(), 2) ?>€</p>
                <p><?= escapeProductValue($product->getDescription()) ?></p>

                <form action="index.php?controller=cart&action=add" method="post">
                    <input type="hidden" name="product_id" value="<?= $product->getId() ?>">

                    <fieldset>
                        <legend>Choose your ingredients</legend>
                        <?php foreach ($ingredients as $ingredient): ?>
                            <div class="ingredient-option">
                                <input type="checkbox" id="ingredient_<?= $ingredient->getId() ?>" name="ingredient_ids[]" value="<?= $ingredient->getId() ?>" data-price="<?= $ingredient->getPrice() ?>">
                                <label for="ingredient_<?= $ingredient->getId() ?>"><?= escapeProductValue($ingredient->getPrice()) ?> €</label>
                                <label for="ingredient_<?= $ingredient->getId() ?>"><?= escapeProductValue($ingredient->getName()) ?></label>
                            </div>
                        <?php endforeach; ?>
                    </fieldset>

                    <label for="quantity">Quantity</label>
                    <input type="number" id="quantity" name="quantity" min="1" value="1">

                    <button type="submit" class="cart-button">Add to cart</button>
                </form>
            </div>
        </section>
        <br>
        <h2>Other dishes you might like</h2>
        <br>
        <section class="products-gridv2">
            <?php foreach ($products as $productss):
                $imgName = $productss->getName() . '.webp';
                $imgLink = 'public/img/productos/productosWebp/' . rawurlencode($imgName);
                $imgLocation = __DIR__ . '/../../public/img/productos/productosWebp/' . $imgName;
            ?>
                <article class="product-card">
                    <?php if (file_exists($imgLocation)): ?>
                        <img src="<?= $imgLink ?>" alt="<?= escapeProductValue($productss->getName()) ?>.webp">
                    <?php else: ?>
                        <div class="image-placeholder">Image coming soon</div>
                    <?php endif; ?>
                    <p class="category-name"><?= escapeProductValue($productss->getCategory()) ?></p>
                    <h2><?= escapeProductValue($productss->getName()) ?></h2>
                    <p><?= escapeProductValue($productss->getDescription()) ?></p>
                    <div class="product-bottom">
                        <strong><?= number_format($productss->getPrice(), 2) ?>€</strong>
                        <a href="index.php?controller=product&action=show&id=<?= $productss->getId() ?>" class="cart-button">Add to cart</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>

</main>
