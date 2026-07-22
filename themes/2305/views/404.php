<?php
    $title = '404: Page not found';

    $css = <<<EOT

EOT; 

    $js = <<<EOT

EOT;

    $content = <<<EOT
        <h1>{$title}</h1>
        <p>Your requested page could not be found</p>
EOT;

require_once(THEME_PATH . 'templates/front-end.php');

?>