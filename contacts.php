
<?php
session_start();
include('includes/dbs.php');

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name = $_POST['uname'];
    $email = $_POST['uemail'];
    $message = $_POST['umsg'];


$conn->query("INSERT INTO contact (name, email, message) VALUES ('$name', '$email','$message');");
}
 ?>
 