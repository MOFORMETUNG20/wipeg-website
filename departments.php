<!-- departments.html placeholder -->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Programs - WIPEG GAROUA</title>
  <link href="./assets/bootstrap-5.3.5-dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="./assets/bootstrap-icons-1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <link rel="stylesheet" href="./assets/css/style.css">
</head>
<style>
  .dept-card img {
    object-fit: cover;
    height: 200px;
  }

  .read-more {
    display: none;
  }
</style>

<body>
  <?php
  include_once("././includes/header.php");
  include_once("././includes/navbar.php");
  include '././includes/back-to-top.html';
  ?>
  <div class="main-content">
    <header class="hero-section text-white text-center p-5">
      <div class="container">
        <h1 class="display-4">Our Programs</h1>
        <p class="lead">
          Explore the diverse professional programs at WIPEG GAROUA
        </p>
      </div>
    </header>
    <section class="container-flex py-5">
      <div id="dept-section" class="container">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
          <!-- Sample department card -->
          <!-- START CARD LOOP -->
          <!-- Department 1 -->
          <div class="col-md-4">
            <div class="card dept-card h-100">
              <img src="./assets/img/programs/card.jpg" class="card-img-top" alt="Computer Science" />
              <div class="card-body">
                <h5 class="card-title">COMPUTER ENGINEERING</h5>
                <p class="card-text">
                  Learn programming, data structures, networking, and more to
                  prepare for careers in software engineering and IT.
                  This department offers hands-on labs and real-world project experience to equip students for
                  global tech demands.
                </p>
                <a href="./programs/computer_engineering.php" class="btn btn-primary read-more-btn">learn
                  More</a>
              </div>
            </div>
          </div>
          <!-- Department 2 -->
          <div class="col-md-4">
            <div class="card dept-card h-100">
              <img src="./assets/img/programs/card.jpg" class="card-img-top" alt="Health Sciences" />
              <div class="card-body">
                <h5 class="card-title">MEDICAL AND BIOMEDICAL SCIENCES</h5>
                <p class="card-text">
                  Training students in health promotion, basic clinical skills,
                  first aid, and disease prevention.
                  This department is dedicated to developing ethical
                  healthcare professionals with practical exposure and
                  community service.
                </p>
                <a href="./programs/biomedicals.php" class="btn btn-primary read-more-btn">learn
                  More</a>
              </div>
            </div>
          </div>
          <!-- Department 3 -->
          <div class="col-md-4">
            <div class="card dept-card h-100">
              <img src="./assets/img/programs/card.jpg" class="card-img-top" alt="Accounting & Finance" />
              <div class="card-body">
                <h5 class="card-title">HOME ECONOMICS</h5>
                <p class="card-text">
                  Provides in-depth training in bookkeeping, financial analysis,
                  taxation, and auditing.
                  Learn to prepare and interpret financial reports and
                  understand local and international financial
                  regulations.
                  <a href="./programs/home_economics.php" class="btn btn-primary read-more-btn">learn
                    More</a>
              </div>
            </div>
          </div>
          <!-- Department 4 -->
          <div class="col-md-4">
            <div class="card dept-card h-100">
              <img src="./assets/img/programs/card.jpg" class="card-img-top" alt="Accounting & Finance" />
              <div class="card-body">
                <h5 class="card-title">BUSINESS AND FINANCE</h5>
                <p class="card-text">
                  Provides in-depth training in bookkeeping, financial analysis,
                  taxation, and auditing.
                  Learn to prepare and interpret financial reports and
                  understand local and international financial
                  regulations.
                </p>
                <a href="./programs/business_finance.php" class="btn btn-primary read-more-btn">learn
                  More</a>
              </div>
            </div>
          </div>
          <!-- Department 5 -->
          <div class="col-md-4">
            <div class="card dept-card h-100">
              <img src="./assets/img/programs/card.jpg" class="card-img-top" alt="Education & Pedagogy" />
              <div class="card-body">
                <h5 class="card-title">EDUCATION</h5>
                <p class="card-text">
                  Offers teacher training with emphasis on classroom management,
                  curriculum development, and child psychology.
                  Practical teaching experience and use of modern
                  instructional methods are part of the program.
                </p>
                <a href="./programs/education.php" class="btn btn-primary read-more-btn">learn
                  More</a>
              </div>
            </div>
          </div>

          <!-- Department 6 -->
          <div class="col-md-4">
            <div class="card dept-card h-100">
              <img src="./assets/img/programs/card.jpg" class="card-img-top" alt="Law & Legal Studies" />
              <div class="card-body">
                <h5 class="card-title">LEGAL CAREERS</h5>
                <p class="card-text">
                  Covers legal systems, criminal law, civil rights, and ethics.
                  Students learn critical thinking and advocacy with mock
                  trials and research work.
                </p>
                <a href="./programs/legal_careers.php" class="btn btn-primary read-more-btn">learn
                  More</a>
              </div>
            </div>
          </div>
          <!-- Department 7 -->
          <div class="col-md-4">
            <div class="card dept-card h-100">
              <img src="./assets/img/programs/card.jpg" class="card-img-top" alt="Agricultural Science" />
              <div class="card-body">
                <h5 class="card-title">AGRICULTURAL AND FOOD SCIENCES</h5>
                <p class="card-text">
                  Learn modern farming, soil science, irrigation, and
                  agribusiness management.
                  We combine field work with technology-based farming
                  solutions to enhance food production.
                </p>
                <a href="./programs/agriculture.php" class="btn btn-primary read-more-btn">learn
                  More</a>
              </div>
            </div>
          </div>
          <!-- Department 8 -->
          <div class="col-md-4">
            <div class="card dept-card h-100">
              <img src="./assets/img/programs/card.jpg" class="card-img-top" alt="Media & Communication" />
              <div class="card-body">
                <h5 class="card-title">MANAGEMENT</h5>
                <p class="card-text">
                  Study journalism, digital media, content creation, and PR
                  practices for the modern world.
                  Courses cover storytelling, social media strategy, ethics in
                  media, and practical audio/video production.
                </p>
                <a href="./programs/management.php" class="btn btn-primary read-more-btn">learn
                  More</a>
              </div>
            </div>
          </div>
          <!-- END CARD LOOP -->
        </div>
      </div>
    </section>

  </div>
  <?php
  include_once("././includes/banner.php");
  include_once("././includes/footer.php");
  ?>
  <script src="./assets/js/script.js"></script>
  <script src="./assets/bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>