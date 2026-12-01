<?php
session_start();
include 'connects.php';

// login confirm
if (!isset($_SESSION['VID']) && !isset($_SESSION['vid'])) {
    echo '<script>alert("Unauthorized access. Please login as vendor."); window.location="vendor_login.php";</script>';
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // CSRF validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        echo '<script>alert("Invalid request. Please reload the page."); window.location="device.php";</script>';
        exit();
    }

    function test_input($data) {
        return htmlspecialchars(stripslashes(trim($data)));
    }

    // Sanitize inputs
    $category = test_input($_POST['category'] ?? '');
    $dname    = test_input($_POST['dname'] ?? '');
    $company  = test_input($_POST['company'] ?? '');
    $dprice   = floatval($_POST['dprice'] ?? 0);

    // Validate image
    if (!isset($_FILES['dimage']) || $_FILES['dimage']['error'] !== UPLOAD_ERR_OK) {
        echo "<script>alert('Please upload a valid image.'); window.history.back();</script>";
        exit();
    }

    $file_tmp  = $_FILES['dimage']['tmp_name'];
    $file_name = basename($_FILES['dimage']['name']);
    $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed   = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($file_ext, $allowed)) {
        echo "<script>alert('Only JPG, JPEG, PNG, and GIF formats are allowed.'); window.history.back();</script>";
        exit();
    }

    // Check MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = finfo_file($finfo, $file_tmp);
    finfo_close($finfo);

    $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($mime, $allowed_mimes)) {
        echo "<script>alert('Uploaded file is not a valid image.'); window.history.back();</script>";
        exit();
    }

    // Size limit (2MB)
    if ($_FILES['dimage']['size'] > 2 * 1024 * 1024) {
        echo "<script>alert('File size should not exceed 2MB.'); window.history.back();</script>";
        exit();
    }

    // Upload image
    $upload_dir = "uploads/";
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
    $unique_name = uniqid("device_", true) . "." . $file_ext;
    $upload_path = $upload_dir . $unique_name;

    if (!move_uploaded_file($file_tmp, $upload_path)) {
        echo "<script>alert('Failed to move uploaded file.'); window.history.back();</script>";
        exit();
    }

    // Insert into DB
    $mysqli = connectdb();
    $stmt = $mysqli->prepare("INSERT INTO add_device (vid, category, dname, company, dprice, dimage) VALUES (?, ?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        echo "<script>alert('Database error.'); window.history.back();</script>";
        exit();
    }

    $vid = $_SESSION['VID'] ?? $_SESSION['vid'];
	
    $stmt->bind_param("ssssds", $vid, $category, $dname, $company, $dprice, $upload_path);

    if ($stmt->execute()) {
        unset($_SESSION['csrf_token']);
        echo '<script>alert("Device added successfully!"); window.location="vendor_dashboard.php";</script>';
    } else {
        echo '<script>alert("Failed to add device. Try again."); window.history.back();</script>';
    }

    $stmt->close();
    $mysqli->close();
}
?>
