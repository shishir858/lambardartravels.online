<?php
$pageTitle    = 'Travel Blog – Mathura, Vrindavan, Agra Travel Tips | Lambardar Travels';
$pageDesc     = 'Read travel tips, destination guides and stories on the Lambardar Travels blog. Discover the best of Mathura, Vrindavan, Agra and North India pilgrimage tours.';
$pageKeywords = 'mathura travel blog, vrindavan travel guide, agra tour tips, north india pilgrimage, lambardar travels blog';
$canonicalUrl = 'https://lambardartravels.online/blog.php';
include 'includes/header.php';
?>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {"@type":"ListItem","position":1,"name":"Home","item":"https://lambardartravels.online/"},
    {"@type":"ListItem","position":2,"name":"Blog","item":"https://lambardartravels.online/blog.php"}
  ]
}
</script>

<!-- PAGE BANNER -->
<section class="page-banner" style="background-image: linear-gradient(135deg, rgba(3, 173, 238, 0.64) 0%, rgba(236, 33, 40, 0.58) 100%), url('assets/images/blog-banner.jpg');">
    <div class="container">
        <div class="page-banner-content">
            <h1>Travel Blog</h1>
            <p class="page-banner-sub">Tips, destination guides and stories from Lambardar Travels</p>
            <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                <a href="index.php"><i class="fas fa-home"></i> Home</a>
                <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                <span class="breadcrumb-current">Blog</span>
            </nav>
        </div>
    </div>
</section>

<section class="blog-section">
    <div class="container">
        <p class="section-subtitle">Travel tips, destination insights, and latest updates from Lambardar Travels.</p>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="blog-card">
                    <div class="blog-image">
                        <img src="assets/images/blog-banner.jpg" alt="Group Travel Tips">
                        <span class="blog-meta">Travel Tips</span>
                    </div>
                    <div class="blog-content">
                        <div class="blog-date">April 9, 2024</div>
                        <h3>Top 5 Travel Tips for Group Tours</h3>
                        <p>Smart planning and timing can make any group trip smooth, affordable, and memorable.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="blog-card">
                    <div class="blog-image">
                        <img src="assets/images/mathura.jpg" alt="Mathura Guide">
                        <span class="blog-meta">Destination Guide</span>
                    </div>
                    <div class="blog-content">
                        <div class="blog-date">April 8, 2024</div>
                        <h3>Ultimate Mathura Travel Guide</h3>
                        <p>A practical guide covering key places, local food, and best travel timings in Mathura.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="blog-card">
                    <div class="blog-image">
                        <img src="assets/images/agra.jfif" alt="Agra Tour">
                        <span class="blog-meta">City Highlights</span>
                    </div>
                    <div class="blog-content">
                        <div class="blog-date">April 7, 2024</div>
                        <h3>Taj Mahal Tour Essentials</h3>
                        <p>Everything you need for a comfortable and efficient Agra day trip with family or group.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center vehicles-action">
            <a href="contact.php" class="btn-view-more">Plan Your Trip</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>






