<?php
$pageTitle    = 'Contact Us – Book Your Travel | Lambardar Travels Mathura';
$pageDesc     = 'Contact Lambardar Travels to book tempo traveller, bus or car rental in Mathura. Call +91 8053612169 or email lambardarr381@gmail.com. Office in Mathura & Bharatpur.';
$pageKeywords = 'contact lambardar travels, book tempo traveller mathura, travel booking mathura, lambardar travels phone number';
$canonicalUrl = 'https://lambardartravels.online/contact.php';
include 'includes/header.php';
?>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {"@type":"ListItem","position":1,"name":"Home","item":"https://lambardartravels.online/"},
    {"@type":"ListItem","position":2,"name":"Contact","item":"https://lambardartravels.online/contact.php"}
  ]
}
</script>

<!-- PAGE BANNER -->
<section class="page-banner" style="background-image: linear-gradient(135deg, rgba(3, 173, 238, 0.64) 0%, rgba(236, 33, 40, 0.58) 100%), url('assets/images/contact-banner.jpg');">
    <div class="container">
        <div class="page-banner-content">
            <h1>Contact Us</h1>
            <p class="page-banner-sub">Get in touch — we're ready to help plan your perfect journey</p>
            <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                <a href="index.php"><i class="fas fa-home"></i> Home</a>
                <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                <span class="breadcrumb-current">Contact</span>
            </nav>
        </div>
    </div>
</section>

<section class="page-header-section">
    <div class="container">
        <h2 class="section-title" style="display:none;">Contact Us</h2>
        

        <div class="contact-quick-grid mb-4">
            <div class="contact-info-card">
                <h4>Call For Instant Booking</h4>
                <p>Quick response for urgent as well as advance trips.</p>
                <span class="contact-pill"><i class="fas fa-phone"></i> +91 8053612169</span>
            </div>
            <div class="contact-info-card">
                <h4>WhatsApp Support</h4>
                <p>Share destination, date and passengers to get best options.</p>
                <span class="contact-pill"><i class="fab fa-whatsapp"></i> 24x7 Chat Support</span>
            </div>
            <div class="contact-info-card">
                <h4>Email Assistance</h4>
                <p>For custom itineraries, corporate bookings and route details.</p>
                <span class="contact-pill"><i class="fas fa-envelope"></i> lambardarr381@gmail.com</span>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-5">
                <div class="contact-info-card h-100">
                    <h4>Phone Numbers</h4>
                    <p><a href="tel:+918053612169">+91 8053612169</a></p>
                    <p><a href="tel:+918923665169">+91 8923665169</a></p>
                    <p><a href="tel:+919759427431">+91 9759427431</a></p>
                    <p style="margin-bottom:0;"><a href="tel:+919058298761">+91 9058298761</a></p>
                </div>
                <div class="contact-info-card h-100">
                    <h4>Office Locations</h4>
                    <p><strong>Mathura (HQ)</strong><br>10, BihariLal Plaza, New Bus Stand<br>Mathura - 281001</p>
                    <p style="margin-bottom:0;"><strong>Bharatpur</strong><br>Shop 7, Hiradass Pvt Bus Stand<br>Bharatpur - 321001</p>
                </div>
                 <div class="contact-info-card h-100">
                    <h4>Business Hours</h4>
                    <p>Daily booking support available for local and outstation tours.</p>
                    <p><strong>Support:</strong> 24x7</p>
                    <p style="margin-bottom:0;"><strong>Response Time:</strong> Within minutes on call or WhatsApp</p>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="internal-content-card" style="padding:30px;">
                    <h3 style="font-size:26px;font-weight:700;margin-bottom:22px;color:#1a1a1a;">Send Us a Message</h3>
                    <form action="process_contact.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label style="display:block;font-weight:600;margin-bottom:8px;color:#1a1a1a;">Full Name *</label>
                                <input type="text" name="name" required placeholder="Enter your full name" class="form-control" style="height:48px;border-radius:10px;">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label style="display:block;font-weight:600;margin-bottom:8px;color:#1a1a1a;">Email Address *</label>
                                <input type="email" name="email" required placeholder="Enter your email" class="form-control" style="height:48px;border-radius:10px;">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label style="display:block;font-weight:600;margin-bottom:8px;color:#1a1a1a;">Phone Number *</label>
                                <input type="tel" name="phone" required placeholder="Enter your phone number" class="form-control" style="height:48px;border-radius:10px;">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label style="display:block;font-weight:600;margin-bottom:8px;color:#1a1a1a;">Service Type *</label>
                                <select name="service" required class="form-control" style="height:48px;border-radius:10px;">
                                    <option value="">Select a service</option>
                                    <option value="tempo">Tempo Traveller</option>
                                    <option value="bus">Bus Rental</option>
                                    <option value="urbania">Force Urbania</option>
                                    <option value="car">Car Rental</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label style="display:block;font-weight:600;margin-bottom:8px;color:#1a1a1a;">Travel Date *</label>
                            <input type="date" name="travel_date" required class="form-control" style="height:48px;border-radius:10px;">
                        </div>
                        <div class="mb-3">
                            <label style="display:block;font-weight:600;margin-bottom:8px;color:#1a1a1a;">Number of Passengers *</label>
                            <input type="number" name="passengers" min="1" required placeholder="How many people?" class="form-control" style="height:48px;border-radius:10px;">
                        </div>
                        <div class="mb-3">
                            <label style="display:block;font-weight:600;margin-bottom:8px;color:#1a1a1a;">Message *</label>
                            <textarea name="message" required placeholder="Tell us about your travel requirements..." rows="5" class="form-control" style="border-radius:10px;"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;padding:14px;border-radius:10px;background:linear-gradient(135deg,#03adee,#ec2128);border:none;font-weight:600;">Submit Message</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="internal-showcase" style="margin-top:34px;">
            <h3 class="section-title" style="margin-bottom:10px;">Our Travel Experience in Action</h3>
            <p class="section-subtitle mb-4">Reliable vehicles, comfortable seating, and smooth travel management for every booking type.</p>
            <div class="internal-showcase-grid">
                <div class="internal-showcase-item"><img src="assets/images/tempo-vraveller-alternative.jpg" alt="Travel service showcase 1"></div>
                <div class="internal-showcase-item"><img src="assets/images/bus-banner.jpg" alt="Travel service showcase 2"></div>
                <div class="internal-showcase-item"><img src="assets/images/car-banner.jpg" alt="Travel service showcase 3"></div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>






