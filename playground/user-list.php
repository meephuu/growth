<?php
    session_start();

    if (empty($_SESSION['Username'])) {
        header('location: login.php');
        exit();
    }

    require_once('menu.php');

    $connection = new mysqli('localhost', 'root', '', 'senior_project',);
    $sql = <<<EOT
    SELECT UserID, Username, Email, RegisterDate
    FROM user

EOT;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User list</title>
    <style>
        th, td {
            border: 1px solid black;
        }
    </style>
</head>
<body>
    <?= $menu ?>
    <h1>User list</h1>
    <table>
    <tr>
        <th>UserID</th>
        <th>Username</th>
        <th>Email</th>
        <th>RegisterDate</th>
        <th>Action</th>
    </tr>
    <?php
        $result = $connection->query($sql);
        while ($record = $result->fetch_object()) {
            echo(<<<EOT
            <tr>
                <td>{$record->UserID}</td>
                <td>{$record->Username}</td>
                <td>{$record->Email}</td>
                <td>{$record->RegisterDate}</td>
                <td>
                    <a href="javascript:myConfirm('user-delete.php?UserID={$record->UserID}')">🗑️</a>
                    <a href="user-update.php?UserID={$record->UserID}">📝</a>
                </td>
            </tr>
EOT);            
        }
    ?>
    </table>
    <a href="user-insert.php">➕Add new user</a>
    <script>
        function myConfirm(url) {
            if (confirm('Are you sure?') == true) {
                window.location.href = url;
            } 
        }
    </script>
</body>
</html>
