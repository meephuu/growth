<?php

$title = 'Test > Ajax > Form';

$css = <<<EOT
EOT; 

$url_success = BASE_URL . 'home/dashboard';
$js = <<<EOT
    <script>
        function onRespond(result) {
            console.log(result);
            if (result.success) {
                showAlertBox(result.title, result.body, '{$url_success}');
            }
            else {
                toggleInvalidField('TestForm', result);
                showAlertBox(result.title, result.body);
            } 
        }
    </script>
EOT;

$action = BASE_URL . 'test/ajax-form-submit';

$content = <<<EOT
    <div class="container">
        <div class="row">
            <div class="col-sm-0 col-md-3 col-lg-4"></div>
            <div class="col-sm-12 col-md-6 col-lg-4">
                <h1>{$title}</h1>
                <form id="TestForm" method="post" action="{$action}" onsubmit="ajaxPost(this, onRespond)">
                    <div id="Data1Div" class="mb-3">
                        <label for="Data1" class="form-label">Data1</label>
                        <input type="text" class="form-control" id="Data1" name="Data1">
                        <div class="invalid-feedback">Please fill Data1.</div>
                    </div>
                    <div id="Data2Div" class="mb-3">
                        <label for="Data2" class="form-label">Data2</label>
                        <textarea class="form-control" id="Data2" name="Data2" rows="3"></textarea>
                        <div class="invalid-feedback">Please fill Data2.</div>
                    </div>
                    <div id="Data3Div" class="mb-3">
                        <label for="Data3" class="form-label">Data3</label>
                        <select class="form-select" id="Data3" name="Data3">
                            <option value="">Please select</option>
                            <option value="1">One</option>
                            <option value="2">Two</option>
                            <option value="3">Three</option>
                        </select>
                    </div>
                    <div id="OptionDiv" class="mb-3">
                        <label class="form-label">Option</label>
                        <input class="form-check-input" type="radio" name="Option" id="Option1" value="1">
                        <label class="form-check-label" for="Option1">
                            One
                        </label>
                        <input class="form-check-input" type="radio" name="Option" id="Option2" value="2">
                        <label class="form-check-label" for="Option2">
                            Two
                        </label>
                    </div>
                    <div  id="AgreeDiv" class="mb-3">
                        <input class="form-check-input" type="checkbox" value="1" id="Agree" name="Agree">
                        <label class="form-check-label" for="Agree">
                            I Agree
                        </label>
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