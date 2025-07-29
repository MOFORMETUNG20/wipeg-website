<!-- index.html placeholder -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
        WIPEG GAROUA - Wisdom Institute of Professionalism, Excellence, Leadership
        and Growth
    </title>

    <!-- Bootstrap CSS -->
    <link href="./assets/bootstrap-5.3.5-dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="./assets/bootstrap-icons-1.11.3/font/bootstrap-icons.css" />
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
    <section id="home"
        class="index-hero-section mt-0 position-relative d-flex align-items-center justify-content-center text-white text-center">
        <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100"></div>
        <div class="container position-relative z-1">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="hero-content p-4 p-md-5">
                        <h1 class="display-3 mb-4 fw-bold">WIPEG GAROUA</h1>
                        <p class="lead mb-4">
                            WISDOM INSTITUTE FOR PROFESSIONALISM AND EXCELLENT GROWTH
                            GAROUA
                        </p>
                        <p class="mb-4 text-white">
                            CMR No: XXXX XXXX XXXX XXXX
                        </p>
                        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                            <a href="./admission.php" class="btn btn-primary btn-lg px-4">ENROLL NOW</a>
                            <a href="./about.php" class="btn btn-outline-light btn-lg px-4">
                                ABOUT US
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision Section -->

    <div class="container-fluid p-2 vision-section ">
        <div class="vision-heading text-white">
            <hr class="w-25 d-inline-block me-2">
            OUR VISION
            <hr class="w-25 d-inline-block ms-2">
        </div>

        <div class="row justify-content-center g-4">
            <div class="col-md-5">
                <div class="vision-card">
                    <h5 class="text-center card-header">Goals</h5>
                    <p class="card-body">
                        What is Lorem Ipsum? Lorem Ipsum has been the industry's standard dummy text ever since the
                        1500s, when an unknown printer took a galley of type and scrambled it to make a type
                        specimen book. It has survived not only five centuries, but also the leap into electronic
                        typesetting, remaining essentially unchanged.
                    </p>
                </div>
            </div>
            <div class="col-md-5">
                <div class="vision-card">
                    <h5 class="text-center">Word of founders</h5>
                    <p>
                        What is Lorem Ipsum? Lorem Ipsum has been the industry's standard dummy text ever since the
                        1500s, when an unknown printer took a galley of type and scrambled it to make a type
                        specimen book. It has survived not only five centuries, but also the leap into electronic
                        typesetting, remaining essentially unchanged.
                    </p>
                </div>
            </div>
        </div>
        <div class="text-center more-button">
            <a href="./about.php" class="btn btn-primary text-white px-4">More...</a>
        </div>
    </div>
    <section id="stats" class="end-hero  container-flex p-4">
        <div class="row g-4">
            <div class="col-md-3 text-center">
                <span>
                    <h3>XXX</h3>
                    <p class="lead">Graduated</p>
                </span>
            </div>
            <div class="col-md-3 text-center">
                <span>
                    <h3>XX</h3>
                    <p class="lead ">Programs</p>
                </span>
            </div>
            <div class="col-md-3 text-center">
                <span>
                    <h3>XX</h3>
                    <p class="lead">Active students</p>
                </span>
            </div>
            <div class="col-md-3 text-center">
                <span>
                    <h3>X</h3>
                    <p class="lead">Years of Experience</p>
                </span>
            </div>
        </div>
    </section>
    <!-- Program Section -->
    <section id="departments" class="container-fluid m-2 bg-white p-2">
        <div class="container py-5">
            <div class="text-center mb-5">
                <div class="d-flex align-items-center justify-content-center mb-4">
                    <hr class="flex-grow-1 me-3" style="max-width: 100px" />
                    <h2 class="fw-bold text-black mb-0">Programs</h2>
                    <hr class="flex-grow-1 ms-3" style="max-width: 100px" />
                </div>
            </div>
            <div class="row g-4">
                <!-- Program Card1 -->
                <div class="card col-md-4 border">
                    <div class="card-body p-4 m-4 program-card h-100 text-center">
                        <img src="./assets/img/programs/card.jpg" alt="Business Management" class="img-fluid my-3"
                            style="max-height: 180px;" />
                        <h5 class="card-header">Business Management</h5>
                        <p>Understand strategic planning, marketing, finance, and leadership in today’s competitive
                            business environment.</p>
                        <button type="button" class="btn btn-primary read-more-btn" data-bs-toggle="modal"
                            data-bs-target="#modalcard1">learn
                            More</button>
                    </div>
                </div>
                <!-- modalcard1 content -->
                <div class="modal fade" id="modalcard1" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
                    aria-labelledby="mymodallabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <!-- modal header -->
                            <div class="modal-header">
                                <h5 class="modal-title" id="mymodallabel">Business Management</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="close"></button>
                            </div>
                            <!-- modal body -->
                            <div class="modal-body">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Id facere qui,
                                praesentium, aliquid ducimus unde soluta sapiente laudantium dolor doloribus
                                voluptas earum delectus minus labore quisquam tempora voluptate mollitia. Tempora?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Aliquam, ullam distinctio
                                architecto doloremque quod assumenda nemo est exercitationem maiores omnis quia?
                                Nesciunt autem ullam error modi mollitia, delectus cupiditate sunt?
                                Lorem ipsum, dolor sit amet consectetur adipisicing elit. Dolores tenetur placeat
                                hic repudiandae facilis ducimus ut iusto laudantium perferendis perspiciatis, vel
                                aut est assumenda dolorem asperiores quia nobis vitae reiciendis.
                            </div>
                            <!-- modal footer -->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">close</button>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- Program Card2 -->
                <div class="card col-md-4 border">
                    <div class="card-body p-4 program-card h-100 text-center">
                        <img src="./assets/img/programs/card.jpg" alt="Business Management" class="img-fluid my-3"
                            style="max-height: 180px;" />
                        <h5 class="card-header">Business Management 2</h5>
                        <p>Understand strategic planning, marketing, finance, and leadership in today’s competitive
                            business environment.</p>
                        <button type="button" class="btn btn-primary read-more-btn" data-bs-toggle="modal"
                            data-bs-target="#modalcard2">learn
                            More</button>
                    </div>
                </div>
                <!-- modalcard2 content -->
                <div class="modal fade" id="modalcard2" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
                    aria-labelledby="mymodallabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <!-- modal header -->
                            <div class="modal-header">
                                <h5 class="modal-title" id="mymodallabel">Business Management 2</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="close"></button>
                            </div>
                            <!-- modal body -->
                            <div class="modal-body">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Id facere qui,
                                praesentium, aliquid ducimus unde soluta sapiente laudantium dolor doloribus
                                voluptas earum delectus minus labore quisquam tempora voluptate mollitia. Tempora?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Aliquam, ullam distinctio
                                architecto doloremque quod assumenda nemo est exercitationem maiores omnis quia?
                                Nesciunt autem ullam error modi mollitia, delectus cupiditate sunt?
                                Lorem ipsum, dolor sit amet consectetur adipisicing elit. Dolores tenetur placeat
                                hic repudiandae facilis ducimus ut iusto laudantium perferendis perspiciatis, vel
                                aut est assumenda dolorem asperiores quia nobis vitae reiciendis.
                            </div>
                            <!-- modal footer -->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">close</button>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- Program Card3 -->
                <div class="card col-md-4 border">
                    <div class="card-body p-4 program-card h-100 text-center">
                        <img src="./assets/img/programs/card.jpg" alt="Business Management" class="img-fluid my-3"
                            style="max-height: 180px;" />
                        <h5 class="card-header">Business Management</h5>
                        <p>Understand strategic planning, marketing, finance, and leadership in today’s competitive
                            business environment.</p>
                        <button type="button" class="btn btn-primary read-more-btn" data-bs-toggle="modal"
                            data-bs-target="#modalcard3">learn
                            More</button>
                    </div>
                </div>
                <!-- modalcard3 content -->
                <div class="modal fade" id="modalcard3" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
                    aria-labelledby="mymodallabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <!-- modal header -->
                            <div class="modal-header">
                                <h5 class="modal-title" id="mymodallabel">Business Management 3</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="close"></button>
                            </div>
                            <!-- modal body -->
                            <div class="modal-body">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Id facere qui,
                                praesentium, aliquid ducimus unde soluta sapiente laudantium dolor doloribus
                                voluptas earum delectus minus labore quisquam tempora voluptate mollitia. Tempora?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Aliquam, ullam distinctio
                                architecto doloremque quod assumenda nemo est exercitationem maiores omnis quia?
                                Nesciunt autem ullam error modi mollitia, delectus cupiditate sunt?
                                Lorem ipsum, dolor sit amet consectetur adipisicing elit. Dolores tenetur placeat
                                hic repudiandae facilis ducimus ut iusto laudantium perferendis perspiciatis, vel
                                aut est assumenda dolorem asperiores quia nobis vitae reiciendis.
                            </div>
                            <!-- modal footer -->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">close</button>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="text-center">
                    <a href="./departments.php" class="btn btn-primary text-white px-4">View All</a>
                </div>
    </section>

    <!-- Partners Section -->
    <section class="py-5 align-items-center partner-section bg-light">
        <div class="container-flex ms-2 me-2 p-3">
            <h2 class="text-center fw-bold mb-5 text-dark">
                Our Partners
            </h2>

            <div class="row g-2 justify-content-center">
                <div class="col-6 col-md-4 col-lg-2">
                    <img class="partner-card bg-info rounded d-flex  justify-content-center text-white"
                        src="./assets/img/hiptex_logo.jpg" alt="" />
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <img class="partner-card bg-info rounded d-flex align-items-center justify-content-center text-white logos"
                        src="./assets/img/uba_logo.png" alt="" />
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <img class="partner-card bg-info rounded d-flex align-items-center justify-content-center text-white logos"
                        src="./assets/img/uba_logo.png" alt="" />
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <img class="partner-card bg-info rounded d-flex align-items-center justify-content-center text-white logos"
                        src="./assets/img/uba_logo.png" alt="" />
                </div>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section class="py-5 bg-white">
        <div class="container-flex ms-2 me-2 p-3">
            <div class="text-center mb-5">
                <div class="d-flex align-items-center justify-content-center mb-4">
                    <hr class="flex-grow-1 me-3" style="max-width: 100px" />
                    <h2 class="fw-bold text-black mb-0">News</h2>
                    <hr class="flex-grow-1 ms-3" style="max-width: 100px" />
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-lg-4">
                    <h3 class="h5 fw-semibold mb-4">Last news</h3>
                    <div class="mb-3 border-start border-primary border-4 ps-3">
                        <p class="text-muted small mb-0">
                            New academic year begins with record enrollment numbers.
                            Students from across the region join WIPEG for quality
                            education.
                        </p>
                    </div>
                    <div class="border-start border-primary border-4 ps-3">
                        <p class="text-muted small mb-0">
                            WIPEG announces new partnership with leading industry players to
                            enhance internship opportunities.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4">
                    <h3 class="h5 fw-semibold mb-4">Achievements</h3>
                    <div class="card border">
                        <div class="card-body">
                            <p class="text-white small lh-lg mb-0">
                                WIPEG students excel in national competitions and secure
                                prestigious positions in various companies. Our graduates
                                continue to make significant contributions to their respective
                                fields.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <h3 class="h5 fw-semibold mb-4">Testimonials</h3>
                    <div class="card  border">
                        <div class="card-body">
                            <img src="./assets/img/programs/card.jpg" alt="Business Management"
                                class="text-center img-fluid my-3" style="max-height: 50px;" />
                            <p class="text-white small lh-lg mb-2">
                                "WIPEG provided me with the skills and knowledge I needed to
                                succeed in my career. The practical approach to learning and
                                supportive faculty made all the difference."
                            </p>
                            <p class="text-muted" style="font-size: 0.75rem">
                                - Alumni, Class of 2023
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center">
                <a href="./news.php" class="btn btn-primary">More...</a>
            </div>
        </div>
    </section>

    <?php
    include_once("././includes/banner.php");
    include_once("././includes/footer.php");
    ?>
    <script src="./assets/bootstrap-5.3.5-dist/js/bootstrap.bundle.js"></script>
    <script src="./assets/js/script.js"></script>
</body>

</html>