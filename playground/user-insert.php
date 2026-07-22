<?php
    session_start();

    if (empty($_SESSION['Username'])) {
        header('location: login.php');
        exit();
    }

    require_once('config.php');

    if (!empty($_POST)) {
        $connection = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

        $sql = <<<EOT
        INSERT INTO user (Username, Password, Email)
        VALUES (?, MD5(?), ?)
        EOT;
        $statement = $connection->prepare($sql);
        $statement->bind_param('sss', $_POST['Username'], $_POST['Password'], $_POST['Email']);
        $statement->execute();

        header('location: user-list.php');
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
    <title>Add new user</title>
</head>
<body>
    <?= $menu ?>
    <h1>Add new user</h1>
    <form action="user-insert.php" method="post">
        <div>
            <label for="Username">Username</label>
            <input type="text" id="Username" name="Username" placeholder="Username">
        </div>
        <div>
            <label for="Email">Email</label>
            <input type="text" id="Email" name="Email">
        </div>
        <div>
            <label for="Password">Password</label>
            <input type="password" id="Password" name="Password">
        </div>
        <div>
            <label for="ConfirmPassword">Confirm password</label>
            <input type="password" id="ConfirmPassword" name="ConfirmPassword">
        </div>
        <div>
            <input type="checkbox" id="Agree" name="Agree" value="1">
            <label for="Agree">I agree with term and condition</label>
        </div>
        <div>
            <button type="submit">Submit</button>
        </div>
    </form>

</body>
</html>