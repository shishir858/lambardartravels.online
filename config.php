<?php
/**
 * Configuration File - Lambardar Travels Website
 * @author Professional Web Developer
 * @version 1.0
 */

// Database Configuration (if needed in future)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'lambardar_travels');

// Website Configuration
define('SITE_NAME', 'Lambardar Travels');
define('SITE_URL', 'https://lambardartravels.online');
define('SITE_DESCRIPTION', 'Premium Travel Services - Tempo Traveller, Bus Rental, Car Rental, Force Urbania');

// Contact Information
define('PHONE_PRIMARY', '+91 8053612169');
define('PHONE_SECONDARY', '+91 8923665169');
define('PHONE_TERTIARY', '+91 9759427431');
define('PHONE_QUATERNARY', '+91 9058298761');
define('EMAIL', 'lambardarr381@gmail.com');

// Business Addresses
define('MATHURA_ADDRESS', '10, BihariLal Plaza, New Bus Stand, Mathura - 281001');
define('BHARATPUR_ADDRESS', 'Shop 7, Hiradass Pvt Bus Stand, Bharatpur - 321001');

// Color Scheme
define('PRIMARY_COLOR', '#03adee');
define('SECONDARY_COLOR', '#ec2128');
define('DARK_COLOR', '#1a1a1a');
define('LIGHT_COLOR', '#f8f9fa');

// API Keys (if using any third-party services)
// define('GOOGLE_MAPS_KEY', 'YOUR_KEY_HERE');
// define('RECAPTCHA_SITE_KEY', 'YOUR_KEY_HERE');
// define('RECAPTCHA_SECRET_KEY', 'YOUR_KEY_HERE');

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session Configuration
session_start();

// Helper Functions
function get_phone() {
    return PHONE_PRIMARY;
}

function get_email() {
    return EMAIL;
}

function get_site_url() {
    return SITE_URL;
}

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validate_phone($phone) {
    $pattern = '/^(?:\+91)?(?:\d{10}|\d{3}[-.\s]?\d{3}[-.\s]?\d{4})$/';
    return preg_match($pattern, $phone);
}
?>



