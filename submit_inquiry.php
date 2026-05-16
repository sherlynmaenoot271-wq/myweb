<?php

include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$wedding_date = $_POST['wedding_date'];
$message = $_POST['message'];

$sql = "INSERT INTO inquiries(name, email, wedding_date, message)
VALUES('$name', '$email', '$wedding_date', '$message')";

if(mysqli_query($conn, $sql)){
    echo "Inquiry Submitted Successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}

?>