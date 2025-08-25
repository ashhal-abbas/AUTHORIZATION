
 <?php
session_start();
include('includes/dbs.php');

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['pass'];
    $role = $_POST['role'];

$check = $conn->query(query: "SELECT * FROM auth WHERE email = '$email'");
if($check->num_rows > 0 ){
    echo"<script>alert('EMAIL EXISTS ⛔')</script>";
    exit;
}

$conn->query(query:  "INSERT INTO auth (name, email, pass,role) VALUES ('$name', '$email','$pass','$role');");

if($role == 'admin')
{
  header('location: index2.html');
}
else{
  header("location: userpage.php");
}

}
 ?>
 