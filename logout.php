<?php
session_start();
require_once "database/connection.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: /login-form");
    exit();
}

$email = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
$password = $_POST["password"] ?? "";

$_SESSION["email"] = htmlspecialchars($email, ENT_QUOTES, "UTF-8");

$select_user = $conn->prepare("SELECT * FROM account WHERE email = :email LIMIT 1");
$select_user->bindParam(":email", $email);
$select_user->execute();
$user = $select_user->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($password, $user["password"])) {
    $_SESSION["message"] = "De combinatie van e-mail en wachtwoord is onjuist.";
    header("Location: /login-form");
    exit();
}

$_SESSION["idAccount"] = (int) $user["idAccount"];
$_SESSION["email"] = $user["email"];
$_SESSION["role"] = $user["Role"];
$_SESSION["car_id"] = (int) $user["Auto's_idauto"];

header("Location: /account");
exit();
