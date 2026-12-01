<?php
session_start();
include 'connects.php';

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if(isset($_GET['f_id'])) {
    $f_id = test_input($_GET['f_id']);
    $mysqli = connectdb();

    $query = "DELETE FROM user_feedback WHERE f_id=?";
    $statement = $mysqli->prepare($query);
    $statement->bind_param('i', $f_id);

    if(!$statement->execute()){
        die('Error : ('. $mysqli->errno .') '. $mysqli->error);
    }

    // Redirect back to feedback list
    header("Location: view_user_feedback.php");
    exit;
}





?>

