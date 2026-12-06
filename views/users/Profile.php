<?php
function escapeProfileValue(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<link rel="stylesheet" href="public/css/profile.css">

<main class="profile-page">
    <header class="profile-heading">
        <p>Your account</p>
        <h1>Profile</h1>
    </header>

    <section class="profile-card" aria-labelledby="profile-details-heading">
        <div class="profile-section-heading">
            <div>
                <p class="profile-eyebrow">Personal details</p>
                <h2 id="profile-details-heading"><?= escapeProfileValue($user->getName()) ?></h2>
            </div>
        </div>

        <?php if (!empty($profileMessage)): ?>
            <p class="profile-message" role="status"><?= escapeProfileValue($profileMessage) ?></p>
        <?php endif; ?>
        <form class="profile-edit-form" action="index.php?controller=user&action=updateProfile" method="post">
            <label>Name <input type="text" name="name" value="<?= escapeProfileValue($user->getName()) ?>" maxlength="100" required></label>
            <label>Email <input type="email" name="email" value="<?= escapeProfileValue($user->getEmail()) ?>" maxlength="150" required></label>
            <label>Phone <input type="tel" name="phone" value="<?= escapeProfileValue($user->getPhone()) ?>" maxlength="20"></label>
            <label>Address <input type="text" name="address" value="<?= escapeProfileValue($user->getAddress()) ?>" maxlength="255"></label>
            <label>Birth date <input type="date" name="birth_date" value="<?= escapeProfileValue($user->getBirthDate()) ?>"></label>
            <p class="profile-member-since">Member since: <?= escapeProfileValue($user->getRegisterDate()) ?></p>
            <button type="submit" class="profile-save-button">Save profile</button>
        </form>
    </section>

    <section class="profile-history" aria-labelledby="order-history-heading">
        <div class="profile-history-heading">
            <div>
                <p class="profile-eyebrow">Your past purchases</p>
                <h2 id="order-history-heading">Order history</h2>
            </div>
            <span><?= count($orders) ?> <?= count($orders) === 1 ? 'order' : 'orders' ?></span>
        </div>

        <?php if (empty($orders)): ?>
            <div class="profile-empty">
                <h3>No orders yet</h3>
                <p>Your completed orders will appear here.</p>
                <a href="index.php?controller=product&action=index" class="profile-menu-link">Explore the menu</a>
            </div>
        <?php else: ?>
            <div class="profile-order-list">
                <?php foreach ($orders as $order): ?>
                    <article class="profile-order-card">
                        <header class="profile-order-header">
                            <div>
                                <p class="profile-order-number">Order #<?= (int) $order['id'] ?></p>
                                <p class="profile-order-date"><?= escapeProfileValue(date('d/m/Y H:i', strtotime($order['fecha_pedido']))) ?></p>
                            </div>
                            <span class="profile-order-status"><?= escapeProfileValue(ucfirst($order['estado'])) ?></span>
                        </header>

                        <div class="profile-order-items">
                            <?php foreach ($order['details'] as $detail): ?>
                                <div class="profile-order-item">
                                    <div class="profile-order-item-name">
                                        <strong><?= escapeProfileValue($detail['nombre_producto']) ?></strong>
                                        <span>Quantity: <?= (int) $detail['cantidad'] ?></span>

                                        <?php if (!empty($detail['ingredients'])): ?>
                                            <ul>
                                                <?php foreach ($detail['ingredients'] as $ingredient): ?>
                                                    <li>
                                                        <?= escapeProfileValue($ingredient['nombre_ingrediente']) ?>
                                                        <?php if ($ingredient['accion'] === 'añadido'): ?>
                                                            (+<?= number_format((float) $ingredient['precio_extra'], 2) ?>€)
                                                        <?php else: ?>
                                                            (<?= escapeProfileValue($ingredient['accion']) ?>)
                                                        <?php endif; ?>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>
                                    </div>
                                    <strong><?= number_format((float) $detail['subtotal'], 2) ?>€</strong>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <footer class="profile-order-footer">
                            <span>Payment: <?= escapeProfileValue($order['estado_pago']) ?></span>
                            <strong>Total: <?= number_format((float) $order['total'], 2) ?>€</strong>
                        </footer>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>
