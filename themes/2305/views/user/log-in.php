<?php
$title = 'Log in';

$css = <<<EOT
    <style>
    form {
        background-color: white;
        padding: 40px;
        border-radius: 12px;
        display: block;
        margin: 85px auto;
        width: 400px;
    }
    
    
    div#login-logo {
        text-align: center;
        padding: 15px;
    }
    
    label {
        color: black;
    }
    
    input {
        height: 40px;
        border-radius: 20px;
    }
    
    .full-width-button {
        width: 100%;
        padding: 15px 0;
        color: white;
    }
    </style>
EOT;

$js = <<<EOT
<script>
    function onRespond(result) {
        console.log(result);
        if (result.success) {
            if (result.title && result.body) {
                showAlertBox(result.title, result.body, result.redirect);
            }
            else if (result.redirect) {
                location.href = result.redirect;
            }
        }
        else {
            toggleInvalidField('LogInForm', result);
            showAlertBox(result.title, result.body);
        } 
    }
</script>
EOT;

$action_url = full_url('user/log-in-submit');
$sign_up_url = full_url('user/sign-up');
$logo_green_src = theme_url('images/logo-green.png');

$content = <<<EOT
    
<form id="LogInForm" method="post" action="{$action_url}" onsubmit="ajaxPost(this, onRespond)">
    <div id="login-logo"><img src="{$logo_green_src}" width="70"></div>
    <h1>{$title}</h1>
    <div id="UsernameDiv" class="mb-3">
        <label for="Username" class="form-label">Username</label>
        <input type="text" class="form-control" id="Username" name="Username">
        <div class="invalid-feedback">Invalid username</div>
    </div>
    <div id="PasswordDiv" class="mb-3">
        <label for="Password" class="form-label">Password</label>
        <input type="password" class="form-control" id="Password" name="Password">
        <div class="invalid-feedback">Invalid password</div>
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" id="RememberMe" name="RememberMe">
        <label class="form-check-label" for="RememberMe">Remember me</label>
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary full-width-button">Log in</button>
    </div>
    <div class="mb-3">
        <a class="btn btn-secondary full-width-button" href="{$sign_up_url}" role="button">Didn't have an account - Sign up</a>
    </div>
</form>
            
EOT;

require_once(THEME_PATH . 'templates/front-end.php');

?>
