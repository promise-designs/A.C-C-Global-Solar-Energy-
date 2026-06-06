<?php
// send_mail.php - Contact Form Handler for A.C C Global Solar Energy

// Set the recipient email (where messages will be sent)
$to = "your-email@example.com"; // 🔴 CHANGE THIS TO THE CLIENT'S EMAIL

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Collect and sanitize form data
    $name = htmlspecialchars(trim($_POST['name']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $email = !empty($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : "Not provided";
    $product = !empty($_POST['product']) ? htmlspecialchars(trim($_POST['product'])) : "Not specified";
    $message = htmlspecialchars(trim($_POST['message']));
    
    // Validate required fields
    if (empty($name) || empty($phone) || empty($message)) {
        header("Location: contact.html?status=error");
        exit;
    }
    
    // Email subject
    $subject = "New Website Inquiry from " . $name . " - A.C C Global Solar Energy";
    
    // Email body
    $email_body = "You have received a new message from your website contact form.\n\n";
    $email_body .= "Name: " . $name . "\n";
    $email_body .= "Phone: " . $phone . "\n";
    $email_body .= "Email: " . $email . "\n";
    $email_body .= "Product Interest: " . ucwords(str_replace('-', ' ', $product)) . "\n\n";
    $email_body .= "Message:\n" . $message . "\n\n";
    $email_body .= "Sent from: A.C C Global Solar Energy Website\n";
    $email_body .= "Date: " . date("Y-m-d H:i:s") . "\n";
    
    // Email headers
    $headers = "From: noreply@accglobalsolar.com\r\n";
    $headers .= "Reply-To: " . ($email !== "Not provided" ? $email : $phone . "@sms.local") . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
    // Send email
    if (mail($to, $subject, $email_body, $headers)) {
        // Success - redirect back with success message
        header("Location: contact.html?status=success");
        exit;
    } else {
        // Error - redirect back with error message
        header("Location: contact.html?status=error");
        exit;
    }
    
} else {
    // If someone tries to access this file directly
    header("Location: contact.html");
    exit;
}
                    
                    <!-- Success/Error Message -->
                    <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                        <div class="alert alert-success mb-4">
                            <i class="fa fa-check-circle mr-2"></i>Thank you! Your message has been sent successfully. We will contact you soon.
                        </div>
                    <?php elseif(isset($_GET['status']) && $_GET['status'] == 'error'): ?>
                        <div class="alert alert-danger mb-4">
                            <i class="fa fa-exclamation-circle mr-2"></i>Sorry, there was an error sending your message. Please try again or call us directly.
                        </div>
                    <?php endif; ?>

?>
