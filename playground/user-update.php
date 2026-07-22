<?php
    session_start();

    if (empty($_SESSION['Username'])) {
        header('location: login.php');
        exit();
    }

    require_once('config.php');

    $connection = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

    if ($_POST) {
        $sql = <<<EOT
        UPDATE user
        SET Username = ?, Email = ?
        WHERE UserID = ?
EOT;
        $statement = $connection->prepare($sql);
        $statement->bind_param('ssi', $_POST['Username'], $_POST['Email'], $_POST['UserID']);
        $statement->execute();

        header('location: user-list.php');
        exit();
    }
    else if ($_GET['UserID']) {
        $sql = <<<EOT
        SELECT UserID, Username, Email
        FROM `user`
        WHERE UserID = ?
EOT;
        $statement = $connection->prepare($sql);
        $statement->bind_param('i', $_GET['UserID']);
        $statement->execute();
        $result = $statement->get_result();

        if($result->num_rows <= 0) {
            echo('User not found');
            exit();
        }
        
        $user = $result->fetch_object();

    }
    else {
        echo('!@%@^$@%');
        exit();
    }

    require_once('menu.php');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update user</title>
</head>
<body>
    <?= $menu ?>
    <h1>Update user</h1>
    <form action="user-update.php" method="post">
        <input type="hidden" name="UserID" value="<?= $user->UserID ?>">
        <div>
            <label for="Username">Username</label>
            <input type="text" id="Username" name="Username" placeholder="Username" value="<?= $user->Username ?>">
        </div>
        <div>
            <label for="Email">Email</label>
            <input type="text" id="Email" name="Email" value="<?= $user->Email ?>">
        </div>
        <div>
            <button type="submit">Submit</button>
        </div>
    </form>

</body>
</html>