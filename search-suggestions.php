<?php
session_start();
require "database/connection.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: /register-form");
    exit();
}

$email = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
$password = $_POST["password"] ?? "";
$confirm_password = $_POST["confirm-password"] ?? "";

$_SESSION["email"] = htmlspecialchars($email, ENT_QUOTES, "UTF-8");

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION["message"] = "Voer een geldig e-mailadres in.";
    header("Location: /register-form");
    exit();
}

if ($password !== $confirm_password) {
    $_SESSION["message"] = "Wachtwoorden komen niet overeen.";
    header("Location: /register-form");
    exit();
}

$check_account = $conn->prepare("SELECT idAccount FROM account WHERE email = :email LIMIT 1");
$check_account->bindParam(":email", $email);
$check_account->execute();

if ($check_account->fetch(PDO::FETCH_ASSOC)) {
    $_SESSION["message"] = "Dit e-mailadres is al in gebruik.";
    header("Location: /register-form");
    exit();
}

$options = ["cost" => 12];
$encrypted_password = password_hash($password, PASSWORD_DEFAULT, $options);

$create_account = $conn->prepare(
    "INSERT INTO account (email, password, Role, `Auto's_idauto`) VALUES (:email, :password, :role, :car_id)"
);

$default_role = null;
$default_car_id = 0;

$create_account->bindParam(":email", $email);
$create_account->bindParam(":password", $encrypted_password);
$create_account->bindParam(":role", $default_role, PDO::PARAM_NULL);
$create_account->bindParam(":car_id", $default_car_id, PDO::PARAM_INT);
$create_account->execute();

unset($_SESSION["email"]);
$_SESSION["success"] = "Registratie is gelukt. Log nu in met je nieuwe account.";
header("Location: /login-form");
exit();
