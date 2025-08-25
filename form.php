<?php
include('register.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>THIS IS CREATE ACCOUNT (NOT LOGIN)</h1>
    <form action="register.php" method="POST">
        <label for="name">Name</label>
        <input type="text" name="name">
<br>
<br>
        <label for="email">email</label>
        <input type="email" name="email">
<br>
<br>
        <label for="pass">pass</label>
        <input type="password" name="pass">
<br>
<br>
        <label for="role">Role:</label>
        <select name="role" id="role">
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
<br>
<br>
        <button type="submit">REGISTER</button>
    </form>
</body>
</html>