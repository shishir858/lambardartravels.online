<?php
$pageTitle    = 'Mathura Tour & Taxi Services | Lambardar Travels';
$pageDesc     = 'Explore Mathura with Lambardar Travels. Local sightseeing, temple tours, and outstation taxi services with experienced drivers.';
$pageKeywords = 'mathura taxi service, mathura sightseeing, mathura tour package, lambardar travels mathura';
$canonicalUrl = 'https://lambardartravels.online/mathura.php';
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

<section class="page-banner" style="background-image: linear-gradient(135deg, rgba(3, 173, 238, 0.64) 0%, rgba(236, 33, 40, 0.58) 100%), url('assets/images/car-banner.jpg');">
    <div class="container">
        <div class="page-banner-content">
            <h1>Mathura Travel Services</h1>
            <p class="page-banner-sub">Trusted local transport and pilgrimage support in the holy city of Mathura</p>
            <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                <a href="index.php">Home</a>
                <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                <span class="breadcrumb-current">Mathura</span>
            </nav>
        </div>
    </div>
</section>

<section class="cities-section">
    <div class="container">
        <h2 class="section-title">Popular Mathura Routes</h2>
        <p class="section-subtitle">Comfortable rides for temples, ghats and nearby attractions</p>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6"><div class="image-card"><div class="image-card-media"><img src="assets/images/car-banner.jpg" alt="Krishna Janmabhoomi"></div><div class="image-card-content"><h3>Krishna Janmabhoomi</h3><p>Direct pickup and drop for darshan visits.</p></div></div></div>
            <div class="col-lg-4 col-md-6"><div class="image-card"><div class="image-card-media"><img src="assets/images/tempo-traveller-banner.jpg" alt="Vishram Ghat"></div><div class="image-card-content"><h3>Vishram Ghat</h3><p>Easy local commute and family-friendly schedules.</p></div></div></div>
            <div class="col-lg-4 col-md-6"><div class="image-card"><div class="image-card-media"><img src="assets/images/bus-banner.jpg" alt="Govardhan"></div><div class="image-card-content"><h3>Govardhan</h3><p>Round-trip plans for parikrama and group pilgrimages.</p></div></div></div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>





