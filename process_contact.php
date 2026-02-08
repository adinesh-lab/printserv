<?php
/**
 * Contact Form Processing - Jaiwin Offset
 * Handles form validation, sanitization, and database storage
 */

header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Include database configuration
require_once 'config/db.php';

// Initialize response
$response = [
    'success' => false,
    'message' => 'An error occurred. Please try again.'
];

try {
    // Get POST data
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $phone = isset($_POST['phone']) ? $_POST['phone'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $message = isset($_POST['message']) ? $_POST['message'] : '';

    // Trim whitespace
    $name = trim($name);
    $phone = trim($phone);
    $email = trim($email);
    $message = trim($message);

    // Validate required fields
    if (empty($name) || empty($phone) || empty($email) || empty($message)) {
        throw new Exception('All fields are required');
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email address');
    }

    // Sanitize phone - remove special characters and validate length
    $phone_sanitized = preg_replace('/[^0-9+\-\s]/', '', $phone);
    if (strlen(preg_replace('/[^0-9]/', '', $phone_sanitized)) < 10 || strlen(preg_replace('/[^0-9]/', '', $phone_sanitized)) > 12) {
        throw new Exception('Invalid phone number (10-12 digits required)');
    }

    // Validate message length
    if (strlen($message) < 10) {
        throw new Exception('Message must be at least 10 characters long');
    }

    // Sanitize inputs to prevent XSS
    $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $phone = htmlspecialchars($phone_sanitized, ENT_QUOTES, 'UTF-8');
    $message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

    // Get client IP
    $ip_address = $_SERVER['REMOTE_ADDR'];
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    $ip_address = htmlspecialchars($ip_address, ENT_QUOTES, 'UTF-8');

    // Prepare SQL statement with parameterized query to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, phone, email, message, ip_address) VALUES (?, ?, ?, ?, ?)");

    if ($stmt === false) {
        throw new Exception('Database error: ' . $conn->error);
    }

    // Bind parameters
    // s = string type parameter
    $stmt->bind_param("sssss", $name, $phone, $email, $message, $ip_address);

    // Execute statement
    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Thank you! Your message has been sent successfully. We will get back to you soon.';

        // Optional: Send confirmation email
        sendConfirmationEmail($email, $name);

        // Optional: Send admin notification email
        sendAdminNotification($name, $email, $phone, $message);

        http_response_code(200);
    } else {
        throw new Exception('Failed to save message: ' . $stmt->error);
    }

    $stmt->close();

} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
    http_response_code(400);
}

// Close database connection
$conn->close();

// Send JSON response
echo json_encode($response);
exit;

/**
 * Send confirmation email to client
 */
function sendConfirmationEmail($email, $name) {
    try {
        $to = $email;
        $subject = "Message Received - Jaiwin Offset";
        
        $body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #1e3c72, #2d5c9e); color: #fff; padding: 20px; border-radius: 5px 5px 0 0; }
                .body { background: #f9f9f9; padding: 20px; }
                .footer { background: #1e3c72; color: #fff; padding: 15px; text-align: center; border-radius: 0 0 5px 5px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Thank You for Contacting Jaiwin Offset!</h2>
                </div>
                <div class='body'>
                    <p>Dear $name,</p>
                    <p>We have received your message and appreciate you reaching out to us.</p>
                    <p>Our team will review your inquiry and get back to you as soon as possible, usually within 24-48 hours.</p>
                    <p>If you have any urgent concerns, please feel free to call us at:</p>
                    <p>
                        <strong>+91 9843 119 592</strong><br>
                        <strong>+91 9942 885 730</strong>
                    </p>
                    <p>Best regards,<br>Jaiwin Offset Team</p>
                </div>
                <div class='footer'>
                    <p>&copy; 2026 Jaiwin Offset. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";

        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
        $headers .= "From: jaiwin587@gmail.com" . "\r\n";

        mail($to, $subject, $body, $headers);
    } catch (Exception $e) {
        error_log("Email sending failed: " . $e->getMessage());
    }
}

/**
 * Send admin notification email
 */
function sendAdminNotification($name, $email, $phone, $message) {
    try {
        $admin_email = "jaiwin587@gmail.com";
        $subject = "New Contact Form Submission - Jaiwin Offset";

        $body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                table { width: 100%; border-collapse: collapse; }
                td { padding: 10px; border: 1px solid #ddd; }
                .label { background: #f0f0f0; font-weight: bold; width: 30%; }
            </style>
        </head>
        <body>
            <div class='container'>
                <h2>New Contact Form Submission</h2>
                <table>
                    <tr>
                        <td class='label'>Name:</td>
                        <td>$name</td>
                    </tr>
                    <tr>
                        <td class='label'>Email:</td>
                        <td><a href='mailto:$email'>$email</a></td>
                    </tr>
                    <tr>
                        <td class='label'>Phone:</td>
                        <td><a href='tel:$phone'>$phone</a></td>
                    </tr>
                    <tr>
                        <td class='label'>Message:</td>
                        <td>$message</td>
                    </tr>
                    <tr>
                        <td class='label'>Timestamp:</td>
                        <td>" . date('Y-m-d H:i:s') . "</td>
                    </tr>
                </table>
            </div>
        </body>
        </html>
        ";

        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
        $headers .= "From: " . $email . "\r\n";

        mail($admin_email, $subject, $body, $headers);
    } catch (Exception $e) {
        error_log("Admin email notification failed: " . $e->getMessage());
    }
}
?>
