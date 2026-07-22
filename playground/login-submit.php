<?php
session_start();

if (empty($_POST)) {
    echo('$@#@$@%');
    exit();
}
// print_r($_POST);
$username = $_POST['Username'];
$password = $_POST['Password'];

$connection = new mysqli('localhost', 'root', '', 'senior_project',);
// print_r($connection);

// 1. unsecure: SQL injection
// $sql = <<<PHU
//     SELECT Username, Email, RegisterDate
//     FROM `user`
//     WHERE Username = '{$username}' AND Password = MD5('{$password}');
// PHU;

// $result = $connection->query($sql);

// 2. secure: SQL injection proof
$sql = <<<PHU
    SELECT Username, Email, RegisterDate
    FROM `user`
    WHERE Username = ? AND Password = MD5(?);
PHU;
$statement = $connection->prepare($sql);
$statement->bind_param('ss', $username, $password);
$statement->execute();
$result = $statement->get_result();

// print_r($result);

if ($result->num_rows > 0) {
    $user = $result->fetch_object();
    $email = $user->Email;
    $registerDate = $user->RegisterDate;
    $_SESSION['Username'] = $user->Username;
    $_SESSION['Email'] = $user->Email;
    header('location: login.php');
    exit();
}
else {
    echo('Invalid Username or Password');
}

?>
