<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Validate form submission
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

// Sanitize and validate input data
$name = trim(htmlspecialchars($_POST['name'] ?? ''));
$email = trim(htmlspecialchars($_POST['email'] ?? ''));
$phone = trim(htmlspecialchars($_POST['phone'] ?? ''));
$service = trim(htmlspecialchars($_POST['service'] ?? ''));
$travel_date = trim(htmlspecialchars($_POST['travel_date'] ?? ''));
$passengers = intval($_POST['passengers'] ?? 0);
$message = trim(htmlspecialchars($_POST['message'] ?? ''));

// Validation
$errors = [];

if (empty($name)) {
    $errors[] = "Full name is required";
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Valid email address is required";
}

if (empty($phone)) {
    $errors[] = "Phone number is required";
} else if (!preg_match('/^[0-9\+\-\(\) ]+$/', $phone)) {
    $errors[] = "Invalid phone number";
}

if (empty($service)) {
    $errors[] = "Service type is required";
}

if (empty($travel_date)) {
    $errors[] = "Travel date is required";
}

if ($passengers <= 0) {
    $errors[] = "Number of passengers must be greater than 0";
}

if (empty($message)) {
    $errors[] = "Message is required";
}

// If there are validation errors
if (!empty($errors)) {
    session_start();
    $_SESSION['errors'] = $errors;
    $_SESSION['form_data'] = $_POST;
    header('Location: contact.php');
    exit;
}

// Email configuration
$to = "info@lambardartravels.online"; // Change to your email
$reply_to = $email;
$subject = "New Contact Form Submission from Lambardar Travels Website";

// Service type display
$service_display = [
    'tempo' => 'Tempo Traveller',
    'bus' => 'Bus Rental',
    'urbania' => 'Force Urbania',
    'car' => 'Car Rental',
    'other' => 'Other'
];
$service_name = $service_display[$service] ?? $service;

// Email body
$email_body = "
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { background-color: #f4f4f4; padding: 20px; }
        .content { background-color: #fff; padding: 20px; border-radius: 5px; }
        .header { border-bottom: 3px solid #03adee; padding-bottom: 10px; margin-bottom: 20px; }
        .field { margin-bottom: 15px; }
        .label { font-weight: bold; color: #03adee; }
        .footer { margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class=\"container\">
        <div class=\"content\">
            <div class=\"header\">
                <h2>New Contact Form Submission</h2>
            </div>
            
            <div class=\"field\">
                <span class=\"label\">Full Name:</span><br>
                " . htmlspecialchars($name) . "
            </div>
            
            <div class=\"field\">
                <span class=\"label\">Email:</span><br>
                " . htmlspecialchars($email) . "
            </div>
            
            <div class=\"field\">
                <span class=\"label\">Phone Number:</span><br>
                " . htmlspecialchars($phone) . "
            </div>
            
            <div class=\"field\">
                <span class=\"label\">Service Type:</span><br>
                " . $service_name . "
            </div>
            
            <div class=\"field\">
                <span class=\"label\">Travel Date:</span><br>
                " . htmlspecialchars($travel_date) . "
            </div>
            
            <div class=\"field\">
                <span class=\"label\">Number of Passengers:</span><br>
                " . $passengers . "
            </div>
            
            <div class=\"field\">
                <span class=\"label\">Message:</span><br>
                " . nl2br(htmlspecialchars($message)) . "
            </div>
            
            <div class=\"footer\">
                <p>This is an automated message from Lambardar Travels website.</p>
                <p>Reply-to: " . htmlspecialchars($email) . "</p>
                <p>Submitted at: " . date('Y-m-d H:i:s') . "</p>
            </div>
        </div>
    </div>
</body>
</html>
";

// Email headers
$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=UTF-8\r\n";
$headers .= "From: <noreply@lambardartravels.online>\r\n";
$headers .= "Reply-To: " . $reply_to . "\r\n";

// Send email
$email_sent = @mail($to, $subject, $email_body, $headers);

// Start session and set success message
session_start();
if ($email_sent) {
    $_SESSION['success'] = "Thank you! Your message has been received. We will contact you soon.";
} else {
    $_SESSION['errors'] = ["An error occurred while processing your request. Please try again."];
    $_SESSION['form_data'] = $_POST;
}

// Redirect back to contact page
header('Location: contact.php');
exit;
?>



