<?php
    session_start();

    if ($_SESSION['Username']) {
        session_destroy();
    }

    header('location: login.php');

?>