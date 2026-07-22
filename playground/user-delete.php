<?php
    session_start();
    if (empty($_SESSION['Username'])) {
        header('location: login.php');
        exit();
    }

    $connection = new mysqli('localhost', 'root', '', 'senior_project',);
    $sql = <<<EOT
    DELETE FROM user
    WHERE UserID = {$_GET['UserID']}
EOT;

$connection->query($sql);

// echo($connection->affected_rows . ' row deleted.')

header('location: user-list.php')

//     echo(<<<EOT
//         <p>You are deleting user {$_GET['UserID']}</p>
// EOT);
?>