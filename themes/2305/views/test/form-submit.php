<?php

// print_r($_POST);
// if (empty($_POST['Data1']) || empty($_POST['Data2'])) {
//     $message = 'Please fill all required field.';
// }
// else {
//     $message = 'Success';
// }

$title = 'Form Summit';

$css = <<<EOT
EOT; 

    $js = <<<EOT
EOT;

$action = BASE_URL . 'test/form-submit';

$content = <<<EOT
    <div class="container">
        <div class="row">
            <div class="col-sm-0 col-md-3 col-lg-4"></div>
            <div class="col-sm-12 col-md-6 col-lg-4">
                <h1>{$title}</h1>
                <h3>{$message}</h3>
                <form method="post" action="{$action}">
                    <div class="mb-3">
                        <label for="Data1" class="form-label">Data1</label>
                        <input type="text" class="form-control" id="Data1" name="Data1">
                    </div>
                    <div class="mb-3">
                        <label for="Data2" class="form-label">Data2</label>
                        <input type="text" class="form-control" id="Data2" name="Data2">
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
            <div class="col-sm-0 col-md-3 col-lg-4"></div>
        </div>
    </div>
EOT;

require_once(THEME_PATH . 'templates/front-end.php');

?>
