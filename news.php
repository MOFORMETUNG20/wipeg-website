<!-- news.html placeholder -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News - WIPEG GAROUA </title>
    <!-- Bootstrap CSS -->
    <link href="./assets/bootstrap-5.3.5-dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="./assets/bootstrap-icons-1.11.3/font/bootstrap-icons.css" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="./assets/css/style.css" />
</head>
<?php
include_once("././includes/header.php");
include_once("././includes/navbar.php");
include '././includes/back-to-top.html';
?>

<body>

    <div class="hero-section fw-bold text-white text-center">
        <div class="container py-5">
            <h1 class="display-4">LATEST UPDATES</h1>
        </div>
    </div>
    <div class="container-flex p-4">
        <!-- Section: Latest News -->
        <h2 class="section-title">Latest News</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card">
                    <img src="./assets/img/img2.jpg" class="card-img-top" alt="News Image">
                    <div class="card-body">
                        <h5 class="card-title">Campus Renovation Completed</h5>
                        <p class="card-text">Our campus now boasts a newly renovated science block with modern labs
                            and smart classrooms.</p>
                        <a href="#" class="btn btn-primary btn-sm">Read More</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <img src="./assets/img/img2.jpg" class="card-img-top" alt="News Image">
                    <div class="card-body">
                        <h5 class="card-title">New Courses Launched</h5>
                        <p class="card-text">We’ve launched 5 new career-oriented programs in AI, Cybersecurity, and
                            Data Science.</p>
                        <a href="#" class="btn btn-primary btn-sm">Read More</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <img src="./assets/img/img2.jpg" class="card-img-top" alt="News Image">
                    <div class="card-body">
                        <h5 class="card-title">Partnership with Google</h5>
                        <p class="card-text">Google joins us as a strategic partner in developing tech curriculum
                            and internships.</p>
                        <a href="#" class="btn btn-primary btn-sm">Read More</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section: Achievements -->
        <h2 class="section-title mt-5">Achievements</h2>
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="card p-3">
                    <div class="card-body">
                        <h4 class="card-title text-success">Best Innovation Award</h4>
                        <p class="card-text">Our robotics team won the 2024 National Tech Innovation Challenge.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <div class="card-body">
                        <h4 class="card-title text-primary">98% Graduation Rate</h4>
                        <p class="card-text">Our 2024 class had the highest graduation success rate in the region.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <div class="card-body">
                        <h4 class="card-title text-warning">Global Recognition</h4>
                        <p class="card-text">Featured in UNESCO’s list of top performing schools in Africa.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section: Testimonials -->
        <h2 class="section-title mt-5">Testimonials</h2>
        <div class="row">
            <div class="col-md-6">
                <div class="testimonial">
                    <p>“The school has transformed my child into a confident and capable young adult. The staff are
                        exceptional!”</p>
                    <h6 class="mb-0">— Mrs. Angela M., Parent</h6>
                </div>
            </div>
            <div class="col-md-6">
                <div class="testimonial">
                    <p>“Being a part of this institution gave me the foundation to become a successful engineer
                        today.”</p>
                    <h6 class="mb-0">— Samuel L., Alumni</h6>
                </div>
            </div>
            <div class="col-md-6">
                <div class="testimonial">
                    <p>“This school gave me opportunities I never thought possible. From coding to debating, I did
                        it all.”</p>
                    <h6 class="mb-0">— Amina K., Student</h6>
                </div>
            </div>
        </div>
    </div>
    <?php
    include_once("././includes/banner.php");
    include_once("././includes/footer.php");
    ?>
    <script src="./assets/bootstrap-5.3.5-dist/js/bootstrap.bundle.js"></script>
    <script src="./assets/js/script.js"></script>
</body>


</html>