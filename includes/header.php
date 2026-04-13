<?php
session_start();
$pageTitle    = isset($pageTitle)    ? $pageTitle    : 'Lambardar Travels – Tempo Traveller, Bus & Car Rental in Mathura';
$pageDesc     = isset($pageDesc)     ? $pageDesc     : 'Lambardar Travels offers affordable tempo traveller, bus rental, car rental and Force Urbania services in Mathura, Vrindavan, Agra and Bharatpur. Book now!';
$pageKeywords = isset($pageKeywords) ? $pageKeywords : 'tempo traveller mathura, bus rental mathura, car rental mathura, force urbania mathura, lambardar travels, travel agency mathura';
$canonicalUrl = isset($canonicalUrl) ? $canonicalUrl : 'https://lambardartravels.online/';
$ogImage      = isset($ogImage)      ? $ogImage      : 'https://lambardartravels.online/assets/images/tempo-traveller-banner.jpg';
$currentPage  = basename($_SERVER['PHP_SELF']);
$isIndexPage  = ($currentPage === 'index.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($pageDesc); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($pageKeywords); ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Lambardar Travels">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl); ?>">
    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDesc); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($ogImage); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($canonicalUrl); ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Lambardar Travels">
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($pageDesc); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($ogImage); ?>">
    <!-- External Stylesheets -->
    <?php if ($isIndexPage): ?>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <?php else: ?>
        <link rel="stylesheet" href="assets/css/bootstrap.css?v=20260413-5">
    <?php endif; ?>
    <link rel="stylesheet" href="assets/css/fonts.css?v=20260413-5">
    <link rel="stylesheet" href="assets/css/styles.css?v=20260413-5">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
</head>
<body class="<?php echo $isIndexPage ? 'page-home' : 'page-inner'; ?>">
    <!-- Messages Container -->
    <?php if (isset($_SESSION['success'])): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 15px 20px; margin: 10px 0; border-radius: 5px; border-left: 5px solid #28a745; display: flex; justify-content: space-between; align-items: center;">
            <span><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($_SESSION['success']); ?></span>
            <button onclick="this.parentElement.style.display='none';" style="background: none; border: none; color: #155724; font-size: 20px; cursor: pointer;">&times;</button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 15px 20px; margin: 10px 0; border-radius: 5px; border-left: 5px solid #dc3545;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <i class="fas fa-exclamation-circle"></i> <strong>Please correct the following errors:</strong>
                    <ul style="margin: 10px 0 0 20px; padding: 0;">
                        <?php foreach ($_SESSION['errors'] as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <button onclick="this.parentElement.parentElement.style.display='none';" style="background: none; border: none; color: #721c24; font-size: 20px; cursor: pointer; margin-top: 5px;">&times;</button>
            </div>
        </div>
        <?php unset($_SESSION['errors']); ?>
    <?php endif; ?>
    
    <!-- TOP HEADER BAR -->
    <div class="top-header">
        <div class="top-header-content">
                <div class="top-header-left">
                    <a href="tel:+918053612169" class="top-header-item top-header-phone">
                        <i class="fas fa-phone"></i>
                        <span class="top-header-text">+91 8053612169</span>
                    </a>
                    <a href="mailto:lambardarr381@gmail.com" class="top-header-item top-header-email">
                        <i class="fas fa-envelope"></i>
                        <span class="top-header-text">lambardarr381@gmail.com</span>
                    </a>
                    <div class="top-header-item top-header-hours">
                        <i class="fas fa-clock"></i>
                        <span class="top-header-text">Mon - Sun: 6:00 AM - 10:00 PM</span>
                    </div>
                </div>
                <div class="top-header-right">
                    <a href="https://facebook.com" target="_blank" class="social-icon" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://wa.me/918053612169" target="_blank" class="social-icon" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    <a href="https://instagram.com" target="_blank" class="social-icon" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://twitter.com" target="_blank" class="social-icon" title="Twitter"><i class="fab fa-twitter"></i></a>
                </div>
        </div>
    </div>

    <!-- NAVIGATION -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <a class="navbar-brand" href="index.php">
                <img src="assets/images/logo1.png" alt="Lambardar Travels Logo">
            </a>
            <button class="navbar-toggler" type="button" id="menuToggler" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="services.php" id="servicesDropdown" role="button" data-bs-toggle="dropdown" data-toggle="dropdown" aria-expanded="false">Services <i class="fas fa-chevron-down dropdown-icon"></i></a>
                        <ul class="dropdown-menu" aria-labelledby="servicesDropdown">
                            <li><a class="dropdown-item" href="tempo-traveller-mathura.php">Tempo Traveller</a></li>
                            <li><a class="dropdown-item" href="bus-rental-mathura.php">Bus Rental</a></li>
                            <li><a class="dropdown-item" href="force-urbania-mathura.php">Force Urbania</a></li>
                            <li><a class="dropdown-item" href="car-rental-mathura.php">Car Rental</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="index.php#cities" id="citiesDropdown" role="button" data-bs-toggle="dropdown" data-toggle="dropdown" aria-expanded="false">Cities <i class="fas fa-chevron-down dropdown-icon"></i></a>
                        <ul class="dropdown-menu" aria-labelledby="citiesDropdown">
                            <li><a class="dropdown-item" href="mathura.php">Mathura</a></li>
                            <li><a class="dropdown-item" href="vrindavan.php">Vrindavan</a></li>
                            <li><a class="dropdown-item" href="agra.php">Agra</a></li>
                            <li><a class="dropdown-item" href="bharatpur.php">Bharatpur</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="fleet.php">Fleet</a></li>
                    <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>
                <div class="nav-contact ms-lg-4 mt-3 mt-lg-0">
                    <a href="tel:+918053612169" class="btn-call-now">Call Now</a>
                </div>
            </div>
    </nav>

    <!-- LEFT SIDE DRAWER MENU (Mobile) -->
    <div class="mobile-drawer" id="mobileDrawer">
        <div class="drawer-header">
            <h5>Menu</h5>
            <button class="drawer-close" id="drawerClose"><i class="fas fa-times"></i></button>
        </div>
        <div class="drawer-content">
            <a href="index.php" class="drawer-item">Home</a>
            <a href="about.php" class="drawer-item">About</a>
            <div class="drawer-submenu">
                <button class="drawer-item drawer-toggle" data-target="services-menu">
                    Services <i class="fas fa-chevron-right"></i>
                </button>
                <div class="drawer-menu" id="services-menu">
                    <a href="tempo-traveller-mathura.php" class="drawer-item drawer-sub">Tempo Traveller</a>
                    <a href="bus-rental-mathura.php" class="drawer-item drawer-sub">Bus Rental</a>
                    <a href="force-urbania-mathura.php" class="drawer-item drawer-sub">Force Urbania</a>
                    <a href="car-rental-mathura.php" class="drawer-item drawer-sub">Car Rental</a>
                </div>
            </div>
            <div class="drawer-submenu">
                <button class="drawer-item drawer-toggle" data-target="cities-menu">
                    Cities <i class="fas fa-chevron-right"></i>
                </button>
                <div class="drawer-menu" id="cities-menu">
                    <a href="mathura.php" class="drawer-item drawer-sub">Mathura</a>
                    <a href="vrindavan.php" class="drawer-item drawer-sub">Vrindavan</a>
                    <a href="agra.php" class="drawer-item drawer-sub">Agra</a>
                    <a href="bharatpur.php" class="drawer-item drawer-sub">Bharatpur</a>
                </div>
            </div>
            <a href="fleet.php" class="drawer-item">Fleet</a>
            <a href="gallery.php" class="drawer-item">Gallery</a>
            <a href="blog.php" class="drawer-item">Blog</a>
            <a href="contact.php" class="drawer-item">Contact</a>
        </div>
        <div class="drawer-footer">
            <a href="tel:+918053612169" class="drawer-cta">
                <i class="fas fa-phone"></i> Call Now: +91 8053612169
            </a>
        </div>
    </div>

    <!-- DRAWER BACKDROP (Mobile) -->
    <div class="drawer-backdrop" id="drawerBackdrop"></div>

    <?php if ($isIndexPage): ?>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php else: ?>
        <script src="assets/js/jquery-1.11.3.js?v=20260413-5"></script>
        <script src="assets/js/bootstrap.js?v=20260413-5"></script>
    <?php endif; ?>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // Sticky header on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Mobile drawer menu functionality
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggler = document.getElementById('menuToggler');
            const mobileDrawer = document.getElementById('mobileDrawer');
            const drawerBackdrop = document.getElementById('drawerBackdrop');
            const drawerClose = document.getElementById('drawerClose');
            const drawerItems = document.querySelectorAll('.drawer-item');
            const drawerToggles = document.querySelectorAll('.drawer-toggle');

            // Open drawer
            if (menuToggler && mobileDrawer && drawerBackdrop) {
                menuToggler.addEventListener('click', function() {
                    mobileDrawer.classList.add('open');
                    drawerBackdrop.classList.add('open');
                    document.body.style.overflow = 'hidden';
                });
            }

            // Close drawer
            function closeDrawer() {
                mobileDrawer.classList.remove('open');
                drawerBackdrop.classList.remove('open');
                document.body.style.overflow = 'auto';
            }

            if (drawerClose) {
                drawerClose.addEventListener('click', closeDrawer);
            }
            if (drawerBackdrop) {
                drawerBackdrop.addEventListener('click', closeDrawer);
            }

            // Close drawer when link clicked
            drawerItems.forEach(item => {
                if (!item.classList.contains('drawer-toggle')) {
                    item.addEventListener('click', closeDrawer);
                }
            });

            // Toggle submenu
            drawerToggles.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = this.getAttribute('data-target');
                    const menu = document.getElementById(target);
                    menu.classList.toggle('active');
                    this.classList.toggle('active');
                });
            });
        });

        // Close navigation collapse when a link is clicked (desktop dropdown)
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.navbar-collapse .nav-link, .dropdown-item');
            const navbarToggler = document.querySelector('.navbar-toggler');

            navLinks.forEach(link => {
                if (!link.classList.contains('dropdown-toggle')) {
                    link.addEventListener('click', function() {
                        const navbarCollapse = document.querySelector('.navbar-collapse');
                        if (navbarCollapse && navbarCollapse.classList.contains('show')) {
                            navbarToggler.click();
                        }
                    });
                }
            });
        });

        // Conditional Swiper: mobile always, desktop only when cards > 4
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Swiper === 'undefined') {
                return;
            }

            const sectionConfigs = [
                { selector: '.services-swiper', pagination: '.services-swiper-pagination' },
                { selector: '.vehicles-swiper', pagination: '.vehicles-swiper-pagination' },
                { selector: '.destinations-swiper', pagination: '.destinations-swiper-pagination' },
                { selector: '.gallery-swiper', pagination: '.gallery-swiper-pagination', continuous: true, speed: 6000, delay: 1 },
                { selector: '.blog-swiper', pagination: '.blog-swiper-pagination', desktopCols: 3 }
            ];

            function syncSectionSwipers() {
                const isMobile = window.matchMedia('(max-width: 991px)').matches;

                sectionConfigs.forEach(function(cfg) {
                    const el = document.querySelector(cfg.selector);
                    if (!el) {
                        return;
                    }

                    const slideCount = el.querySelectorAll('.swiper-slide').length;
                    const shouldInit = isMobile || slideCount > 4;

                    if (shouldInit && !el.swiper) {
                        const isContinuous = !!cfg.continuous;

                        new Swiper(el, {
                            slidesPerView: isContinuous ? 1.2 : 1.12,
                            spaceBetween: 12,
                            speed: cfg.speed || 1000,
                            loop: slideCount > 1,
                            loopAdditionalSlides: isContinuous ? slideCount : 0,
                            freeMode: isContinuous,
                            freeModeMomentum: false,
                            watchSlidesProgress: isContinuous,
                            allowTouchMove: isContinuous ? false : true,
                            autoplay: {
                                delay: cfg.delay || 4200,
                                disableOnInteraction: false,
                                pauseOnMouseEnter: isContinuous ? false : true,
                                waitForTransition: isContinuous ? false : true
                            },
                            pagination: {
                                el: el.querySelector(cfg.pagination),
                                clickable: true
                            },
                            breakpoints: {
                                992: {
                                    slidesPerView: isContinuous ? 4.2 : (cfg.desktopCols || 4),
                                    spaceBetween: 20
                                }
                            }
                        });
                    }

                    if (!shouldInit && el.swiper) {
                        el.swiper.destroy(true, true);
                    }
                });
            }

            syncSectionSwipers();

            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(syncSectionSwipers, 180);
            });
        });

    </script>
