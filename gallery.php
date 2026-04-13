<?php
$pageTitle    = 'Photo Gallery – Vehicles & Travel Moments | Lambardar Travels';
$pageDesc     = 'Browse the Lambardar Travels photo gallery. See our fleet of tempo travellers, buses, cars and beautiful destinations across Mathura, Vrindavan, Agra and Bharatpur.';
$pageKeywords = 'lambardar travels gallery, tempo traveller photos mathura, travel photos mathura vrindavan, travel agency fleet gallery';
$canonicalUrl = 'https://lambardartravels.online/gallery.php';
include 'includes/header.php';
?>

<?php
$galleryDir = __DIR__ . '/assets/images/galley';
$galleryWebPath = 'assets/images/galley';
$galleryImages = [];

if (is_dir($galleryDir)) {
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'jfif', 'gif'];
    $galleryFiles = scandir($galleryDir);

    if ($galleryFiles !== false) {
        foreach ($galleryFiles as $galleryFile) {
            $fullPath = $galleryDir . DIRECTORY_SEPARATOR . $galleryFile;
            if (!is_file($fullPath)) {
                continue;
            }

            $extension = strtolower(pathinfo($galleryFile, PATHINFO_EXTENSION));
            if (!in_array($extension, $allowedExtensions, true)) {
                continue;
            }

            $galleryImages[] = [
                'name' => $galleryFile,
                'src' => $galleryWebPath . '/' . rawurlencode($galleryFile),
            ];
        }
    }

    usort($galleryImages, function ($left, $right) {
        return strnatcasecmp($left['name'], $right['name']);
    });
}

$galleryBannerStyle = !empty($galleryImages)
    ? "background-image: linear-gradient(135deg, rgba(3, 173, 238, 0.64) 0%, rgba(236, 33, 40, 0.58) 100%), url('" . htmlspecialchars($galleryImages[0]['src'], ENT_QUOTES, 'UTF-8') . "');"
    : "background-image: linear-gradient(135deg, rgba(3, 173, 238, 0.82) 0%, rgba(236, 33, 40, 0.74) 100%);";
?>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {"@type":"ListItem","position":1,"name":"Home","item":"https://lambardartravels.online/"},
    {"@type":"ListItem","position":2,"name":"Gallery","item":"https://lambardartravels.online/gallery.php"}
  ]
}
</script>

<!-- PAGE BANNER -->
<section class="page-banner" style="<?php echo $galleryBannerStyle; ?>">
    <div class="container">
        <div class="page-banner-content">
            <h1>Photo Gallery</h1>
            <p class="page-banner-sub">A glimpse of our vehicles, travel moments, and beautiful destinations</p>
            <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                <a href="index.php"><i class="fas fa-home"></i> Home</a>
                <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                <span class="breadcrumb-current">Gallery</span>
            </nav>
        </div>
    </div>
</section>

<section class="home-gallery-section gallery-page-section">
    <div class="container">
        <p class="section-subtitle">Explore our travel moments, vehicles, and customer journeys directly from the gallery folder.</p>

        <div class="row g-4">
            <?php if (!empty($galleryImages)): ?>
                <?php foreach ($galleryImages as $index => $image): ?>
                    <div class="col-lg-4 col-md-6">
                        <a class="home-gallery-item" href="<?php echo htmlspecialchars($image['src'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank">
                            <img src="<?php echo htmlspecialchars($image['src'], ENT_QUOTES, 'UTF-8'); ?>" alt="Gallery image <?php echo $index + 1; ?>">
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="internal-content-card">
                        <h4>Gallery is empty</h4>
                        <p>Add images inside <strong>assets/images/galley</strong> and they will appear here automatically.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>






