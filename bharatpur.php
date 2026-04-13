<?php
$pageTitle    = 'Bharatpur Taxi & Travel Services | Lambardar Travels';
$pageDesc     = 'Book Bharatpur local and outstation taxi services with Lambardar Travels for family tours, temple routes and bird sanctuary trips.';
$pageKeywords = 'bharatpur taxi service, bharatpur travel service, bharatpur bird sanctuary cab, lambardar travels';
$canonicalUrl = 'https://lambardartravels.online/bharatpur.php';
include 'includes/header.php';
?>

<?php
include 'includes/internal-page-configs.php';
$internalPageKey = basename(__FILE__);
if (isset($internalPageConfigs[$internalPageKey])) {
    $internalPageData = $internalPageConfigs[$internalPageKey];
    include 'includes/internal-service-template.php';
    include 'includes/footer.php';
    return;
}
?>

<section class="page-banner" style="background-image: linear-gradient(135deg, rgba(3, 173, 238, 0.64) 0%, rgba(236, 33, 40, 0.58) 100%), url('assets/images/tempo-traveller-banner.jpg');">
    <div class="container">
        <div class="page-banner-content">
            <h1>Bharatpur Travel Services</h1>
            <p class="page-banner-sub">Reliable local and regional transport for tourism and family travel</p>
            <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                <a href="index.php">Home</a>
                <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                <span class="breadcrumb-current">Bharatpur</span>
            </nav>
        </div>
    </div>
</section>

<section class="cities-section">
    <div class="container">
        <h2 class="section-title">Top Bharatpur Routes</h2>
        <p class="section-subtitle">Convenient rides for sightseeing and nearby city transfers</p>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6"><div class="image-card"><div class="image-card-media"><img src="assets/images/tempo-traveller-banner.jpg" alt="Keoladeo National Park"></div><div class="image-card-content"><h3>Keoladeo National Park</h3><p>Comfort travel for morning and evening safari slots.</p></div></div></div>
            <div class="col-lg-4 col-md-6"><div class="image-card"><div class="image-card-media"><img src="assets/images/bus-banner.jpg" alt="Lohagarh Fort"></div><div class="image-card-content"><h3>Lohagarh Fort</h3><p>Local sightseeing routes with easy booking options.</p></div></div></div>
            <div class="col-lg-4 col-md-6"><div class="image-card"><div class="image-card-media"><img src="assets/images/car-banner.jpg" alt="Bharatpur to Mathura"></div><div class="image-card-content"><h3>Bharatpur to Mathura</h3><p>Intercity drop and return services at fair rates.</p></div></div></div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>





