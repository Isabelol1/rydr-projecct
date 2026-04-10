<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$siteName = 'Rydr';
$defaultDescription = 'Huur snel en eenvoudig een auto bij Rydr. Ontdek personenauto\'s en bedrijfswagens voor een scherpe dagprijs.';
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$normalizedPath = rtrim($requestPath, '/');
$normalizedPath = $normalizedPath === '' ? '/' : $normalizedPath;
$pageTitle = isset($pageTitle) && $pageTitle !== '' ? $pageTitle . ' | ' . $siteName : $siteName . ' | Auto huren in Nederland';
$pageDescription = $pageDescription ?? $defaultDescription;
$pageRobots = $pageRobots ?? 'index,follow';
$canonicalUrl = $pageCanonical ?? ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $normalizedPath);
$bodyClass = isset($bodyClass) && $bodyClass !== '' ? trim($bodyClass) : '';
$currentYear = date('Y');
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="robots" content="<?= htmlspecialchars($pageRobots, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <meta property="og:locale" content="nl_NL">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
    <script type="application/ld+json">
        <?= json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $siteName,
            'url' => $canonicalUrl,
            'description' => $pageDescription,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Rijekastraat 123',
                'addressLocality' => 'Rotterdam',
                'postalCode' => '3011 AB',
                'addressCountry' => 'NL',
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'customer support',
                'telephone' => '+31 88 123 45 67',
                'email' => 'info@rydr.nl',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
    </script>
</head>
<body class="<?= htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') ?>">
<a class="skip-link" href="#main-content">Direct naar inhoud</a>
<header class="site-header">
    <div class="topbar">
        <div class="logo">
            <a href="/" aria-label="Ga naar de homepage van Rydr">
                Rydr.
            </a>
        </div>
        <form action="/ons-aanbod" method="get" class="site-search" role="search">
            <label class="visually-hidden" for="siteSearch">Zoek een auto</label>
            <input type="search" name="q" id="siteSearch" placeholder="Welke auto wilt u huren?" autocomplete="off" aria-describedby="siteSearchHelp" aria-controls="searchSuggestions">
            <span id="siteSearchHelp" class="visually-hidden">Typ om suggesties te bekijken uit ons aanbod.</span>
            <img src="assets/images/icons/search-normal.svg" alt="" class="search-icon">
            <div class="search-suggestions hidden" id="searchSuggestions" aria-live="polite" role="listbox"></div>
        </form>
        <nav aria-label="Hoofdnavigatie">
            <ul>
                <li><a href="/"<?= $normalizedPath === '/' ? ' aria-current="page"' : '' ?>>Home</a></li>
                <li><a href="/ons-aanbod"<?= $normalizedPath === '/ons-aanbod' ? ' aria-current="page"' : '' ?>>Ons aanbod</a></li>
                <li><a href="/over-ons"<?= $normalizedPath === '/over-ons' ? ' aria-current="page"' : '' ?>>Hulp nodig?</a></li>
            </ul>
        </nav>
        <div class="menu">
            <?php if (isset($_SESSION['idAccount'])) { ?>
            <div class="account">
                <button type="button" class="account-toggle" aria-expanded="false" aria-controls="accountDropdown">
                    <img src="assets/images/Profil.webp" alt="Accountmenu openen">
                </button>
                <div class="account-dropdown" id="accountDropdown">
                    <ul>
                        <li><img src="assets/images/icons/setting.svg" alt=""><a href="/account">Naar account</a></li>
                        <li><img src="assets/images/icons/logout.svg" alt=""><a href="/logout">Uitloggen</a></li>
                    </ul>
                </div>
            </div>
            <?php } else { ?>
                <a href="/login-form" class="button-primary button-trigger-modal">Start met huren</a>
            <?php } ?>

        </div>
    </div>
</header>
<div class="content">