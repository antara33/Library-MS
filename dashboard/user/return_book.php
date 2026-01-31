<?php

session_start();
include("../../db/connect.php");


if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != "Student" && $_SESSION['role'] != "Teacher")) {
    header("Location: ../../authentication/login.php");
    exit();
}


$user_id = $_SESSION['user_id'];
$book_id = isset($_GET['book_id']) ? $_GET['book_id'] : null;

if($book_id) {

    $return_date = date('Y-m-d H:i:s');

    $update_sql = "UPDATE issue 
                   SET return_date='$return_date' 
                   WHERE user_id='$user_id' AND book_id='$book_id' AND return_date IS NULL
                   LIMIT 1";

    if(mysqli_query($conn, $update_sql)) {
      
        mysqli_query($conn, "UPDATE book SET quantity = quantity + 1 WHERE book_id='$book_id'");
       
        header("Location: user_dashboard.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
} else {
    header("Location: user_dashboard.php");
    exit();
}
?>
