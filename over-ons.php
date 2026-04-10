<?php
require_once "database/connection.php";

$pageTitle = 'Ons aanbod';
$pageDescription = 'Bekijk het complete aanbod huurauto\'s van Rydr en filter op type, prijs per dag en motorinhoud.';
$bodyClass = 'page-offer';

$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';
$priceRange = isset($_GET['price_range']) ? trim($_GET['price_range']) : '';
$engineRange = isset($_GET['engine_range']) ? trim($_GET['engine_range']) : '';
$type = isset($_GET['type']) ? trim($_GET['type']) : '';

$typesStmt = $conn->query("SELECT DISTINCT Type FROM `auto's` ORDER BY Type");
$types = $typesStmt->fetchAll(PDO::FETCH_COLUMN);

$conditions = [];
$params = [];

if ($searchQuery !== '') {
    $conditions[] = "Naam LIKE ?";
    $params[] = "%" . $searchQuery . "%";
}

if ($type !== '' && $type !== 'all') {
    $conditions[] = "Type = ?";
    $params[] = $type;
}

$priceRanges = [
    '0-50' => [0, 50],
    '50-100' => [50, 100],
    '100-150' => [100, 150],
    '150+' => [150, null],
];

if ($priceRange !== '' && isset($priceRanges[$priceRange])) {
    [$min, $max] = $priceRanges[$priceRange];
    $conditions[] = "`Prijs/dag` >= ?";
    $params[] = (float)$min;
    if ($max !== null) {
        $conditions[] = "`Prijs/dag` <= ?";
        $params[] = (float)$max;
    }
}

$engineRanges = [
    '0-1.5' => [0, 1.5],
    '1.6-2.0' => [1.6, 2.0],
    '2.1-3.0' => [2.1, 3.0],
    '3.1+' => [3.1, null],
];

if ($engineRange !== '' && isset($engineRanges[$engineRange])) {
    [$min, $max] = $engineRanges[$engineRange];
    $conditions[] = "`Engine (liter)` >= ?";
    $params[] = (float)$min;
    if ($max !== null) {
        $conditions[] = "`Engine (liter)` <= ?";
        $params[] = (float)$max;
    }
}

$sql = "SELECT idauto, Naam, Type, Transmission, Capacity, `Engine (liter)`, `Prijs/dag` FROM `auto's`";
if ($conditions) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY idauto";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);

function getCarImage($carId, $carName) {
    $imageIndex = ($carId - 1) % 12;
    return "assets/images/products/car%20(" . $imageIndex . ").svg";
}

function getTransmissionDisplay($transmission) {
    return $transmission === "Manual" ? "Schakel" : "Automaat";
}

require "includes/header.php";
?>
<main id="main-content">
    <div class="offer-header">
        <h1>Ons aanbod</h1>
        <button class="filter-toggle" type="button" aria-expanded="true" aria-controls="filtersPanel">
            <span class="filter-icon">
                <span></span>
                <span></span>
                <span></span>
            </span>
            Filters
        </button>
    </div>
    <div class="offer-layout">
        <aside class="filters-panel" id="filtersPanel">
            <form class="filters" method="get" action="/ons-aanbod">
                <div class="filters-title">Filters</div>
                <?php if ($searchQuery !== '') : ?>
                    <input type="hidden" name="q" value="<?= htmlspecialchars($searchQuery) ?>">
                <?php endif; ?>
                <div class="filter-section">
                    <div class="filter-heading">Categorie</div>
                    <div class="filter-list">
                        <label class="filter-item">
                            <input type="radio" name="type" value="all" <?= $type === '' || $type === 'all' ? "checked" : "" ?>>
                            <span>Alle categorieën</span>
                        </label>
                        <?php foreach ($types as $carType) : ?>
                            <label class="filter-item">
                                <input type="radio" name="type" value="<?= htmlspecialchars($carType) ?>" <?= $type === $carType ? "checked" : "" ?>>
                                <span><?= htmlspecialchars($carType) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="filter-section">
                    <div class="filter-heading">Prijs per dag</div>
                    <div class="filter-list">
                        <?php foreach ($priceRanges as $key => $range) : ?>
                            <label class="filter-item">
                                <input type="radio" name="price_range" value="<?= htmlspecialchars($key) ?>" <?= $priceRange === $key ? "checked" : "" ?>>
                                <span>
                                    <?php if ($range[1] === null) : ?>
                                        € <?= number_format($range[0], 0, ",", ".") ?> +
                                    <?php else : ?>
                                        € <?= number_format($range[0], 0, ",", ".") ?> - € <?= number_format($range[1], 0, ",", ".") ?>
                                    <?php endif; ?>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="filter-section">
                    <div class="filter-heading">Motorinhoud</div>
                    <div class="filter-list">
                        <?php foreach ($engineRanges as $key => $range) : ?>
                            <label class="filter-item">
                                <input type="radio" name="engine_range" value="<?= htmlspecialchars($key) ?>" <?= $engineRange === $key ? "checked" : "" ?>>
                                <span>
                                    <?php if ($range[1] === null) : ?>
                                        <?= number_format($range[0], 1, ",", ".") ?>L +
                                    <?php else : ?>
                                        <?= number_format($range[0], 1, ",", ".") ?>L - <?= number_format($range[1], 1, ",", ".") ?>L
                                    <?php endif; ?>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <button class="button-primary" type="submit">Filter</button>
                <a class="button-secondary" href="/ons-aanbod">Reset</a>
            </form>
        </aside>
        <section class="offer-results">
            <p class="results-count"><?= count($cars) ?> auto's gevonden</p>

            <?php if (!$cars) : ?>
                <div class="message">Geen auto's gevonden met deze filters.</div>
            <?php else : ?>
                <div class="cars" aria-live="polite">
                    <?php foreach ($cars as $car) : ?>
                        <article class="car-details">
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
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>
<?php require "includes/footer.php" ?>
