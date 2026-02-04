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
    <?php 
  include ("navbar.php");
  ?>

    <?php 
  include ("whatsapp.php");
  ?>

    <div class="products">
        <h1 class="popup text-center mt-lg-5 "
            style="font-family: Poppins , sans-serif; font-weight: bold; font-size: 5rem;">
            About Us</h1>

        <div class="mt-5 text-center" style="font-size: 1.5rem; font-family: Poppins;">
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dicta porro consectetur nihil! Natus, eveniet?
                Et,
                adipisci modi saepe repudiandae deleniti nobis recusandae in quis quia itaque, cum consequatur,
                perferendis at.</p>
        </div>

        <div id="carouselExampleIndicators" class="carousel slide">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"
                    aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                    aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                    aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="about" src="Images/carousel 2.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img class="about" src="Images/carousel 1.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img class="about" src="Images/carousel 3.jpg" class="d-block w-100" alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>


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