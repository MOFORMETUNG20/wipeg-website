<!-- contact.html placeholder -->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - WIPEG GAROUA</title>
    <link href="./assets/bootstrap-5.3.5-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="./assets/bootstrap-icons-1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/style.css">
</head>

<body>
    <?php
    include_once("././includes/header.php");
    include_once("././includes/navbar.php");
    ?>
    <div class="main-content">
        <!-- Hero Section -->
        <div class="hero-section pt-5 text-white text-center">
            <div class="container pt-5">
                <h1 class="display-4">Contact Us</h1>
                <p class="lead">We'd love to hear from you. Get in touch with WIPEG GAROUA today.</p>
            </div>
        </div> <!-- Contact Form & Info -->
        <section class="container-flex end-hero py-5">
            <div class="container p-4">
                <div class="row g-5">
                    <!-- Contact Info -->
                    <div class="col-md-5">
                        <div class="info-box mb-4">
                            <h5><i class="bi bi-telephone me-2"></i>Phone</h5>
                            <p>+237 693 XX XX XX<br>+237 680 XX XX XX</p>
                        </div>
                        <div class="info-box mb-4">
                            <h5><i class="bi bi-envelope me-2"></i>Email</h5>
                            <p>info@wipeg.com</p>
                        </div>
                        <div class="info-box mb-4">
                            <h5><i class="bi bi-geo-alt me-2"></i>Address</h5>
                            <p>WIPEG GAROUA, North Region, Cameroon</p>
                        </div>
                        <div class="info-box">
                            <h5><i class="bi bi-share me-2"></i>Follow Us</h5>
                            <div class="social-icons">
                                <a href="#" target="_blank" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                                <a href="#" target="_blank" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                                <a href="#" target="_blank" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                                <a href="#" target="_blank" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                                <a href="#" target="_blank" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                    </div><!-- Contact Form -->
                    <div class="col-md-7">
                        <div class="contact-card">
                            <h4 class="mb-4">Send Us a Message</h4>
                            <form>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Your Name</label>
                                    <input type="text" class="form-control" id="name" placeholder="John Doe" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" placeholder="you@example.com"
                                        required>
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control" id="message" rows="5" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </section>
        <!-- Google Map -->
        <section>
            <div class="container">
                <div class="ratio ratio-16x9">
                    <iframe title="google_map" src="https://www.google.com/maps?q=Garoua,+Cameroon&output=embed"
                        width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </section>
    </div>
    <?php
    include_once("././includes/banner.php");
    include_once("././includes/footer.php");

    ?>
    <script src="./assets/bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>