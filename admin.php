<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/style.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous" />

    <link rel="icon" href="Images/logo_icon.png" />
    <title>New Tech</title>
</head>

<body>
    <nav class="navbar navbar-expand-sm navbar-dark bg-dark">
        <div class="container">
            <img class="logo" src="Images/logo_icon.png" alt="" srcset="" />
            <a href="index.html" class="navbar-brand text-uppercase fs-5">New Tech</a>

            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#list1">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="list1">
                <ul class="navbar-nav ms-sm-auto">
                    <li class="nav-item">
                        <a href="index.html" class="nav-link btn btn-outline-primary">Home</a>
                    </li>
                    &nbsp; &nbsp; &nbsp;
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Info
                        </a>
                        <ul class="dropdown-menu bg-dark" aria-labelledby="navbarDropdown">

                            <li><a class="dropdown-item link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover"
                                    href="#">Selling</a></li>
                            <li><a class="dropdown-item link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover"
                                    href="#">Buyers</a></li>
                            <li><a class="dropdown-item link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover"
                                    href="#">Staff</a></li>
                            <li><a class="dropdown-item link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover"
                                    href="#">Customer login</a></li>
                            <li><a class="dropdown-item link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover"
                                    href="#">Payments</a></li>
                            <li><a class="dropdown-item link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover"
                                    href="#">Complains</a></li>

                        </ul>
                    </li>
                    &nbsp; &nbsp; &nbsp;
                    <li class="nav-item">
                        <a href="#" class="nav-link btn btn-outline-primary">Sellings</a>
                    </li>
                    &nbsp; &nbsp; &nbsp;
                    <li class="nav-item">
                        <a href="contact.html" class="nav-link btn btn-outline-primary">New Buyers</a>
                    </li>
                    &nbsp; &nbsp; &nbsp;
                    <li class="nav-item">
                        <a href="login.html" class="nav-link btn btn-outline-primary">Payments</a>
                    </li>
                    &nbsp; &nbsp; &nbsp;
                    <li class="nav-item">
                        <a href="admin_login.html" class="nav-link btn btn-outline-primary">Complains</a>
                    </li>
                    &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                </ul>
            </div>
        </div>
        <!--Search bar-->
        <form class="d-flex w-50" role="search">
            <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
            <button class="btn btn-outline-primary" type="submit">Search</button>
        </form>
        <!--Profile-->
        <a href="profile.html">
            <img class="pimage" src="Images/user.png" alt="" srcset="" />
        </a>
    </nav>




    <!-- Footer -->
    <?php 
  include ("footer.php")
  ?>
    <!-- Footer -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
    </script>
</body>

</html>