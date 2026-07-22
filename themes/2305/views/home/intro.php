<?php
    $title = 'Intro';

    $theme_url = THEME_URL;
    $logo_green_src = theme_url('images/logo-green.png');
    $sign_up_url = full_url('user/sign-up');

    $css = <<<EOT
    <style>
        div#box1 h1, div#box1 p {
            color: white;
        }

        div#box1 a {
            color: white;
            font-size: 100%;
        }

        div#box1 h1 {
            font-family: DM Sans;
            font-size: 500%;
        }

        div#box1 p {
            font-size: 150%;
        }

        div#box1 img {
            height: 450px;
        }

        div#box2 {
            background-color: #342817;
        }

        div#box2 h1 {
            font-family: DM Sans;
            font-size: 450%;
            line-height: 90%;
        }

        div#box2 p {
            font-size: 150%;
        }

        div#box2 img {
            height: 450px;
        }

        div#box2 h1, div#box2 p {
            color: white;
        }

        div#box3 img {
            width: 100%;
        }

        div#box3 {
            padding: 0;
        }

        div#box4 {
            background-color: black;
        }

        div#box4 img {
            width: 100%;
        }

        div#box4 div.container {
            padding: 35px 5% 0 5%;
        }

        div#box5 {
            background-color: #FA533D;
            padding: 0;
        }

        div#box5 img#box5header {
            width: 100%;
        }

        div#box5 img#box5handwriting {
            width: 500px;
        }

        div#box5 h1 {
            font-family: DM Sans;
            font-size: 500%;
        }        
        
        div#box5 h1.inspiration {
            color: white;
            text-align: center;
        }

        div#box5 p.inspiration {
            color: white;
            font-size: 150%;
        }

        div#box5 p.blacktext {
            color: black;
            font-size: 150%;
        }

        div#box6 {
            background-color: black;
            color: white;
            font-size: 150%
        }

        div#box6 img {
            width: 70px;
            margin-right: 10px;
        }

    </style>
EOT; 

    $js = <<<EOT
EOT;

    $content = <<<EOT
    
    <div id="box1" class="container">
        <div class="row align-items-center">
            <div class="col col-md-12 col-lg-6 p-5">
                <h1>GROWTH</h1>
                <p>Growth is a web application used to plan and manage your work. By categorizing and sorting tasks step by step.</p>
                <p><a class="btn btn-success" href="{$sign_up_url}" role="button">Get started →</a></p>
            </div>
            <div class="col col-md-12 col-lg-6 text-center">
                <img src="{$theme_url}images/box1img.png">
            </div>
        </div>
    </div>

    <div id="box2" class="container-fluid">
        <div class="row">
            <div class="col">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col col-md-12 col-lg-6 text-center">
                            <img src="{$theme_url}images/box2img.png">
                        </div>
                        <div class="col col-md-12 col-lg-6 p-5">
                            <h1>EASY TO USE</h1>
                            <p>With an easy to understand interface and game style, That will make you very motivating to work.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div id="box3" class="container-fluid">
        <img src="{$theme_url}images/box3img.jpg">
    </div>
    
    <div id="box4" class="container-fluid">
        <div class="row">
            <div class="col">
                <div class="container">
                    <div class="row">
                        <div class="col col-12 col-md-4 mb-5">
                            <img src="{$theme_url}images/box4img1.png">
                        </div>
                        <div class="col col-12 col-md-4 mb-5">
                            <img src="{$theme_url}images/box4img2.png">
                        </div>
                        <div class="col col-12 col-md-4 mb-5">
                            <img src="{$theme_url}images/box4img3.png">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div id="box5" class="container-fluid">
        <img id="box5header" src="{$theme_url}images/box5img.jpg">
        <div class="container">
            <div class="row">
                <div class="col pb-5">
                    <h1 class="inspiration">INSPIRATION</h1>
                </div>
            </div>
            
            <div class="row gx-5">
                <div class="col col-12 col-md-6 pb-5">
                    <p class="inspiration">แนวคิดการทำแอปพลิเคชัน Growth เริ่มมาจากในช่วงที่ผมต้องเรียนออนไลน์ ทำให้มีงานที่ต้องทำเยอะจนยากที่จะจำ ในตอนนั้นผมใช้วิธีการจดงานผ่านแอปพลิเคชันสำหรับจดโน๊ต แต่ก็พบว่ายังมีข้อจำกัดอยู่หลายๆอย่าง ทั้งการจัดการที่ยากและความไม่เป็นระเบียบของงาน ผมจึงมีความคิดจะสร้างแอปพลิเคชันที่มาช่วยแก้ปัญหานี้</p>
                </div>
                <div class="col col-6 col-md-3 pb-5">
                    <img src="{$theme_url}images/ins1.png" class="w-100">
                </div>
                <div class="col col-6 col-md-3 pb-5">
                    <img src="{$theme_url}images/ins2.png" class="w-100">
                </div>
            </div>
            <div class="row gx-5">
                <div class="col col-6 col-md-3 pb-5">
                    <img src="{$theme_url}images/ins3.png" class="w-100">
                </div>
                <div class="col col-6 col-md-3 pb-5">
                    <img src="{$theme_url}images/ins4.png" class="w-100">
                </div>
                <div class="col col-12 col-md-6 pb-5">
                    <p class="inspiration">โดยผมคิดว่าการที่ผมทำส่วนของเว็บแอปพลิเคชันเพื่อที่จะบริหารจัดการงานอย่างเดียว มันจะเรียบและไม่มีความดึงดูดน่าสนใจ ผมจึงคิดกิมมิคเป็นเกมเพื่อให้ผู้ใช้มีแรงจูงใจในการทำงานสำเร็จ เพื่อให้ได้ต้นไม้มาปลูกในสวนของเขา</p>
                </div>
            </div>
        </div>
    </div>

    <div id="box6" class="container-fluid p-4">
        <div class="row">
            <div class="col text-center">
                <img src="{$logo_green_src}" width="50" alt="Logo" class="d-inline-block align-text-middle">Growth   
            </div>
        </div>
    </div> 
EOT;

require_once(THEME_PATH . 'templates/front-end.php');

?>

    <!-- <div id="box1" class="container">
        <div class="row">
            <h1>Growth</h1>
        </div>
    </div>
    <div id="box2" class="container-fluid">
        <div class="row">
            <div class="container">
                <div class="row">
                    <h1>Growth</h1>
                </div>
            </div>
        </div>
    </div> -->