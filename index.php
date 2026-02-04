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


    <section id="slider"></section>
    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="abc" src="Images/c1.jpg" class="d-block w-100" alt="..." />
                <div class="carousel-caption">
                    <h5></h5>
                </div>
            </div>
            <div class="carousel-item">
                <img class="abc" src="Images/c2.jpg" class="d-block w-100" alt="..." />
                <div class="carousel-caption">
                    <h5></h5>
                </div>
            </div>
            <div class="carousel-item">
                <img class="abc" src="Images/c3.jpg" class="d-block w-100" alt="..." />
                <div class="carousel-caption">
                    <h5></h5>
                </div>
            </div>
            <div class="carousel-item">
                <img class="abc" src="Images/c4.jpg" class="d-block w-100" alt="..." />
                <div class="carousel-caption">
                    <h5></h5>
                </div>
            </div>
            <div class="carousel-item">
                <img class="abc" src="Images/c5.jpg" class="d-block w-100" alt="..." />
                <div class="carousel-caption">
                    <h5></h5>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Cards-->
    <h3 class="h2 text-center text-uppercase mt-5">Mobile Phones</h3>
    <div class="justify-content-center d-flex row row-cols-1 row-cols-md-5 g-5 mt-1 m-5">
        <div class="col popup">
            <div class="card">
                <img src="Images/s24.webp" class="card-img-top" alt="Hollywood Sign on The Hill" />
                <div class="card-body">
                    <h5 class="card-title">Samsung S24</h5>
                    <p class="card-text">
                        Samsung Galaxy S24 is the latest compact flagship from the brand.
                        It ships with a 6.2-inch AMOLED display, a powerful Snapdragon 8 Gen 3 chipset,
                        a reliable triple camera setup, and plenty of useful AI features, including a magic photo
                        editor,
                        Circle to Search, and more.
                    </p>
                    <button type="button" class="btn btn-outline-primary w-100">Buy</button>

                </div>
            </div>
        </div>



        <div class="col popup">
            <div class="card">
                <img src="Images/16pro.webp" class="card-img-top" alt="Palm Springs Road" />
                <div class="card-body">
                    <h5 class="card-title">Iphone 16 promax</h5>
                    <p class="card-text">
                        The iPhone 16 Pro is a smaller, compact flagship model with a 6.3-inch display,
                        offering a balance of size and high-end features. It boasts a titanium design, an upgraded A18
                        Pro chip,
                        and a versatile camera system with a 5x telephoto zoom and a new 48MP ultrawide lens.
                    </p>
                    <button type="button" class="btn btn-outline-primary w-100">Buy</button>
                </div>
            </div>
        </div>


    </div>
    </section>

    <!--Kitchen Appliances-->
    <h3 class="h2 text-center text-uppercase mt-6">Kitchen Appliances</h3>
    <div class="justify-content-center d-flex row row-cols-1 row-cols-md-4 g-5 mt-4 m-5">
        <div class="col">
            <div class="card popup">
                <img src="Images/No-image-available.jpg" class="card-img-top" alt="Hollywood Sign on The Hill" />
                <div class="card-body">
                    <h5 class="card-title">Microwawe Iron</h5>
                    <p class="card-text">
                        This is a longer card with supporting text below as a natural lead-in to
                        additional content. This content is a little bit longer.
                    </p>
                    <button type="button" class="btn btn-outline-primary w-100">Buy</button>
                </div>
            </div>
        </div>
        <div class="col popup">
            <div class="card">
                <img src="Images/No-image-available.jpg" class="card-img-top" alt="Palm Springs Road" />
                <div class="card-body">
                    <h5 class="card-title">Grinder</h5>
                    <p class="card-text">
                        This is a longer card with supporting text below as a natural lead-in to
                        additional content. This content is a little bit longer.
                    </p>
                    <button type="button" class="btn btn-outline-primary w-100">Buy</button>
                </div>
            </div>
        </div>
        <div class="col popup">
            <div class="card">
                <img src="Images/No-image-available.jpg" class="card-img-top" alt="Los Angeles Skyscrapers" />
                <div class="card-body">
                    <h5 class="card-title">Water Filter</h5>
                    <p class="card-text">
                        This is a longer card with supporting text below as a natural lead-in to
                        additional content. This content is a little bit longer.
                    </p>
                    <button type="button" class="btn btn-outline-primary w-100">Buy</button>
                </div>
            </div>
        </div>
        <div class="col popup">
            <div class="card">
                <img src="Images/No-image-available.jpg" class="card-img-top" alt="Skyscrapers" />
                <div class="card-body">
                    <h5 class="card-title">Pantry Items</h5>
                    <p class="card-text">
                        This is a longer card with supporting text below as a natural lead-in to
                        additional content. This content is a little bit longer.
                    </p>
                    <button type="button" class="btn btn-outline-primary w-100">Buy</button>
                </div>
            </div>
        </div>

    </div>

    <br><br>

    <div>
        <h2 class="h2 text-center text-uppercase mt-4">About us</h2>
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