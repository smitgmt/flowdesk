<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="icon" type="image/png" href="../favicon/favicon-96x96.png" sizes="96x96" />
  <link rel="icon" type="image/svg+xml" href="../favicon/favicon.svg" />
  <link rel="shortcut icon" href="../favicon/favicon.ico" />
  <link rel="apple-touch-icon" sizes="180x180" href="../favicon/apple-touch-icon.png" />
  <meta name="apple-mobile-web-app-title" content="Task Manager" />
  <link rel="manifest" href="../favicon/site.webmanifest" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    

    <title>SignUp</title>
</head>

<body>

    <form action="../config/signup_server.php" method="POST">

        <div class="container d-flex justify-content-center align-items-center min-vh-100">


            <div class="row p-3 bg-light shadow box-area rounded-4 align-items-center pt-5 pb-5">

                <div class="col-md-5">
                    <h1 class="mb-3 display-3 fw-bold ls-tight">
                        To Do List <br />
                        <span class="text-primary">Productive Flow.</span>
                    </h1>
                    <p style="color: hsl(217, 10%, 50.8%)">
                        A powerful task manager app designed to help teams assign, track, and complete tasks
                        efficiently with real-time updates, calendar integration, and smart deadline reminders.
                    </p>
                </div>



                <div class="offset-md-1 col-md-4 right-box">
                    <div class="header-text mb-4">
                        <h2>SignUp</h2>
                        <p>Excited to have you on board, let’s get things done together!</p>
                    </div>
                    <div class="row">
                        <div class="input-group col-md-6 mb-3">
                            <input type="text" name="f_name" class="form-control form control-lg bg-light fs-6"
                                placeholder="First Name">
                        </div>
                        <div class="input-group col-md-6 mb-3">
                            <input type="text" name="l_name" class="form-control form control-lg bg-light fs-6"
                                placeholder="Last Name">
                        </div>
                    </div>

                    <div class="input-group mb-3 ">
                        <input type="text" name="email" class="form-control form-control-lg bg-light fs-6"
                            placeholder="Email address">
                    </div>
                    <div class="input-group mb-1">
                        <input type="password" name="password" class="form-control form-control-lg bg-light fs-6"
                            placeholder="Password">
                    </div>
                    <div class="input-group mb-1 d-flex justify-content-between">
                        <div class="form-check d-flex align-items-center gap-2">
                            <input type="checkbox" class="form-check-input my-3" id="formCheck">
                            <label for="formCheck" class="form-check-label text-secondary my-2"><small>Remember
                                    Me</small></label>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <button class="btn btn-lg btn-primary w-100 fs-6" type="submit" name="signup_btn">Sign
                            Up</button>
                    </div>
                    <div class="input-group mb-3">
                        <button class="btn btn-lg btn-light w-100 fs-6"><img src="../assets/Google.png"
                                style="width:20px" class="me-2"><small>Log In with Google</small></button>
                    </div>
                    <div class="">
                        <small style="margin-left: 30%;"> Already have account? <a href="#">Log in</a></small>
                    </div>

                </div>


            </div>
        </div>
    </form>
</body>

</html>