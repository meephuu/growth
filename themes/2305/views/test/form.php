<?php

$message = '';
$data1 = '';
$data2 = '';
if (!empty($_POST)) {
    print_r($_POST);
    $data1 = $_POST['Data1'];
    $data2 = $_POST['Data2'];

    if (empty($_POST['Data1']) || empty($_POST['Data2'])) {
        $message = '<h3>Please fill all required field.</h3>';
    }
    else {
        $message = '<h3>Success</h3>';
    }
}

$title = 'Form';

$css = <<<EOT
EOT; 

    $js = <<<EOT
EOT;

// $action = BASE_URL . 'test/form-submit';
$action = BASE_URL . 'test/form';

$content = <<<EOT
    <div class="container">
        <div class="row">
            <div class="col-sm-0 col-md-3 col-lg-4"></div>
            <div class="col-sm-12 col-md-6 col-lg-4">
                <h1>{$title}</h1>
                {$message}
                <form method="post" action="{$action}">
                    <div class="mb-3">
                        <label for="Data1" class="form-label">Data1</label>
                        <input type="text" class="form-control" id="Data1" name="Data1" value="{$data1}">
                    </div>
                    <div class="mb-3">
                        <label for="Data2" class="form-label">Data2</label>
                        <input type="text" class="form-control" id="Data2" name="Data2" value="{$data2}">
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
