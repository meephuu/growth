<?php
$connection = new mysqli('localhost', 'root', '', 'senior_project',);
// print_r($connection);

$sql = <<<PHU
    SELECT Username
    FROM `user`
    WHERE Username = 'mepu' AND Password = MD5('app181924');
PHU;

$result = $connection->query($sql);
print_r($result);
if ($result->num_rows > 0) {
    echo('Welcome');
}
else {
    echo('Invalid Username or Password');
}


// SELECT Username
// FROM `user`
// WHERE Username = 'mepu' AND Password = MD5('app181924');

?>