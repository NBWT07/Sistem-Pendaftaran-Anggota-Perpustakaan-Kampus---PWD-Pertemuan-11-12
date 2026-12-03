<?php
require_once __DIR__ . "/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="login-container">
        <form action="proses_login.php" method="post">
            <label>Username</label><br>
            <input type="text" name="username" maxlength="50" required autofocus id="username">

            <label>Password</label><br>
            <input type="password" name="password" maxlength="100" required id="password">

            <input type="submit" value="Login"
             style="background-color: #28784f; color: white; border: none; font-weight: bold; cursor: pointer;">
        </form>
    </div>

</body>
</html>
