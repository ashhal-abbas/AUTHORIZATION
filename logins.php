  <?php

  session_start();

  include('includes/dbs.php');

  if($_SERVER["REQUEST_METHOD"] == "POST"){
  $email = $_POST['email'];
    $password = $_POST['pass'];



  $sql = $conn->query("SELECT * FROM auth where email = '$email'");




  if($sql && $sql->num_rows == 1){
    $userrow =   $sql->fetch_assoc();


  if($password==$userrow['pass']){
      $_SESSION['email'] = $userrow['email'];
      $_SESSION['role'] = $userrow['role'];



if($userrow['role'] == 'user')
{
  header('location: userpage.php');
}
else{
  header("location: index2.html");
}



    exit;
  } else {
            echo "<script>alert('Invalid password!');</script>";
        }
    } else {
        echo "<script>alert('Email not found!'); </script>";
    }

  }

  ?>