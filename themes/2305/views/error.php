<?php
    $title = 'Error';

    $css = <<<EOT

EOT; 

    $js = <<<EOT

EOT;

    $content = <<<EOT
        <h1>{$title}</h1>
        <p>Oops, Something went wrong.</p>
EOT;

require_once(THEME_PATH . 'templates/front-end.php');

?>