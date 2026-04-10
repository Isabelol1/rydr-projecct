<?php
require_once "database/connection.php";

// Fetch all cars from database
$stmt = $conn->prepare("SELECT idauto, Naam, Type, Transmission, Capacity, `Engine (liter)`, `Prijs/dag` FROM `auto's` ORDER BY idauto");
$stmt->execute();
$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);

$popularCars = array_slice($cars, 0, 4);
$recommendedCars = array_slice($cars, 4, 5);

function getCarImage($carId, $carName) {
    $imageIndex = ($carId - 1) % 12;
    return "assets/images/products/car%20(" . $imageIndex . ").svg";
}

function getTransmissionDisplay($transmission) {
    return $transmission === "Manual" ? "Schakel" : "Automaat";
}

require "includes/header.php";
?>
    <header>
        <div class="advertorials">
            <div class="advertorial">
                <h2>Het platform om een auto te huren</h2>
                <p>Snel en eenvoudig een auto huren. Natuurlijk voor een lage prijs.</p>
                <a href="/car-detail?id=12" class="button-primary">Huur nu een auto</a>
                <img src="assets/images/car-rent-header-image-1.webp" alt="">
            </div>
            <div class="advertorial">
                <h2>Wij verhuren ook bedrijfswagens</h2>
                <p>Voor een vaste lage prijs met prettig voordelen.</p>
                <a href="/car-detail?id=7" class="button-primary">Huur een bedrijfswagen</a>
                <img src="assets/images/car-rent-header-image-2.webp" alt="">

            </div>
        </div>
    </header>
    <main>
    <h2 class="section-title">Populaire auto's</h2>
    <div class="cars">
        <?php foreach ($popularCars as $i => $car) : ?>
            <div class="car-details">
                <div class="car-brand">
                    <h3><?= htmlspecialchars($car["Naam"]) ?></h3>
                    <div class="car-type">
                        <?= htmlspecialchars($car["Type"]) ?>
                    </div>
                </div>
                <img src="<?= getCarImage($car["idauto"], $car["Naam"]) ?>" alt="<?= htmlspecialchars($car["Naam"]) ?>">
                <div class="car-specification">
                    <span><img src="assets/images/icons/gas-station.svg" alt=""><?= htmlspecialchars($car["Engine (liter)"]) ?>L</span>
                    <span><img src="assets/images/icons/car.svg" alt=""><?= getTransmissionDisplay($car["Transmission"]) ?></span>
                    <span><img src="assets/images/icons/profile-2user.svg" alt=""><?= htmlspecialchars($car["Capacity"]) ?> Personen</span>
                </div>
                <div class="rent-details">
                    <span><span class="font-weight-bold">€<?= number_format($car["Prijs/dag"], 2, ",", ".") ?></span> / dag</span>
                    <a href="/car-detail?id=<?= $car["idauto"] ?>" class="button-primary">Bekijk nu</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <h2 class="section-title">Aanbevolen auto's</h2>
    <div class="cars">
        <?php foreach ($recommendedCars as $i => $car) : ?>
            <div class="car-details">
                <div class="car-brand">
                    <h3><?= htmlspecialchars($car["Naam"]) ?></h3>
                    <div class="car-type">
                        <?= htmlspecialchars($car["Type"]) ?>
                    </div>
                </div>
                <img src="<?= getCarImage($car["idauto"], $car["Naam"]) ?>" alt="<?= htmlspecialchars($car["Naam"]) ?>">
                <div class="car-specification">
                    <span><img src="assets/images/icons/gas-station.svg" alt=""><?= htmlspecialchars($car["Engine (liter)"]) ?>L</span>
                    <span><img src="assets/images/icons/car.svg" alt=""><?= getTransmissionDisplay($car["Transmission"]) ?></span>
                    <span><img src="assets/images/icons/profile-2user.svg" alt=""><?= htmlspecialchars($car["Capacity"]) ?> Personen</span>
                </div>
                <div class="rent-details">
                    <span><span class="font-weight-bold">€<?= number_format($car["Prijs/dag"], 2, ",", ".") ?></span> / dag</span>
                    <a href="/car-detail?id=<?= $car["idauto"] ?>" class="button-primary">Bekijk nu</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="show-more">
        <a class="button-primary" href="/ons-aanbod">Toon alle</a>
    </div>
    </main>

<?php require "includes/footer.php" ?>
