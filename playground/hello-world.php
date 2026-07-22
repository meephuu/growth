<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>helloworld</title>
    <?php
        echo(<<<EOT
        <style>
            body {
                background-color: wheat;
            }
        </style>
EOT
        );
    ?>
</head>

<body>
    <?php
        $msg = 'Hello ' . $_GET['firstname'] . ' ' . $_GET['lastname'];
        echo('<h1>' . $msg . '</h1>');
        //echo('<script>alert("Hello")</script>');
    ?>
</body>

</html>