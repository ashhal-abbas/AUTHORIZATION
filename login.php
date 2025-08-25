<?php
include('logins.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>LOGIN</h1>
    <form action="logins.php" method="POST">

        <label for="email">email</label>
        <input type="email" name="email">
<br>
<br>
        <label for="pass">pass</label>
        <input type="password" name="pass">
<br>
<br>
        <button type="submit">SUMBIT</button>
    </form>
</body>
</html>