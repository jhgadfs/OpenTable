<?php
function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>

<script src="public/js/logreg.js" defer></script>

<main class="auth-page">
    <section class="auth-card auth-card-wide">
        <div class="auth-heading">
            <p class="auth-eyebrow">Join our table</p>
            <h1>Create your account</h1>
            <p>Save your details and make ordering your favourite dishes easier.</p>
        </div>

        <form class="auth-form register-form" action="index.php?controller=user&action=create" method="post">
            <div class="auth-input-grid">
                <div>
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div>
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div>
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone">
                </div>
                <div>
                    <label for="birth_date">Date of birth</label>
                    <input type="date" id="birthDate" name="birthDate" >
                </div>
            </div>

            <label for="address">Address</label>
            <input type="text" id="address" name="address">

            <div class="auth-input-grid">
                <div>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required minlength="8">
                </div>
                <div>
                    <label for="password_confirmation">Confirm password</label>
                    <input type="password" id="passwordConfirmation" name="passwordConfirmation" required>
                </div>
            </div>

            <button type="submit" class="auth-submit">Create account</button>
        </form>
        <p style="color: red; font-size: 20px;" class="registerError">
            <?php if (!empty($errmsgs)) 
            {
                foreach ($errmsgs as $err) {
                    echo escape($err) . "<br>";
                }
            } ?>
        </p>
        <p class="auth-switch">
            Already have an account?
            <a href="index.php?controller=user&action=login">Log in</a>
        </p>
    </section>
</main>
