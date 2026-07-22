<?php
    session_start();
    if (!empty($_SESSION['Username'])) {
        header('location: dashboard.php');
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <form action="login-submit.php" method="post">
        <input type="text" name="Username" maxlength="12"><br>
        <input type="password" name="Password"><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>