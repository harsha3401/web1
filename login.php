<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous" />

    <link rel="icon" href="Images/logo_icon.png" />
    <title>New Tech</title>
</head>

<body>

    <?php 
  include ("navbar.php");
  ?>

    <?php 
  include ("whatsapp.php");
  ?>

    <div class="container form">

        <div class="login-container">
            <div class="mb-4 newtech">
                <img class="logo" src="Images/logo_icon.png" alt="" srcset="" />
                <br>
                <a href="index.html" class="navbar-brand text-uppercase fs-5">New Tech</a>
            </div>
            <h3 class="text-center mb-4">Login</h3>
            <form>
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="email" placeholder="Enter your email" required />
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" placeholder="Enter your password"
                        required />
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" />
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>

                <div class="d-grid">
                    <a href="index.php" class="btn btn-primary">Login</a>

                </div>

                <p class="text-center mt-3">
                    <a href="#">Forgot password?</a>
                </p>

                <p class="text-center mt-3">
                    <a href="register.php">Don't have an account? Register</a>
                </p>
            </form>
        </div>
    </div>
    <!-- Footer -->
    <?php 
  include ("footer.php")
  ?>
    <!-- Footer -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
    < /script

    <
    script src = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" >
    </script>
</body>

</html>