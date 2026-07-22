<?php

$title = 'Test > AJAX > Load Data';

$css = <<<EOT
EOT; 

$js = <<<EOT
    <script>
        function onDataLoaded(result) {
            console.log(result);
            if (result.success) {
                document.getElementById('data').innerHTML += '<h2>' + result.data + '</h2>';
            }
        } 
        </script>
EOT;

$url = BASE_URL . 'test/ajax-load-more-data';

$content = <<<EOT
    <h1>{$title}</h1>
    <button onclick="ajaxGet('{$url}', onDataLoaded)">Load Data</button>
    <div id="data"></div>
EOT;

require_once(THEME_PATH . 'templates/front-end.php');

?>
