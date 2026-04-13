<?php
$page = $internalPageData;
?>

<section class="page-banner" style="background-image: linear-gradient(135deg, rgba(3, 173, 238, 0.72) 0%, rgba(236, 33, 40, 0.64) 100%), url('<?php echo $page['bannerImage']; ?>');">
    <div class="container">
        <div class="page-banner-content">
            <h1><?php echo $page['heading']; ?></h1>
            <p class="page-banner-sub"><?php echo $page['bannerSub']; ?></p>
            <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                <a href="index.php">Home</a>
                <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                <a href="services.php">Services</a>
                <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                <span class="breadcrumb-current"><?php echo $page['heading']; ?></span>
            </nav>
        </div>
    </div>
</section>

<section class="internal-section">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title internal-section-title-left"><?php echo $page['introTitle']; ?></h2>
                <p class="internal-lead"><?php echo $page['introLead']; ?></p>
                <ul class="internal-list">
                    <?php foreach ($page['introBullets'] as $item): ?>
                        <li><?php echo $item; ?></li>
                    <?php endforeach; ?>
                </ul>
                <div class="internal-hero-actions">
                    <a href="tel:+918053612169" class="internal-hero-btn">Call Now</a>
                    <a href="contact.php" class="internal-hero-btn secondary">Get Quote</a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="<?php echo $page['heroImage']; ?>" alt="<?php echo $page['heroImageAlt']; ?>" class="internal-hero-image">
            </div>
        </div>
    </div>
</section>

<section class="internal-section alt">
    <div class="container">
        <h2 class="section-title"><?php echo $page['optionsTitle']; ?></h2>
        <p class="section-subtitle"><?php echo $page['optionsSubtitle']; ?></p>
        <div class="row g-4">
            <?php foreach ($page['optionCards'] as $card): ?>
                <div class="col-md-4">
                    <div class="internal-content-card h-100">
                        <h4><?php echo $card['title']; ?></h4>
                        <p><?php echo $card['desc']; ?></p>
                        <a href="<?php echo $card['href']; ?>" class="learn-more-btn"><?php echo isset($card['cta']) ? $card['cta'] : 'View Details'; ?></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="internal-section">
    <div class="container">
        <h2 class="section-title"><?php echo $page['galleryTitle']; ?></h2>
        <p class="section-subtitle"><?php echo $page['gallerySubtitle']; ?></p>
        <div class="row g-4 internal-photo-grid">
            <?php foreach ($page['galleryImages'] as $image): ?>
                <div class="col-md-4"><img src="<?php echo $image['src']; ?>" alt="<?php echo $image['alt']; ?>"></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="internal-section alt">
    <div class="container">
        <h3 class="section-title"><?php echo $page['pricingTitle']; ?></h3>
        <p class="internal-lead"><?php echo $page['pricingLead']; ?></p>
        <div class="pricing-table-wrap">
            <table class="pricing-table">
                <thead>
                    <tr>
                        <th>Vehicle/Service</th>
                        <th>Price</th>
                        <th>Suitable For</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($page['pricingRows'] as $row): ?>
                        <tr>
                            <td><?php echo $row[0]; ?></td>
                            <td><?php echo $row[1]; ?></td>
                            <td><?php echo $row[2]; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="internal-section">
    <div class="container">
        <h4 class="section-title"><?php echo isset($page['includeExcludeTitle']) ? $page['includeExcludeTitle'] : 'Inclusion and Exclusion'; ?></h4>
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="internal-content-card">
                    <h4>Inclusions</h4>
                    <ul class="internal-list">
                        <?php foreach ($page['inclusions'] as $item): ?>
                            <li><?php echo $item; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="internal-content-card">
                    <h4>Exclusions</h4>
                    <ul class="internal-list">
                        <?php foreach ($page['exclusions'] as $item): ?>
                            <li><?php echo $item; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="internal-section alt">
    <div class="container">
        <h3 class="section-title"><?php echo $page['trustTitle']; ?></h3>
        <p class="section-subtitle internal-section-title-left"><?php echo $page['trustSubtitle']; ?></p>
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <div class="internal-content-card h-100 internal-trust-card">
                    <p class="internal-lead"><?php echo $page['trustLead']; ?></p>
                    <ul class="internal-list">
                        <?php foreach ($page['trustBullets'] as $item): ?>
                            <li><?php echo $item; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="<?php echo $page['trustImage']; ?>" alt="<?php echo $page['trustImageAlt']; ?>" class="internal-trust-image">
            </div>
        </div>
    </div>
</section>

<section class="internal-section">
    <div class="container">
        <h3 class="section-title"><?php echo $page['outstationTitle']; ?></h3>
        <p class="section-subtitle internal-section-title-left"><?php echo $page['outstationSubtitle']; ?></p>

        <div class="internal-content-card internal-benefit-card">
            <h3 class="section-title internal-section-title-left internal-subsection-title"><?php echo $page['benefitTitle']; ?></h3>
            <p class="internal-muted-copy"><?php echo $page['benefitLead']; ?></p>
            <ul class="internal-list internal-list-no-margin">
                <?php foreach ($page['benefitBullets'] as $item): ?>
                    <li><?php echo $item; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <h4 class="section-title internal-section-title-left internal-feature-heading"><?php echo $page['featureTitle']; ?></h4>
        <p class="internal-muted-copy internal-feature-copy"><?php echo $page['featureLead']; ?></p>
        <div class="row g-4 internal-feature-grid">
            <?php foreach ($page['features'] as $feature): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="internal-content-card">
                        <h4><?php echo $feature[0]; ?></h4>
                        <p><?php echo $feature[1]; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="internal-section alt">
    <div class="container">
        <h3 class="section-title"><?php echo $page['planningTitle']; ?></h3>
        <p class="section-subtitle internal-section-title-left"><?php echo $page['planningSubtitle']; ?></p>
        <div class="internal-planning-grid">
            <?php foreach ($page['planningCards'] as $card): ?>
                <div>
                    <div class="internal-content-card planning-card">
                        <h4><?php echo $card['title']; ?></h4>
                        <ul class="internal-list">
                            <?php foreach ($card['items'] as $item): ?>
                                <li><?php echo $item; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="internal-section">
    <div class="container">
        <h3 class="section-title"><?php echo $page['faqTitle']; ?></h3>
        <div class="faq-booking-wrap">
            <div class="faq-items">
                <?php foreach ($page['faqs'] as $index => $faq): ?>
                    <div class="faq-item<?php echo $index === 0 ? ' active' : ''; ?>">
                        <div class="faq-question"><span><?php echo $faq['q']; ?></span></div>
                        <div class="faq-answer"><p><?php echo $faq['a']; ?></p></div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="internal-booking-form">
                <h4>Quick Booking Form</h4>
                <form action="process_enquiry.php" method="POST">
                    <input type="hidden" name="service" value="<?php echo $page['bookingService']; ?>">
                    <label for="name">Full Name</label>
                    <input id="name" type="text" name="name" required>
                    <label for="phone">Phone Number</label>
                    <input id="phone" type="tel" name="phone" required>
                    <label for="destination">Destination</label>
                    <input id="destination" type="text" name="destination" required>
                    <label for="date">Travel Date</label>
                    <input id="date" type="date" name="date" required>
                    <label for="message">Message</label>
                    <textarea id="message" name="message" placeholder="Passenger count, trip days, special needs"></textarea>
                    <button type="submit">Send Booking Request</button>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="internal-section alt">
    <div class="container">
        <div class="internal-cta">
            <h3><?php echo $page['ctaTitle']; ?></h3>
            <p><?php echo $page['ctaText']; ?></p>
            <a href="tel:+918053612169" class="btn-cta-lite">Call +91 8053612169</a>
        </div>
    </div>
</section>

<section class="internal-section">
    <div class="container">
        <h4 class="section-title"><?php echo $page['alternativesTitle']; ?></h4>
        <p class="section-subtitle"><?php echo $page['alternativesSubtitle']; ?></p>
        <div class="row g-4">
            <?php foreach ($page['alternatives'] as $item): ?>
                <div class="col-lg-4">
                    <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['alt']; ?>" class="internal-alternative-thumb">
                    <div class="internal-content-card internal-alternative-card">
                        <h4><?php echo $item['title']; ?></h4>
                        <p><?php echo $item['desc']; ?></p>
                        <a href="<?php echo $item['href']; ?>" class="learn-more-btn"><?php echo $item['cta']; ?></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
document.querySelectorAll('.faq-question').forEach(function(question) {
    question.addEventListener('click', function() {
        const faqItem = this.parentElement;
        document.querySelectorAll('.faq-item').forEach(function(item) {
            if (item !== faqItem) item.classList.remove('active');
        });
        faqItem.classList.toggle('active');
    });
});
</script>