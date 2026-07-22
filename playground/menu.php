<?php
if (empty($_SESSION['Username'])) {
    $menu = '';
}
else {
    $menu = <<<EOT
    <div style="text-align:right;background-color:grey;">
        <h2>{$_SESSION['Username']}</h2>
        <a href="logout.php">Log out</a>
    </div>
    <div style="background-color:lightgrey;">
        <a href="dashboard.php">Dashboard</a>
        <a href="user-list.php">Userlist</a>
    </div>
EOT; 
}
// echo($menu);
?>

