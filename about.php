<!-- about.html placeholder -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <!-- Bootstrap CSS -->
    <link href="./assets/bootstrap-5.3.5-dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="./assets/bootstrap-icons-1.11.3/font/bootstrap-icons.css" />
    <!--lightbox-->
    <link rel="stylesheet" href="./assets/bootstrap-5.3.5-dist/css/lightbox.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="./assets/css/style.css" />
</head>

<body>
    <!-- Hero Section -->
    <?php
    include_once("././includes/header.php");
    include_once("././includes/navbar.php");
    include '././includes/back-to-top.html';
    ?>
    <div class="hero-section fw-bold text-white text-center">
        <div class="container py-5">
            <h1 class="display-4">ABOUT WIPEG</h1>
        </div>
    </div>
    <div class="container-flex m-5 p-3">
        <div class="row text-center justify-content-center">
            <h2 class="card-header fs-2 fw-2">About WIPEG</h2>
            <p class="pt-2">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Enim dolorum a, voluptatem dolorem, maxime
                consectetur est molestiae nam, eum accusamus ex reprehenderit hic rem sapiente esse ipsum voluptatibus
                at facere?
                Lorem ipsum, dolor sit amet consectetur adipisicing elit. Numquam atque sunt blanditiis, provident qui
                enim soluta ducimus ex, velit esse commodi molestiae. Necessitatibus adipisci assumenda at totam, libero
                non molestias.
            </p>
            <p>
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Enim dolorum a, voluptatem dolorem, maxime
                consectetur est molestiae nam, eum accusamus ex reprehenderit hic rem sapiente esse ipsum voluptatibus
                at facere?
                Lorem ipsum, dolor sit amet consectetur adipisicing elit. Numquam atque sunt blanditiis, provident qui
                enim soluta ducimus ex, velit esse commodi molestiae. Necessitatibus adipisci assumenda at totam, libero
                non molestias.
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Illo repellat cupiditate maiores beatae impedit
                sint sequi eum provident hic praesentium ipsa dignissimos sed doloremque iusto neque placeat explicabo,
                necessitatibus a?
            </p>
        </div>
        <section class="my-5">
            <div class="container-flex">
                <div id="cardCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="row">
                            <div class="carousel-item active">
                                <div class="col-12 col-sm-6 col-lg-4 mb-3">
                                    <div class="card h-100">
                                        <img src="./assets/img/img1.jpg" class="img-fluid d-block w-100" alt="...">
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="col-12 col-sm-6 col-md-4 mb-3">
                                    <div class="card h-100">
                                        <img src="./assets/img/img2.jpg" class="img-fluid d-block w-100" alt="...">
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="col-12 col-sm-6 col-lg-4 mb-3">
                                    <div class="card h-100">
                                        <img src="./assets/img/img3.jpg" class="img-fluid d-block w-100" alt="...">
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="col-12 col-sm-6 col-lg-4 mb-3">
                                    <div class="card h-100">
                                        <img src="./assets/img/img1.jpg" class="img-fluid d-block w-100" alt="...">
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="col-12 col-sm-6 col-lg-4 mb-3">
                                    <div class="card h-100">
                                        <img src="./assets/img/img2.jpg" class="img-fluid d-block w-100" alt="...">
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="col-12 col-sm-6 col-lg-4">
                                    <div class="card h-100">
                                        <img src="./assets/img/img3.jpg" class="img-fluid d-block w-100" alt="...">
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- Carousel Controls -->
                    <button class="carousel-control-prev" type="button" data-bs-target="#cardCarousel"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#cardCarousel"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </section>
        <div class="row border mt-4 p-2 bg-white">
            <div class="col-md-6 w-50 h-100">
                <img src="./assets/img/wipeg_logo.jpg" alt="">
            </div>
            <div class="col-md-6 h-100">
                <h1 class="card-header text-blue text-center">About Dr. XXXXXXXX </h1>
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Rerum debitis repellat soluta aut
                    consequatur expedita sint illo consectetur necessitatibus, facere ut vitae. Rem atque
                    dolore,
                    assumenda dolores numquam itaque consectetur!
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Expedita vitae, ad ab ipsa corrupti
                    repudiandae maxime fugit deserunt velit libero eligendi sapiente possimus labore ratione
                    consequuntur! Atque tempora impedit nam!
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Architecto voluptas tenetur
                    molestiae
                    dolore dignissimos cum quaerat tempore, harum enim fuga quibusdam quam aliquam fugit.
                    Provident quas
                    optio necessitatibus pariatur aut!
                </p>
            </div>
        </div>

    </div>
    <div class="container-flex contact-hero fs-2 m-0 row">
        <div class="text-center">
            <h3>Follow Us on social media</h3>
            <div class="lead">Exclusive Content and News</div>
        </div>
        <div class="align-items-end">
            <a class="link" href="http://"><i class="bi bi-facebook text-white pe-2"></i></a>
            <a class="link" href="http://"><i class="bi bi-instagram text-white pe-2"></i></a>
            <a class="link" href="http://"><i class="bi bi-whatsapp text-white"></i></a>
        </div>
    </div>

    <?php
    include_once("././includes/banner.php");
    include_once("././includes/footer.php");

    ?>
    <script src="./assets/bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
    <script src="./assets/bootstrap-5.3.5-dist/js/lightbox.js"></script>
</body>

</html>