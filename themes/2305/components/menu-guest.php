<?php

$log_in_url = full_url('user/log-in');
$home_url = full_url();
$sign_up_url = full_url('user/sign-up');
$logo_green_src = theme_url('images/logo-green.png');

$this->menu = <<<EOT
    <div class="container-fluid bg-light">
        <div class="container">
            <nav class="navbar navbar-expand-lg">
                <div class="container-fluid">
                    <a class="navbar-brand" href="{$home_url}">
                        <img src="{$logo_green_src}" width="50" alt="Logo" class="d-inline-block align-text-middle">
                        Growth
                    </a>
                    <div id="navbarText">
                        <div class="text-end">
                            <a class="btn btn-outline-primary me-2" href="{$log_in_url}" role="button">Log in</a>
                            <a class="btn btn-primary" href="{$sign_up_url}" role="button">Sign up</a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>
EOT;

/*
    <header class="p-3 text-bg-light">
        <div class="container-fluid">
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
                <a class="navbar-brand" href="{$home_url}"><img src="https://placehold.co/50x50"></a>
                <div class="text-end">
                    <a href="{$log_in_url}"><button type="button" class="btn btn-outline-primary me-2">Log in</button></a>
                    <a href="{$sign_up_url}"><button type="button" class="btn btn-primary">Sign up</button></a>
                </div>
            </div>
        </div>
    </header>
*/