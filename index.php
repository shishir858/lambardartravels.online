<?php
$pageTitle    = 'Lambardar Travels – Tempo Traveller, Bus & Car Rental in Mathura | Book Now';
$pageDesc     = 'Lambardar Travels offers premium tempo traveller, bus rental, car rental and Force Urbania services in Mathura, Vrindavan, Agra & Bharatpur. 10+ years experience, 500+ happy customers.';
$pageKeywords = 'tempo traveller mathura, bus rental mathura, car rental mathura, force urbania mathura, travel agency mathura vrindavan agra, lambardar travels';
$canonicalUrl = 'https://lambardartravels.online/';
include 'includes/header.php';

$galleryDir = __DIR__ . '/assets/images/galley';
$galleryWebPath = 'assets/images/galley';
$homeGalleryImages = [];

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

            $homeGalleryImages[] = [
                'name' => $galleryFile,
                'src' => $galleryWebPath . '/' . rawurlencode($galleryFile),
            ];
        }
    }

    usort($homeGalleryImages, function ($left, $right) {
        return strnatcasecmp($left['name'], $right['name']);
    });
}

$homeGalleryImages = array_slice($homeGalleryImages, 0, 8);
?>

<!--
  Schema: LocalBusiness + FAQPage
-->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "TravelAgency",
  "name": "Lambardar Travels",
  "url": "https://lambardartravels.online",
  "logo": "https://lambardartravels.online/assets/images/logo1.png",
    "image": "https://lambardartravels.online/assets/images/tempo-traveller.jpg",
  "description": "Premium tour and travel services in Mathura, Vrindavan, Agra and Bharatpur. Tempo traveller, bus, car and Force Urbania rental.",
  "telephone": ["+918053612169", "+918923665169"],
  "email": "lambardarr381@gmail.com",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "10, BihariLal Plaza, New Bus Stand",
    "addressLocality": "Mathura",
    "addressRegion": "Uttar Pradesh",
    "postalCode": "281001",
    "addressCountry": "IN"
  },
  "geo": {"@type": "GeoCoordinates", "latitude": "27.4924", "longitude": "77.6737"},
  "openingHours": "Mo-Su 06:00-22:00",
  "priceRange": "\u20b9\u20b9",
  "areaServed": ["Mathura", "Vrindavan", "Agra", "Bharatpur"],
  "sameAs": [
    "https://facebook.com",
    "https://wa.me/918053612169",
    "https://instagram.com"
  ]
}
</script>

    <!-- HERO SECTION WITH FORM -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1><i class="fas fa-gopuram"></i> Explore North India with Lambardar</h1>
                    <p class="subheading">Comfortable, reliable, and affordable travel services for all your journey needs</p>
                    <div class="cta-buttons">
                        <a href="contact.php" class="btn-primary-cta"><i class="fas fa-paper-plane"></i> Book Now</a>
                        <a href="tel:+918053612169" class="btn-secondary-cta"><i class="fas fa-phone"></i> Call Us</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="enquiry-form">
                        <h3><i class="fas fa-edit"></i> Quick Enquiry</h3>
                        <form action="process_enquiry.php" method="POST">
                            <div class="form-row">
                                <div class="form-group">
                                    <label><i class="fas fa-user"></i> Full Name *</label>
                                    <input type="text" name="name" required placeholder="Your name">
                                </div>
                                <div class="form-group">
                                    <label><i class="fas fa-phone"></i> Phone Number *</label>
                                    <input type="tel" name="phone" required placeholder="Your phone">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label><i class="fas fa-map-location-dot"></i> Destination *</label>
                                    <input type="text" name="destination" required placeholder="Where to?">
                                </div>
                                <div class="form-group">
                                    <label><i class="fas fa-calendar"></i> Travel Date *</label>
                                    <input type="date" name="date" required>
                                </div>
                            </div>
                            <button type="submit" class="btn-submit"><i class="fas fa-paper-plane"></i> Send Enquiry</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="about-content">
                <div>
                    <h2 class="section-title">About Lambardar Travels</h2>
                    <p style="color: #666; font-size: 15px; line-height: 1.8; margin-bottom: 20px;">Lambardar Tours and Travels has been serving the travel industry for over a decade with unwavering commitment to excellence and customer satisfaction.</p>
                    <p style="color: #666; font-size: 15px; line-height: 1.8; margin-bottom: 30px;">Our mission is to make every journey memorable, comfortable, and worry-free with modern vehicles and professional drivers.</p>
                    <div class="about-features">
                        <div class="about-feature-card">
                            <div class="about-feature-icon"><i class="fas fa-award"></i></div>
                            <h4>Best Service</h4>
                            <p>Proven track record of excellent service</p>
                        </div>
                        <div class="about-feature-card">
                            <div class="about-feature-icon"><i class="fas fa-car"></i></div>
                            <h4>Modern Fleet</h4>
                            <p>Well-maintained vehicles</p>
                        </div>
                        <div class="about-feature-card">
                            <div class="about-feature-icon"><i class="fas fa-headset"></i></div>
                            <h4>24/7 Support</h4>
                            <p>Always available for help</p>
                        </div>
                        <div class="about-feature-card">
                            <div class="about-feature-icon"><i class="fas fa-tag"></i></div>
                            <h4>Best Prices</h4>
                            <p>Transparent & affordable rates</p>
                        </div>
                    </div>
                </div>
                <div class="about-image">
                    <img src="assets/images/about1.webp" alt="About Lambardar">
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES SECTION -->
    <section class="services-section">
        <div class="container">
            <h2 class="section-title">Our Services</h2>
            <p class="section-subtitle">Comprehensive travel solutions tailored to meet your specific needs and budget</p>
            
            <!-- Services Swiper/Grid -->
            <div class="swiper section-swiper services-swiper services-desktop-grid">
                <div class="swiper-wrapper">
                <div class="swiper-slide col-lg-3 col-md-6">
                    <div class="service-card">
                        <div class="service-media">
                            <img src="assets/images/tempo-traveller.webp" alt="Tempo Traveller">
                        </div>
                        <div class="service-content">
                            <h3>Tempo Traveller</h3>
                            <p class="service-price">₹25/km - ₹35/km</p>
                            <p>Perfect family trip and small group with comfortable seats and AC.</p>
                            <div class="service-footer">
                                <a href="tempo-traveller-mathura.php" class="learn-more-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide col-lg-3 col-md-6">
                    <div class="service-card">
                        <div class="service-media">
                            <img src="assets/images/bus.jpg" alt="Bus Rental">
                        </div>
                        <div class="service-content">
                            <h3>Bus Rental</h3>
                            <p class="service-price">₹60/km - ₹80/km</p>
                            <p>Large capacity buses for corporate events and group tours.</p>
                            <div class="service-footer">
                                <a href="bus-rental-mathura.php" class="learn-more-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide col-lg-3 col-md-6">
                    <div class="service-card">
                        <div class="service-media">
                            <img src="assets/images/force-urbania.jpg" alt="Force Urbania">
                        </div>
                        <div class="service-content">
                            <h3>Force Urbania</h3>
                            <p class="service-price">₹36/km (16 seater)</p>
                            <p>Luxury vehicle for premium travel experiences.</p>
                            <div class="service-footer">
                                <a href="force-urbania-mathura.php" class="learn-more-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide col-lg-3 col-md-6">
                    <div class="service-card">
                        <div class="service-media">
                            <img src="assets/images/car.png" alt="Car Rental">
                        </div>
                        <div class="service-content">
                            <h3>Car Rental</h3>
                            <p class="service-price">₹10/km - ₹18/km</p>
                            <p>Premium cars for individuals and small groups.</p>
                            <div class="service-footer">
                                <a href="car-rental-mathura.php" class="learn-more-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
                <div class="swiper-pagination services-swiper-pagination"></div>
            </div>

        </div>
    </section>

    <!-- HOW IT WORKS SECTION -->
    <section class="how-it-works-section">
        <div class="container">
            <h2 class="section-title">How It Works</h2>
            <p class="section-subtitle">Book your journey in 4 simple steps — fast, easy, and hassle-free</p>
            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-badge">1</div>
                    <div class="step-icon"><i class="fas fa-keyboard"></i></div>
                    <h3>Enter Details</h3>
                    <p>Fill in your travel requirements, dates, and passenger count</p>
                </div>
                <div class="step-card">
                    <div class="step-badge">2</div>
                    <div class="step-icon"><i class="fas fa-tags"></i></div>
                    <h3>Get Quote</h3>
                    <p>Receive instant quote with vehicle options and pricing</p>
                </div>
                <div class="step-card">
                    <div class="step-badge">3</div>
                    <div class="step-icon"><i class="fas fa-check-circle"></i></div>
                    <h3>Book Confirmation</h3>
                    <p>Confirm booking and receive all travel documents</p>
                </div>
                <div class="step-card">
                    <div class="step-badge">4</div>
                    <div class="step-icon"><i class="fas fa-route"></i></div>
                    <h3>Enjoy Journey</h3>
                    <p>Travel in comfort with professional driver and support</p>
                </div>
            </div>
        </div>
    </section>

    <!-- PRICING SECTION -->
    <section class="pricing-section">
        <div class="container">
            <h2 class="section-title">Rental Pricing in Mathura</h2>
            <div class="pricing-table-wrap">
                <table class="pricing-table">
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Car Rental</td>
                            <td>₹10 - ₹18/km</td>
                        </tr>
                        <tr>
                            <td>Tempo Traveller</td>
                            <td>₹25 - ₹35/km</td>
                        </tr>
                        <tr>
                            <td>Bus Rental</td>
                            <td>₹60 - ₹80/km</td>
                        </tr>
                        <tr>
                            <td>Force Urbania</td>
                            <td>₹36/km</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- VEHICLES SECTION -->
    <section class="vehicles-section">
        <div class="container">
            <h2 class="section-title">Our Vehicles</h2>
            <p class="section-subtitle">Modern, well-maintained fleet equipped with latest comfort and safety features</p>
            
            <!-- Vehicles Swiper/Grid -->
            <div class="swiper section-swiper vehicles-swiper vehicles-desktop-grid">
                <div class="swiper-wrapper">
                <div class="swiper-slide col-lg-3 col-md-6">
                    <div class="vehicle-card">
                        <div class="vehicle-image">
                            <img src="assets/images/dzire.png" alt="Maruti Dzire">
                        </div>
                        <div class="vehicle-content">
                            <h3>Maruti Dzire</h3>
                            <p>Perfect for couples and small groups with 4 comfortable seats.</p>
                            <div class="vehicle-features">
                                <span>4 Seats</span>
                                <span>AC</span>
                            </div>
                            <div class="vehicle-footer">
                                <a href="fleet.php" class="learn-more-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide col-lg-3 col-md-6">
                    <div class="vehicle-card">
                        <div class="vehicle-image">
                            <img src="assets/images/ertiga.png" alt="Maruti Ertiga">
                        </div>
                        <div class="vehicle-content">
                            <h3>Maruti Ertiga</h3>
                            <p>Ideal for family trips with spacious seating for 7 passengers.</p>
                            <div class="vehicle-features">
                                <span>7 Seats</span>
                                <span>AC</span>
                            </div>
                            <div class="vehicle-footer">
                                <a href="fleet.php" class="learn-more-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide col-lg-3 col-md-6">
                    <div class="vehicle-card">
                        <div class="vehicle-image">
                            <img src="assets/images/innova.jpg" alt="Toyota Innova">
                        </div>
                        <div class="vehicle-content">
                            <h3>Toyota Innova</h3>
                            <p>Luxury MPV for premium travel experiences with 8 seats.</p>
                            <div class="vehicle-features">
                                <span>8 Seats</span>
                                <span>Premium</span>
                            </div>
                            <div class="vehicle-footer">
                                <a href="fleet.php" class="learn-more-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide col-lg-3 col-md-6">
                    <div class="vehicle-card">
                        <div class="vehicle-image">
                            <img src="assets/images/executive-urbania.jpg" alt="Force Urbania">
                        </div>
                        <div class="vehicle-content">
                            <h3>Force Urbania</h3>
                            <p>Executive bus for corporate and group travel with luxury amenities.</p>
                            <div class="vehicle-features">
                                <span>13 Seats</span>
                                <span>Luxury</span>
                            </div>
                            <div class="vehicle-footer">
                                <a href="fleet.php" class="learn-more-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
                <div class="swiper-pagination vehicles-swiper-pagination"></div>
            </div>

            <div class="text-center vehicles-action">
                <a href="fleet.php" class="btn-view-more">View More Vehicles</a>
            </div>
        </div>
    </section>

    <!-- CITIES SECTION -->
    <section id="cities" class="cities-section">
        <div class="container">
            <h2 class="section-title">Popular Destinations</h2>
            <p class="section-subtitle">Explore our top travel destinations across North India</p>
            
            <!-- Destinations Swiper/Grid -->
            <div class="swiper section-swiper destinations-swiper destinations-desktop-grid">
                <div class="swiper-wrapper">
                <div id="city-vrindavan" class="swiper-slide col-lg-3 col-md-6">
                    <div class="image-card">
                        <div class="image-card-media">
                            <img src="assets/images/vrindavan.jpg" alt="Vrindavan">
                        </div>
                        <div class="image-card-content">
                            <h3>Vrindavan</h3>
                            <p>Holy city of Lord Krishna</p>
                            <div class="image-card-footer">
                                <a href="vrindavan.php" class="learn-more-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="city-agra" class="swiper-slide col-lg-3 col-md-6">
                    <div class="image-card">
                        <div class="image-card-media">
                            <img src="assets/images/agra.jfif" alt="Agra">
                        </div>
                        <div class="image-card-content">
                            <h3>Agra</h3>
                            <p>Home of Taj Mahal</p>
                            <div class="image-card-footer">
                                <a href="agra.php" class="learn-more-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="city-mathura" class="swiper-slide col-lg-3 col-md-6">
                    <div class="image-card">
                        <div class="image-card-media">
                            <img src="assets/images/mathura.jpg" alt="Mathura">
                        </div>
                        <div class="image-card-content">
                            <h3>Mathura</h3>
                            <p>Birthplace of Lord Krishna</p>
                            <div class="image-card-footer">
                                <a href="mathura.php" class="learn-more-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="city-bharatpur" class="swiper-slide col-lg-3 col-md-6">
                    <div class="image-card">
                        <div class="image-card-media">
                            <img src="assets/images/bharatpur.jfif" alt="Bharatpur">
                        </div>
                        <div class="image-card-content">
                            <h3>Bharatpur</h3>
                            <p>Nature's Paradise</p>
                            <div class="image-card-footer">
                                <a href="bharatpur.php" class="learn-more-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
                <div class="swiper-pagination destinations-swiper-pagination"></div>
            </div>

        </div>
    </section>

    <!-- HOME GALLERY SECTION -->
    <section class="home-gallery-section">
        <div class="container">
            <h2 class="section-title">Gallery Highlights</h2>
            <p class="section-subtitle">A quick look at our vehicles and travel moments</p>
            <!-- Gallery Swiper/Grid -->
            <div class="swiper section-swiper gallery-swiper gallery-desktop-grid">
                <div class="swiper-wrapper">
                <?php if (!empty($homeGalleryImages)): ?>
                    <?php foreach ($homeGalleryImages as $index => $image): ?>
                <div class="swiper-slide">
                    <a class="home-gallery-item" href="<?php echo htmlspecialchars($image['src'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank">
                        <img src="<?php echo htmlspecialchars($image['src'], ENT_QUOTES, 'UTF-8'); ?>" alt="Gallery Highlight <?php echo $index + 1; ?>">
                    </a>
                </div>
                    <?php endforeach; ?>
                <?php else: ?>
                <div class="swiper-slide">
                    <a class="home-gallery-item" href="gallery.php">
                        <img src="assets/images/luxury-wedding-fleet.webp" alt="Gallery Highlight 1">
                    </a>
                </div>
                <?php endif; ?>
                </div>
                <div class="swiper-pagination gallery-swiper-pagination"></div>
            </div>
            <div class="text-center vehicles-action">
                <a href="gallery.php" class="btn-view-more">View Full Gallery</a>
            </div>
        </div>
    </section>

    <!-- WHY CHOOSE US SECTION -->
    <section class="why-choose-section">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <h2 class="section-title">Why Choose Lambardar?</h2>
                    <p class="section-subtitle">Trusted by hundreds of families, groups and corporates across North India for safe, comfortable and transparent travel.</p>
                    <div class="why-choose-grid">
                        <div class="why-choose-item">
                            <div class="why-choose-content">
                                <h4>10+ Years of Experience</h4>
                                <p>Deep local route knowledge and strong operational experience across pilgrim and tourist circuits.</p>
                            </div>
                        </div>
                        <div class="why-choose-item">
                            <div class="why-choose-content">
                                <h4>Professional Drivers</h4>
                                <p>Courteous, trained drivers focused on punctuality, safety and a smooth customer experience.</p>
                            </div>
                        </div>
                        <div class="why-choose-item">
                            <div class="why-choose-content">
                                <h4>Transparent Pricing & Support</h4>
                                <p>Clear rates, fast response, and dependable support before booking and throughout the journey.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="why-choose-visual">
                        <img src="assets/images/about3.webp" alt="Lambardar Travels service quality and premium vehicle experience">
                        <div class="why-choose-badge">
                            <strong>500+ Happy Customers</strong>
                            <span>Reliable travel service across Mathura, Vrindavan, Agra and Bharatpur</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STATS SECTION -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon-wrap">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-number">10+</div>
                    <div class="stat-label">Years Experience</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon-wrap">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Happy Customers</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon-wrap">
                        <i class="fas fa-bus"></i>
                    </div>
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Vehicles Fleet</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon-wrap">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <div class="stat-number">4</div>
                    <div class="stat-label">Service Locations</div>
                </div>
            </div>
        </div>
    </section>

    <!-- BLOG SECTION -->
    <section id="blog" class="blog-section">
        <div class="container">
            <h2 class="section-title">Latest Blog Posts</h2>
            <p class="section-subtitle">Travel tips, guides, and stories from our community</p>
            <!-- Blog Swiper/Grid -->
            <div class="swiper section-swiper blog-swiper blog-desktop-grid">
                <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="blog-card">
                        <div class="blog-image">
                            <img src="assets/images/16-seater-tempo-traveller.jfif" alt="Travel Tips">
                            <span class="blog-meta">Travel Tips</span>
                        </div>
                        <div class="blog-content">
                            <div class="blog-date">April 9, 2024</div>
                            <h3>Top 5 Travel Tips for Group Tours</h3>
                            <p>Learn essential tips for making your group travel experience memorable and hassle-free.</p>
                            <div class="blog-footer">
                                <a href="contact.php" class="learn-more-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="blog-card">
                        <div class="blog-image">
                            <img src="assets/images/20-seater-tempo-traveller.jpg" alt="Mathura Guide">
                            <span class="blog-meta">Guide</span>
                        </div>
                        <div class="blog-content">
                            <div class="blog-date">April 8, 2024</div>
                            <h3>Ultimate Mathura Travel Guide</h3>
                            <p>Discover the best places to visit, eat, and stay in the holy city of Mathura.</p>
                            <div class="blog-footer">
                                <a href="contact.php" class="learn-more-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="blog-card">
                        <div class="blog-image">
                            <img src="assets/images/bus-banner.jpg" alt="Agra">
                            <span class="blog-meta">Travel</span>
                        </div>
                        <div class="blog-content">
                            <div class="blog-date">April 7, 2024</div>
                            <h3>Taj Mahal: Wonder of the World</h3>
                            <p>Everything you need to know about visiting the world's most romantic monument.</p>
                            <div class="blog-footer">
                                <a href="contact.php" class="learn-more-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
                <div class="swiper-pagination blog-swiper-pagination"></div>
            </div>
        </div>
    </section>

    <!-- FAQ SECTION -->
    <section id="faq" class="faq-section">
        <div class="container">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <div class="faq-content">
                <div class="faq-image">
                    <img src="assets/images/about5.webp" alt="FAQ">
                </div>
                <div class="faq-items">
                    <div class="faq-item active">
                        <div class="faq-question">
                            <span>How do I book a vehicle?</span>
                        </div>
                        <div class="faq-answer">
                            <p>You can book through our website by filling the enquiry form or calling us directly. Our team will confirm availability and send you a quote.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">
                            <span>What is your cancellation policy?</span>
                        </div>
                        <div class="faq-answer">
                            <p>We offer flexible cancellation policies. Cancellations made 48 hours before booking are fully refundable. Special policies apply for group bookings.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">
                            <span>Do you provide drivers for self-driven trips?</span>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, all our vehicles come with experienced professional drivers. Self-driven options are available upon special request.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">
                            <span>Are your vehicles insured?</span>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, all vehicles have comprehensive insurance coverage. Passenger safety is our top priority.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">
                            <span>Do you provide pickup from railway station and airport?</span>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, we provide scheduled pickup and drop from Mathura Junction, nearby stations, and major airports with prior booking.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">
                            <span>Can I get a custom tour package for Mathura Vrindavan Agra?</span>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, we create custom packages based on your travel dates, group size, sightseeing plan, and budget.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS SECTION -->
    <section class="testimonials-section testimonials-flow-section">
        <div class="container">
            <h2 class="section-title">What Our Customers Say</h2>
            <div class="testimonials-flow-wrap">
                <div class="testimonials-flow-track">
                    <div class="testimonial-card">
                        <p class="testimonial-text">Excellent service! The driver was professional and courteous. The vehicle was clean and comfortable. Highly recommended!</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">R</div>
                            <div class="author-info">
                                <h4>Ramesh Kumar</h4>
                                <p>Mathura</p>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <p class="testimonial-text">Perfect for our family pilgrimage! Comfortable journey, helpful staff, and great communication. Thank you!</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">P</div>
                            <div class="author-info">
                                <h4>Priya Sharma</h4>
                                <p>Agra</p>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <p class="testimonial-text">Best travel company for corporate trips! Professional service, flexible scheduling, and competitive pricing.</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">A</div>
                            <div class="author-info">
                                <h4>Amit Patel</h4>
                                <p>Vrindavan</p>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-card" aria-hidden="true">
                        <p class="testimonial-text">Excellent service! The driver was professional and courteous. The vehicle was clean and comfortable. Highly recommended!</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">R</div>
                            <div class="author-info">
                                <h4>Ramesh Kumar</h4>
                                <p>Mathura</p>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card" aria-hidden="true">
                        <p class="testimonial-text">Perfect for our family pilgrimage! Comfortable journey, helpful staff, and great communication. Thank you!</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">P</div>
                            <div class="author-info">
                                <h4>Priya Sharma</h4>
                                <p>Agra</p>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card" aria-hidden="true">
                        <p class="testimonial-text">Best travel company for corporate trips! Professional service, flexible scheduling, and competitive pricing.</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">A</div>
                            <div class="author-info">
                                <h4>Amit Patel</h4>
                                <p>Vrindavan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="cta-section">
        <div class="container">
            <h2><i class="fas fa-map"></i> Ready to Travel with Us?</h2>
            <p>Book your journey now and experience premium travel</p>
            <div class="cta-buttons-group">
                <a href="tel:+918053612169" class="btn-cta btn-cta-white"><i class="fas fa-phone"></i> Call Us Now</a>
                <a href="contact.php" class="btn-cta"><i class="fas fa-envelope"></i> Send Enquiry</a>
            </div>
        </div>
    </section>


<?php include 'includes/footer.php'; ?>

<script>
    // FAQ Toggle
    document.querySelectorAll('.faq-question').forEach(question => {
        question.addEventListener('click', function() {
            const faqItem = this.parentElement;
            document.querySelectorAll('.faq-item').forEach(item => {
                if (item !== faqItem) item.classList.remove('active');
            });
            faqItem.classList.toggle('active');
        });
    });

    // Smooth Scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
</script>



