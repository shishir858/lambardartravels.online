<?php
$pageTitle    = 'Agra Taxi & Sightseeing Services | Lambardar Travels';
$pageDesc     = 'Reliable Agra taxi service for Taj Mahal tour, Agra Fort visits, and Mathura-Agra same day trips.';
$pageKeywords = 'agra taxi service, taj mahal tour cab, mathura to agra taxi, lambardar travels';
$canonicalUrl = 'https://lambardartravels.online/agra.php';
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

<section class="page-banner" style="background-image: linear-gradient(135deg, rgba(3, 173, 238, 0.64) 0%, rgba(236, 33, 40, 0.58) 100%), url('assets/images/bus-banner.jpg');">
    <div class="container">
        <div class="page-banner-content">
            <h1>Agra Tour Services</h1>
            <p class="page-banner-sub">Planned day trips and sightseeing transport for iconic Agra destinations</p>
            <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                <a href="index.php">Home</a>
                <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                <span class="breadcrumb-current">Agra</span>
            </nav>
        </div>
    </div>
</section>

<section class="cities-section">
    <div class="container">
        <h2 class="section-title">Agra Sightseeing Routes</h2>
        <p class="section-subtitle">Comfortable cab services for monuments and family tours</p>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6"><div class="image-card"><div class="image-card-media"><img src="assets/images/tempo-traveller-banner.jpg" alt="Taj Mahal"></div><div class="image-card-content"><h3>Taj Mahal</h3><p>On-time transfer and wait-and-return service.</p></div></div></div>
            <div class="col-lg-4 col-md-6"><div class="image-card"><div class="image-card-media"><img src="assets/images/bus-banner.jpg" alt="Agra Fort"></div><div class="image-card-content"><h3>Agra Fort</h3><p>Easy travel planning with stop-based itinerary support.</p></div></div></div>
            <div class="col-lg-4 col-md-6"><div class="image-card"><div class="image-card-media"><img src="assets/images/car-banner.jpg" alt="Fatehpur Sikri"></div><div class="image-card-content"><h3>Fatehpur Sikri</h3><p>Intercity comfort rides with experienced drivers.</p></div></div></div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>





