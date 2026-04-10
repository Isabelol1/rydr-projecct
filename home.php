<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION["idAccount"])) {
    $_SESSION["message"] = "Log eerst in om je account te bekijken.";
    header("Location: /login-form");
    exit();
}

require "database/connection.php";

$select_account = $conn->prepare(
    "SELECT idAccount, email, Role, `Auto's_idauto` FROM account WHERE idAccount = :id LIMIT 1"
);
$select_account->bindValue(":id", $_SESSION["idAccount"], PDO::PARAM_INT);
$select_account->execute();
$account = $select_account->fetch(PDO::FETCH_ASSOC);

if (!$account) {
    session_unset();
    session_destroy();
    header("Location: /login-form");
    exit();
}

$pageTitle = 'Mijn account';
$pageDescription = 'Bekijk de gegevens van je Rydr account.';
$pageRobots = 'noindex,nofollow';

require "includes/header.php";
?>
<main id="main-content">
    <form class="account-form account-overview">
        <h1>Mijn account</h1>
        <p class="account-intro">Hier ziet u de gegevens van uw account.</p>

        <label for="idAccount">Accountnummer</label>
        <input type="text" id="idAccount" value="<?= htmlspecialchars((string) $account["idAccount"], ENT_QUOTES, "UTF-8") ?>" readonly>

        <label for="email">E-mail</label>
        <input type="email" id="email" value="<?= htmlspecialchars($account["email"], ENT_QUOTES, "UTF-8") ?>" readonly>

        <label for="password">Wachtwoord</label>
        <input type="password" id="password" value="********" readonly>

        <label for="role">Rol</label>
        <input type="text" id="role" value="<?= $account["Role"] === null ? "Geen rol toegewezen" : htmlspecialchars((string) $account["Role"], ENT_QUOTES, "UTF-8") ?>" readonly>

        <label for="carId">Auto gekoppeld</label>
        <input type="text" id="carId" value="<?= htmlspecialchars((string) $account["Auto's_idauto"], ENT_QUOTES, "UTF-8") ?>" readonly>
    </form>
</main>

<?php require "includes/footer.php" ?>
