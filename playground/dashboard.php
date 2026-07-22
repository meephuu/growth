<?php
    session_start();

    if (empty($_SESSION['Username'])) {
        // echo('<h1>Please log in before view this page</h1>');
        header('location: login.php');
        exit();
    }

    require_once('menu.php');
    // include
    // include_once
    // require
    // require_once
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <?= $menu ?>
    <?php
        echo('<h1>' . $_SESSION['Username'] . '</h1>');
    ?>
</body>
</html>