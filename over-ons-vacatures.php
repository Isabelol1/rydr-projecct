<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$pageTitle = 'Inloggen';
$pageDescription = 'Log in op je Rydr account om je gegevens en reserveringen te beheren.';
$pageRobots = 'noindex,nofollow';

$success_message = $_SESSION["success"] ?? null;
$error_message = $_SESSION["message"] ?? null;
$email_value = $_SESSION["email"] ?? "";

unset($_SESSION["success"], $_SESSION["message"], $_SESSION["email"]);
require "includes/header.php";
?>
<main id="main-content">
    <form action="/login-handler" class="account-form" method="post">
        <h1>Log in</h1>
        <?php if ($success_message) { ?>
            <div class="succes-message" role="status"><?= htmlspecialchars($success_message, ENT_QUOTES, "UTF-8") ?></div>
        <?php } ?>
        <?php if ($error_message) { ?>
            <div class="message" role="alert"><?= htmlspecialchars($error_message, ENT_QUOTES, "UTF-8") ?></div>
        <?php } ?>
        <label for="email">Uw e-mail</label>
        <input type="email" name="email" id="email" placeholder="johndoe@gmail.com" value="<?= htmlspecialchars($email_value, ENT_QUOTES, "UTF-8") ?>" required autofocus>
        <label for="password">Uw wachtwoord</label>
        <input type="password" name="password" id="password" placeholder="Uw wachtwoord" required>
        <input type="submit" value="Log in" class="button-primary">
    </form>
</main>

<?php require "includes/footer.php" ?>