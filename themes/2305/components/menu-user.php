<?php

$home_url = full_url();
$log_out_url = full_url('user/log-out');
$logo_white_src = theme_url('images/logo-white.png');
$theme_url = THEME_URL;

$this->menu = <<<EOT
    <div class="container-fluid">
    <div class="container">
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <a class="navbar-brand" href="{$home_url}" style="color: white;">
                    <img src="{$logo_white_src}" width="50" alt="Logo" class="d-inline-block align-text-middle">
                    Growth
                </a>
                <div class="dropdown text-end">
                    <a href="#" class="d-block link-light text-decoration-none dropdown-toggle fs-5" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{$theme_url}images/profile.png" alt="mdo" width="40" height="40" class="rounded-circle">
                    </a>
                    <ul class="dropdown-menu text-small" style="">
                        <li><a class="dropdown-item" href="#">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{$log_out_url}">Log out</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
    </div>
EOT;

/*
    <nav class="navbar navbar-expand-lg bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Navbar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Pricing</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled">Disabled</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{$log_out_url}">Log out</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
*/
?>

