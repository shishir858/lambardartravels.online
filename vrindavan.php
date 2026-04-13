<?php
$pageTitle    = 'Vrindavan Tour & Taxi Services | Lambardar Travels';
$pageDesc     = 'Book local Vrindavan taxi and tour services for Banke Bihari Temple, ISKCON and all major spiritual routes.';
$pageKeywords = 'vrindavan taxi service, vrindavan temple tour, banke bihari darshan cab, lambardar travels';
$canonicalUrl = 'https://lambardartravels.online/vrindavan.php';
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

<section class="page-banner" style="background-image: linear-gradient(135deg, rgba(3, 173, 238, 0.64) 0%, rgba(236, 33, 40, 0.58) 100%), url('assets/images/force-urbania.jpg');">
    <div class="container">
        <div class="page-banner-content">
            <h1>Vrindavan Travel Services</h1>
            <p class="page-banner-sub">Smooth and respectful travel for temple visits and devotional tours</p>
            <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                <a href="index.php">Home</a>
                <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                <span class="breadcrumb-current">Vrindavan</span>
            </nav>
        </div>
    </div>
</section>

<section class="cities-section">
    <div class="container">
        <h2 class="section-title">Top Vrindavan Destinations</h2>
        <p class="section-subtitle">Daily travel support for families and pilgrimage groups</p>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6"><div class="image-card"><div class="image-card-media"><img src="assets/images/tempo-traveller-banner.jpg" alt="Banke Bihari Temple"></div><div class="image-card-content"><h3>Banke Bihari Temple</h3><p>Flexible drop timings for peak darshan hours.</p></div></div></div>
            <div class="col-lg-4 col-md-6"><div class="image-card"><div class="image-card-media"><img src="assets/images/force-urbania.jpg" alt="ISKCON Temple"></div><div class="image-card-content"><h3>ISKCON Temple</h3><p>Comfortable family transportation with city coverage.</p></div></div></div>
            <div class="col-lg-4 col-md-6"><div class="image-card"><div class="image-card-media"><img src="assets/images/luxury-wedding-fleet.webp" alt="Prem Mandir"></div><div class="image-card-content"><h3>Prem Mandir</h3><p>Evening aarti pickup and return ride arrangements.</p></div></div></div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>





