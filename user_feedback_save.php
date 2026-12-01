<?php
session_start();
include 'connects.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // CSRF validation
   
   

    // Sanitize
    $email = test_input($_POST['email'] ?? '');
    $name = test_input($_POST['name'] ?? '');
    $rating = test_input($_POST['rating'] ?? '');
    $message = test_input($_POST['message'] ?? '');
    
    // Validation
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        jsAlertAndGoBack("Invalid email address.");
    }

    if (empty($name) || !preg_match("/^[A-Za-z\s]+$/", $name)) {
        jsAlertAndGoBack("Name must contain only letters and spaces.");
    }

    if (empty($rating)) {
        jsAlertAndGoBack("rating  is required.");
    }
    if (empty($message)) {
        jsAlertAndGoBack("message is required.");
    }

    // DB check
    $mysqli = connectdb();

    // Hash and insert
    $stmt = $mysqli->prepare("INSERT INTO user_feedback (email, name,rating,message) VALUES (?, ?,?, ?)");
    if (!$stmt) {
        log_error("Prepare failed: " . $mysqli->error);
        jsAlertAndRedirect("Internal error. Try again later.", "user_feedback_form.php");
    }

    $stmt->bind_param("ssss", $email, $name,$rating, $message);
    if ($stmt->execute()) {
        unset($_SESSION['csrf_token']);
        echo '<script>alert("Feedback Submited successful!"); window.location="userdashboard.php";</script>';
    } else {
        log_error("Insert failed: " . $stmt->error);
        jsAlertAndGoBack("Failed to Submit. Try again.");
    }

    $stmt->close();
    $mysqli->close();
}

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

function log_error($message) {
    $logFile = __DIR__ . '/error_log.txt';
    error_log("[" . date('Y-m-d H:i:s') . "] " . $message . "\n", 3, $logFile);
}

function jsAlertAndGoBack($message) {
    echo "<script>alert('" . addslashes($message) . "'); window.history.back();</script>";
    exit();
}

function jsAlertAndRedirect($message, $location) {
    echo "<script>alert('" . addslashes($message) . "'); window.location='$location';</script>";
    exit();
}
?>

