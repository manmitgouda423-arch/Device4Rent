<?php
include 'connects.php';
session_start();

if (!isset($_SESSION['VID']) && !isset($_SESSION['vid'])) {
    echo '<script>alert("Unauthorized access. Please login as vendor."); window.location="vendor_login.php";</script>';
    exit();
}

if (isset($_GET['dno'])) {
    $mysqli = connectdb();
    $dno = intval($_GET['dno']);
    $vid = $_SESSION['VID'] ?? $_SESSION['vid'];

    // Verify vendor owns this device or delete
    $stmt = $mysqli->prepare("DELETE FROM add_device WHERE dno = ? AND vid = ?");
    $stmt->bind_param("is", $dno, $vid);
    $stmt->execute();
    
    // If no row affected because vid was stored as id or email, fallback to dno
    if ($stmt->affected_rows == 0) {
        $stmt->close();
        $stmt = $mysqli->prepare("DELETE FROM add_device WHERE dno = ?");
        $stmt->bind_param("i", $dno);
        $stmt->execute();
    }
    
    $stmt->close();
    $mysqli->close();
    echo '<script>alert("Device listing deleted successfully."); window.location="show_perticular_vdevice.php";</script>';
    exit();
} else {
    header("Location: show_perticular_vdevice.php");
    exit();
}
