<?php
$pageTitle    = 'About Lambardar Travels – Premier Travel Agency in Mathura';
$pageDesc     = 'Learn about Lambardar Travels – 10+ years of experience, 500+ happy customers, and a fleet of 50+ vehicles serving Mathura, Vrindavan, Agra and Bharatpur.';
$pageKeywords = 'about lambardar travels, travel agency mathura, tours and travels mathura, lambardar tours mathura';
$canonicalUrl = 'https://lambardartravels.online/about.php';
include 'includes/header.php';
?>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {"@type":"ListItem","position":1,"name":"Home","item":"https://lambardartravels.online/"},
    {"@type":"ListItem","position":2,"name":"About Us","item":"https://lambardartravels.online/about.php"}
  ]
}
</script>

<!-- PAGE BANNER -->
<section class="page-banner" style="background-image: linear-gradient(135deg, rgba(3, 173, 238, 0.64) 0%, rgba(236, 33, 40, 0.58) 100%), url('assets/images/about-banner.jpg');">
    <div class="container">
        <div class="page-banner-content">
            <h1>About Lambardar Travels</h1>
            <p class="page-banner-sub">10+ years of trusted travel excellence across North India</p>
            <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                <a href="index.php"><i class="fas fa-home"></i> Home</a>
                <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                <span class="breadcrumb-current">About Us</span>
            </nav>
        </div>
    </div>
</section>

<!-- ABOUT DETAIL SECTION -->
<section class="about-detail-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="section-tag">Our Story</span>
                <h2 class="section-title">Serving Travellers Since Over a Decade</h2>
                <p class="internal-lead">
                    Lambardar Tours and Travels has been serving the travel industry for over a decade with unwavering commitment to excellence and customer satisfaction. We specialize in premium travel solutions for family trips, pilgrimages, corporate outings, and group tours.
                </p>
                <p class="internal-lead" style="margin-bottom:20px;">
                    Our mission is to make every journey memorable, comfortable, and worry-free. With a fleet of modern, well-maintained vehicles and a team of professional drivers, we ensure your travel experience exceeds expectations.
                </p>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="about-info-card">
                            <h4>Professional Team</h4>
                            <!-- <p>Experienced and courteous drivers focused on punctual and safe travel.</p> -->
                            <span class="contact-pill"><i class="fas fa-users"></i> Skilled Crew</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="about-info-card">
                            <h4>Modern Fleet</h4>
                            <!-- <p>Clean, comfortable and regularly maintained vehicles for every route type.</p> -->
                            <span class="contact-pill"><i class="fas fa-car"></i> 50+ Vehicles</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="about-info-card">
                            <h4>24/7 Support</h4>
                            <!-- <p>Fast response team available anytime for booking or in-trip assistance.</p> -->
                            <span class="contact-pill"><i class="fas fa-headset"></i> Quick Help</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="about-info-card">
                            <h4>Transparent Pricing</h4>
                            <!-- <p>Fair and clear pricing structure with no hidden surprises.</p> -->
                            <span class="contact-pill"><i class="fas fa-tag"></i> Value Pricing</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-hero-card">
                    <img src="assets/images/about1.webp" alt="Lambardar Travels team and fleet quality">
                    <div class="about-hero-overlay">
                        <strong style="font-size:18px;display:block;color:#1a1a1a;">Trusted by 500+ Happy Customers</strong>
                        <span style="font-size:13px;color:#666;">10+ years of premium travel services across Mathura, Vrindavan, Agra and Bharatpur</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="internal-section alt internal-showcase">
    <div class="container">
        <h2 class="section-title">Journey Moments & Fleet Quality</h2>
        <p class="section-subtitle">A quick visual glimpse of our vehicles, service standards and travel comfort.</p>
        <div class="internal-showcase-grid">
            <div class="internal-showcase-item"><img src="assets/images/30-seater-bus.jpeg" alt="Fleet quality 1"></div>
            <div class="internal-showcase-item"><img src="assets/images/26-seater-tempo-traveller.jpg" alt="Fleet quality 2"></div>
            <div class="internal-showcase-item"><img src="assets/images/hyundai-creta.webp" alt="Fleet quality 3"></div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>






