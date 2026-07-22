<?php

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="<?= THEME_URL ?>packages/bootstrap-5.2.3-dist/css/my-bootstrap.css">
    <link rel="stylesheet" href="<?= THEME_URL ?>css/style.css">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= THEME_URL ?>images/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= THEME_URL ?>images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= THEME_URL ?>images/favicon-16x16.png">
    <link rel="manifest" href="<?= THEME_URL ?>images/site.webmanifest">
    <?= $css ?>
</head>

<body>
    <?= $this->menu ?>
    <?= $content ?>
    <!-- <div class="container">
        <div class="row">
            <div class="col">
                
            </div>
        </div>
    </div> -->

    <div id="BlockUIBox">
        <div>
            <div>
                <img src="<?= THEME_URL . 'images/loading.png' ?>" alt="Loading">
            </div>
        </div>
    </div>

    <input type="hidden" id="AlertBoxTargetUrl">
    <div id="AlertBox" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="AlertBoxTitle" class="modal-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="AlertBoxBody"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" id="ConfirmBoxTargetUrlOK">
    <input type="hidden" id="ConfirmBoxTargetUrlCancel">
    <div id="ConfirmBox" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="ConfirmBoxTitle" class="modal-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="ConfirmBoxBody"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="color: white;">Cancel</button>
                    <button id="ConfirmBoxButtonOK" type="button" class="btn btn-primary">OK</button>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= THEME_URL ?>js/popper.min.js"></script>
    <script src="<?= THEME_URL ?>packages/bootstrap-5.2.3-dist/js/bootstrap.min.js"></script>
    <script>
        const REQUEST_TIMEOUT = <?= REQUEST_TIMEOUT ?>;
    </script>
    <script src="<?= THEME_URL ?>js/front-end.js"></script>
    <?= $js ?>

</body>

</html>