<!-- admission.html placeholder -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdmissionPage - WIPEG GAROUA</title>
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
    ?>
    <header class="hero-section text-white py-5">
        <div class="container">
            <p class="lead text-yellow align-items-start">
                ADMISSION
            </p>
            <h1 class="display-4 text-center">APPLY TO WIPEG</h1>
        </div>
    </header>
    <div class="row mt-3">
        <div class="col-md-6 card  bg-white text-black">
            <div class="row  p-2">
                <p class="text-alignment-center text-wrap">
                    We are honored that you have considered to be part of our University and Family. Our Admission
                    Process is very simple. You can either use the “Application Form” button below to download the
                    admission form, complete the form and email it (to admissions@wipeg.com), or just fill out the
                    Online Form on the website. Please provide as much information as possible. You can also email
                    any of our administrators or call directly.
                </p>
            </div>
            <div class="row  text-center ms-4 p-2">
                <div class="col-md-6 mb-2">
                    <button href="" class="btn btn-primary text-white">Application form</button>
                </div>
                <div class="col-md-6">
                    <a href="./admission_form.php" class="btn  btn-primary text-white">Fill Online Form <i
                            class="bi bi-arrow-right text-white"></i></a>
                </div>
            </div>
        </div>
        <div class="col-md-6 card bg-white h-100 text-black border ml-3 p-2">
            <div class="row text-wrap">
                <div class="">
                    <h3 class="text-center card-header bg-info fst-normal">Documents to be Attached to this Application
                        Form
                        <h3>
                            <!-- Tab Buttons -->
                            <div class="tab-buttons text-center p-2 ms-1">
                                <button class="tab-button ms-2 active" data-tab="hnd">HND PROGRAM</button>
                                <button class="tab-button" data-tab="bachelor">BACHELORS/MASTER PROGRAM</button>
                            </div>
                            <!-- Tab Content -->
                            <div id="hnd" class="tab-content active">
                                <h4 class="card-header text-center">Header 1</h4>
                                <p>
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Veritatis aspernatur
                                    quam
                                    adipisci, illum sunt ex officia iure, repudiandae voluptates sed ratione
                                    quisquam!
                                    Lorem ipsum dolor sit amet, consectetur adipisicing elit. Debitis, possimus optio
                                    aliquid cupiditate dolorem obcaecati sit. Inventore optio eum dolore provident
                                    culpa? Minima a repudiandae sequi quia corrupti. Autem, saepe.
                                </p>
                            </div>
                            <div id="bachelor" class="tab-content">
                                <h4 class="card-header text-center">Header 2</h4>
                                <p>This section is for Bachelors/Master program documents. Provide official
                                    transcripts,
                                    degree certificates, and other required documents.
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Unde rerum reiciendis
                                    voluptatem magnam dolor dicta incidunt veniam quod nisi debitis, sequi odit
                                    distinctio nam itaque nihil molestias ab cumque laboriosam!
                                </p>
                            </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row card">
        <div class="col-lg-12 col-md-6">
            <p class="text-center card-body bg-white text-black">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque et, id, illo quibusdam voluptates
                expedita modi voluptatum pariatur maxime maiores tenetur sint! Voluptatem magnam minus libero, sequi
                nam
                saepe qui?
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque et, id, illo quibusdam voluptates
                expedita modi voluptatum pariatur maxime maiores tenetur sint! Voluptatem magnam minus libero, sequi
                nam
                saepe qui?
            </p>
        </div>
    </div>
    </div>
    <?php
    include_once("././includes/footer.php");
    ?>
    <script src="./assets/bootstrap-5.3.5-dist/js/bootstrap.bundle.js"></script>
    <script src="./assets/js/script.js"></script>
</body>

</html>