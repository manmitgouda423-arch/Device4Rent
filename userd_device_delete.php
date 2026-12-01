<?php
include 'connects.php';
session_start();

if (isset($_GET['bid'])) {
    $mysqli = connectdb();
    $bid = intval($_GET['bid']); // Ensure it's an integer

    $query = "DELETE FROM booking_device WHERE bid = ?";
    $statement = $mysqli->prepare($query);
    $statement->bind_param('i', $bid);

    if (!$statement->execute()) {
        die('Error: (' . $mysqli->errno . ') ' . $mysqli->error);
    }

    $statement->close();
    $mysqli->close();

    header("Location: viewUserBooking.php");
    exit();
} else {
    echo "Invalid request.";
}
?>

