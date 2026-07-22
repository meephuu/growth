<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous"> -->
    <link rel="stylesheet" href="themes/theme1/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="themes/theme1/css/style.css">
</head>

<body>
    <!-- <form action="" id="login">
        <div>
            <label for="">username</label>
            <input type="text">
        </div>
        <div>
            <label for="">password</label>
            <input type="password">
        </div>
        <div>
            <button>log in</button>
        </div>
    </form> -->

    <div class="container">
        <div class="row">
            <div class="col col-1 col-md-3"></div>
            <div class="col col-10 col-md-6">
                <h1>Login</h1>
                <form id="login">
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Username</label>
                        <input class="form-control" id="exampleFormControlInput1"
                            placeholder="Username">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Password</label>
                        <input type="password" class="form-control" id="exampleFormControlInput1"
                            placeholder="Password">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                        <label class="form-check-label" for="flexCheckDefault">
                            Remember Me
                        </label>
                    </div>
                </form>
            </div>
            <div class="col col-1 col-md-3"></div>
            <div class="col col-1 col-md-3"></div>
            <div class="col col-10 col-md-6">
                <div class="d-grid gap-2">
                    <button class="btn btn-primary" type="button">Login</button>
                </div>
            </div>
            <div class="col col-1 col-md-3"></div>
        </div>
    </div>


    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script> -->
    <script src="themes/theme1/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>