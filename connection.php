<?php
$pageTitle = 'Over ons';
$pageDescription = 'Lees meer over Rydr, onze missie, het team en hoe je contact met ons kunt opnemen.';
$bodyClass = 'page-about';

require "includes/header.php";
?>
<main id="main-content">
    <img src="/assets/images/banner.webp" alt="Banner van Rydr" width="1200">
    <h1>Over Rydr.</h1>
    <div class="grid">
        <div class="row">
            <p>Ons hoofdkantoor bevindt zich in het bruisende hart van Rotterdam, direct naast het Centraal Station. Hier combineren we technologie, design en klantgerichtheid onder één dak.</p>
            <p>In een modern pand met uitzicht op de skyline werken we elke dag aan de mobiliteit van morgen. Loop je een keer binnen? De koffie staat klaar.</p>
        </div>
        <div class="row">
            <img src="assets/images/work-place.webp" alt="Werkplek van het Rydr team" width="400">
        </div>
    </div>
    <section class="missie" id="missie">
        <div class="missie-intro">
            <h2>Onze missie en waarden</h2>
            <p>Bij Rydr. geloven we in een toekomst waarin mobiliteit naadloos, duurzaam en toegankelijk is voor iedereen. Onze missie is om de manier waarop mensen zich verplaatsen te transformeren door innovatieve technologieën en een klantgerichte aanpak te combineren.</p>
        </div>
        <div class="missie-grid">
            <article class="missie-card">
                <span class="missie-icon" aria-hidden="true">+</span>
                <h3>Vooruitgang</h3>
                <p>We versnellen duurzame mobiliteit met slimme oplossingen die elke rit eenvoudiger en beter maken.</p>
            </article>
            <article class="missie-card">
                <span class="missie-icon" aria-hidden="true">+</span>
                <h3>Duurzaamheid</h3>
                <p>We verminderen de ecologische voetafdruk door schonere routes, deelmobiliteit en groene keuzes te stimuleren.</p>
            </article>
            <article class="missie-card">
                <span class="missie-icon" aria-hidden="true">+</span>
                <h3>Toegankelijkheid</h3>
                <p>Iedereen verdient een betrouwbare rit. Daarom maken we onze service eerlijk, eenvoudig en bereikbaar.</p>
            </article>
        </div>
    </section>
    <section class="team">
        <h2>Ons team</h2>
        <p>Een compact team van experts die mobiliteit eenvoudiger, duurzamer en klantvriendelijker maken.</p>
        <div class="grid team-cards">
            <article class="team-card">
                <img src="assets/images/team/brian-mensah.webp" alt="Brian Mensah" width="200">
                <div class="card-content">
                    <h3>Brian Mensah</h3>
                    <p class="role">CEO & Co-founder</p>
                    <p>Leidt Rydr. met een focus op innovatie en duurzame mobiliteit.</p>
                </div>
            </article>
            <article class="team-card">
                <img src="assets/images/team/lotte-de-graaf.webp" alt="Lotte De Graaf" width="200">
                <div class="card-content">
                    <h3>Lotte De Graaf</h3>
                    <p class="role">CTO & Co-founder</p>
                    <p>Ontwerpt onze technologie en zorgt dat alles technisch naadloos werkt.</p>
                </div>
            </article>
            <article class="team-card">
                <img src="assets/images/team/jasper-van-den-brink.webp" alt="Jasper van den Brink" width="200">
                <div class="card-content">
                    <h3>Jasper van den Brink</h3>
                    <p class="role">COO & Co-founder</p>
                    <p>Verzekert een soepele operatie en uitstekende service voor elke rit.</p>
                </div>
            </article>
            <article class="team-card">
                <img src="assets/images/team/youssef-amrani.webp" alt="Youssef Amrani" width="200">
                <div class="card-content">
                    <h3>Youssef Amrani</h3>
                    <p class="role">CMO</p>
                    <p>Bouwt het merk en zorgt dat onze klanten gemakkelijk betrokken raken.</p>
                </div>
            </article>
        </div>
    </section>
    <section class="contactgegevens" id="contact">
        <h2>Contactgegevens</h2>
        <p>Heb je vragen, feedback of wil je gewoon in contact komen? We horen graag van je. Je kunt ons bereiken via de volgende kanalen:</p>
        <ul>
            <li><strong>E-mail:</strong> <a href="mailto:info@rydr.nl">info@rydr.nl</a></li>
            <li><strong>Telefoon:</strong> <a href="tel:+31881234567">088 123 45 67</a></li>
            <li><strong>Adres:</strong> Rijekastraat 123, 3011 AB Rotterdam</li>
        </ul>
    </section>
</main>
<?php require "includes/footer.php" ?>
