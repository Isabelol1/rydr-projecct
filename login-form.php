<?php
require_once "database/connection.php";

$carId = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$stmt = $conn->prepare("SELECT idauto, Naam, Type, Transmission, Capacity, `Engine (liter)`, `Prijs/dag`, `korte beschrijving` FROM `auto's` WHERE idauto = ?");
$stmt->execute([$carId]);
$car = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$car) {
    header("Location: /");
    exit;
}

$pageTitle = $car["Naam"];
$pageDescription = 'Bekijk details, specificaties en dagprijs van de ' . $car["Naam"] . ' bij Rydr.';
$bodyClass = 'page-car-detail';

function getTransmissionDisplay($transmission) {
    return $transmission === "Manual" ? "Handgeschakeld" : "Automaat";
}

function getCarImage($carId, $carName) {
    $imageIndex = ($carId - 1) % 12;
    return "assets/images/products/car%20(" . $imageIndex . ").svg";
}

require "includes/header.php";
?>

<main class="car-detail" id="main-content">
    <div class="grid">
        <div class="row">
            <section class="advertorial" aria-label="Introductie van de auto">
                <h1><?= htmlspecialchars($car["Naam"]) ?></h1>
                <p><?= htmlspecialchars($car["korte beschrijving"]) ?></p>
                <img src="<?=getCarImage($car["idauto"], $car["Naam"])?>" alt="Uitgelichte weergave van <?= htmlspecialchars($car["Naam"])?>
                <img src="assets/images/header-circle-background.svg" alt="" class="background-header-element">
            </section>
        </div>
        <article class="row white-background">
            <h2><?= htmlspecialchars($car["Naam"]) ?></h2>
            <div class="rating">
                <span class="stars stars-4" aria-label="4 van de 5 sterren"></span>
                <span>100+ beoordelingen</span>
            </div>
            <p class="car-description"><?= htmlspecialchars($car["korte beschrijving"]) ?></p>
            <div class="car-type">
                <div class="grid">
                    <div class="row"><span class="accent-color">Type auto</span><span><?= htmlspecialchars($car["Type"]) ?></span></div>
                    <div class="row"><span class="accent-color">Capaciteit</span><span><?= htmlspecialchars($car["Capacity"]) ?> personen</span></div>
                </div>
                <div class="grid">
                    <div class="row"><span class="accent-color">Transmissie</span><span><?= getTransmissionDisplay($car["Transmission"]) ?></span></div>
                    <div class="row"><span class="accent-color">Motor</span><span><?= htmlspecialchars($car["Engine (liter)"]) ?>L</span></div>
                </div>
                <div class="call-to-action">
                    <div class="row"><span class="font-weight-bold">€<?= number_format($car["Prijs/dag"], 2, ",", ".") ?></span> / dag</div>
                    <div class="row"><a href="/login-form" class="button-primary">Huur nu</a></div>
                </div>
            </div>
        </article>
    </div>
</main>

<?php require "includes/footer.php" ?>
