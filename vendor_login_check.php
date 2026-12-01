<?php
session_start();
include 'connects.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = test_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        jsAlertAndGoBack("Invalid email format.");
    }

    $mysqli = connectdb();

    // ✅ FIXED: Correct SQL and binding
    $stmt = $mysqli->prepare("SELECT * FROM vendor_registration WHERE email = ?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
	
    $result = $stmt->get_result();
    if ($user = $result->fetch_assoc()) {
        if (password_verify ($password,$user['password'])) {
			$_SESSION['VID']=$email;
			$_SESSION['vid']=$email;
            $_SESSION['user'] =[
            'name'=>$user['name'],
            'email'=>$user['email']
        ];
        
            echo '<script>alert("Login successful!"); window.location="vendor_dashboard.php";</script>';
        } else {
            jsAlertAndGoBack("Incorrect password.");
        }
    } else {
        jsAlertAndGoBack("No account found with that email.");
    }

    $stmt->close();
    $mysqli->close();
}

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

function jsAlertAndGoBack($message) {
    echo "<script>alert('" . addslashes($message) . "'); window.history.back();</script>";
    exit();
}
?>
