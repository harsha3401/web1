<nav
    class="navbar navbar-expand-sm navbar-dark bg-dark rounded-4 w-100 mt-2 me-1 sticky-top position-fixed shadow-lg bg-opacity-75">
    <div class="container">
        <img class="logo" src="Images/logo_icon.png" alt="" srcset="" />
        <a href="index.php" class="navbar-brand text-uppercase fs-5">New Tech</a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#list1">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="list1">
            <ul class="navbar-nav ms-sm-auto">
                <li class="nav-item popup">
                    <a href="index.php" class="nav-link btn btn-outline-primary fw-bold text-white">Home</a>
                </li>
                &nbsp; &nbsp; &nbsp;
                <li class="nav-item dropdown ">
                    <a class="nav-link dropdown-toggle fw-bold text-white" href="products.php" id="navbarDropdown"
                        role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Products
                    </a>
                    <ul class="dropdown-menu bg-dark" aria-labelledby="navbarDropdown">

                        <li><a class="dropdown-item link-dark link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover popup fw-bold text-white"
                                href="products.php">Smart Phone</a></li>
                        <li><a class="dropdown-item link-dark link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover popup fw-bold text-white"
                                href="products.php">Cameras</a></li>
                        <li><a class="dropdown-item link-dark link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover popup fw-bold text-white"
                                href="products.php">Smart Watch</a></li>
                        <li><a class="dropdown-item link-dark link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover popup fw-bold text-white"
                                href="products.php">Headphone</a></li>
                        <li><a class="dropdown-item link-dark link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover popup fw-bold text-white"
                                href="products.php">Laptop</a></li>
                        <li><a class="dropdown-item link-dark link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover popup fw-bold text-white"
                                href="products.php">PC Moniter</a></li>

                    </ul>
                </li>
                &nbsp; &nbsp; &nbsp;
                <li class="nav-item popup">
                    <a href="about.php" class="nav-link btn btn-outline-primary fw-bold text-white">About Us</a>
                </li>
                &nbsp; &nbsp; &nbsp;
                <li class="nav-item popup">
                    <a href="contact.php" class="nav-link btn btn-outline-primary fw-bold text-white">Contact Us</a>
                </li>
                &nbsp; &nbsp; &nbsp;
                <li class="nav-item popup">
                    <a href="login.php" class="nav-link btn btn-outline-primary fw-bold text-white">Sign Up</a>
                </li>
                &nbsp; &nbsp; &nbsp;
                <li class="nav-item popup">
                    <a href="admin_login.php" class="nav-link btn btn-outline-primary fw-bold text-white">Admin Login</a>
                </li>
                &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
            </ul>
        </div>
    </div>
    <!--Search bar-->
    <form class="d-flex w-50" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
        <button class="btn btn-outline-primary fw-bold text-white" type="submit">Search</button>
    </form>
    <!--Cart-->
    <a href="profile.php">
        <img class="cart" src="Images/white cart.png" alt="" srcset="" />
    </a>
    <!--Profile-->
    <a href="profile.php">
        <img class="pimage " src="Images/user.png" alt="" srcset="" />
    </a>
</nav>