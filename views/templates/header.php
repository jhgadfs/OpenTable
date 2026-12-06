<header class="site-header">
    <img src="public/img/imgWebp/logo_lighttheme.svg" alt="OpenTable Logo" class="logoimg">
    <nav>
        <a href="index.php?controller=home&action=index">Home</a>
        <a href="index.php?controller=product&action=index">Our menu</a>
        <a href="index.php?controller=offer&action=index">Offers</a>
        <a href="index.php?controller=home&action=index#story">Our story</a>
    </nav>
    <div class="header-actions">
        <a href="index.php?controller=admin&action=index" class="cart-button">Admin pannel</a>
        <?php if (!empty($_SESSION['user_id'])): ?>
            <a href="index.php?controller=user&action=profile" class="profile-button">Profile</a>
            <form action="index.php?controller=user&action=logout" method="post" class="logout-form">
                <button type="submit" class="profile-button logout-button">Log out</button>
            </form>

        <?php else: ?>
            <a href="index.php?controller=user&action=login" class="profile-button">Log in/Sign up</a>
        <?php endif; ?>
        <a href="index.php?controller=cart&action=index" class="cart-button">
        <img src="public/img/imgWebp/Shopping-cart.webp" alt="Shopping cart" class="cartimg">
        </a>
    </div>
</header>
