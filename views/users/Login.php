<?php
function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<main class="auth-page">
    <section class="auth-card">
        <div class="auth-heading">
            <p class="auth-eyebrow">Welcome back</p>
            <h1>Log in to OpenTable</h1>
            <p>Sign in to manage your orders and continue exploring our menu.</p>
        </div>

        <form class="auth-form" action="index.php?controller=user&action=auth" method="post">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" placeholder="you@example.com" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>

            <div class="auth-form-row">
                <label class="remember-me">
                    <input type="checkbox" name="remember">
                    Remember me
                </label>
                <a href="#">Forgot password?</a>
            </div>

            <button type="submit" class="auth-submit">Log in</button>
        </form>
        <?php if (isset($errmsg) && $errmsg !== ''): ?>
            <p class="registerError"><?= escape($errmsg) ?></p>
        <?php endif; ?>
        <p class="auth-switch">
            Don't have an account?
            <a href="index.php?controller=user&action=register">Create one</a>
        </p>
    </section>
</main>
