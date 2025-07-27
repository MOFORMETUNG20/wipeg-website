<!-- departments.html placeholder -->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Departments - WIPEG GAROUA</title>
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
    <header class="hero-section text-white text-center py-5">
      <div class="container">
        <h1 class="display-4">Our Programs</h1>
        <p class="lead">
          Explore the diverse professional programs at WIPEG GAROUA
        </p>
      </div>
    </header>
    <section class="py-5">
      <div id="dept-section" class="container">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
          <!-- Sample department card -->
          <!-- START CARD LOOP -->
          <!-- Department 1 -->
          <div class="col">
            <div class="card dept-card h-100">
              <img src="./assets/img/programs/card.jpg" class="card-img-top" alt="Computer Science" />
              <div class="card-body">
                <h5 class="card-title">Computer Science</h5>
                <p class="card-text">
                  Learn programming, data structures, networking, and more to
                  prepare for careers in software engineering and IT.
                  <span class="read-more">
                    Topics include AI, cybersecurity, web development, mobile
                    apps, and systems design. This department offers hands-on
                    labs and real-world project experience to equip students for
                    global tech demands.</span>
                </p>
                <button class="btn btn-info p-2 text-dark read-more-btn">
                  Read More
                </button>
              </div>
            </div>
          </div>
          <!-- Department 2 -->
          <div class="col">
            <div class="card dept-card h-100">
              <img src="./assets/img/wipeg_logo.jpg" class="card-img-top" alt="Business Management" />
              <div class="card-body">
                <h5 class="card-title">Business Management</h5>
                <p class="card-text">
                  Understand strategic planning, marketing, finance, and
                  leadership in today’s competitive business environment.
                  <span class="read-more">
                    The department emphasizes entrepreneurship, case studies,
                    digital business tools, and internships that link theory to
                    practice.</span>
                </p>
                <button class="btn btn-info p-2 text-white read-more-btn">
                  Read More
                </button>
              </div>
            </div>
          </div>

          <!-- Department 3 -->
          <div class="col">
            <div class="card dept-card h-100">
              <img src="./assets/img/programs/card.jpg" class="card-img-top" alt="Health Sciences" />
              <div class="card-body">
                <h5 class="card-title">Health Sciences</h5>
                <p class="card-text">
                  Training students in health promotion, basic clinical skills,
                  first aid, and disease prevention.
                  <span class="read-more">
                    This department is dedicated to developing ethical
                    healthcare professionals with practical exposure and
                    community service.</span>
                </p>
                <button class="btn btn-info p-2 text-white read-more-btn">
                  Read More
                </button>
              </div>
            </div>
          </div>

          <!-- Department 4 -->
          <div class="col">
            <div class="card dept-card h-100">
              <img src="./assets/img/programs/card.jpg" class="card-img-top" alt="Accounting & Finance" />
              <div class="card-body">
                <h5 class="card-title">Accounting & Finance</h5>
                <p class="card-text">
                  Provides in-depth training in bookkeeping, financial analysis,
                  taxation, and auditing.
                  <span class="read-more">
                    Learn to prepare and interpret financial reports and
                    understand local and international financial
                    regulations.</span>
                </p>
                <button class="btn btn-info p-2 text-white read-more-btn">
                  Read More
                </button>
              </div>
            </div>
          </div>

          <!-- Department 5 -->
          <div class="col">
            <div class="card dept-card h-100">
              <img src="./assets/img/programs/card.jpg" class="card-img-top" alt="Electrical Engineering" />
              <div class="card-body">
                <h5 class="card-title">Electrical Engineering</h5>
                <p class="card-text">
                  Focus on circuit theory, power systems, electronics, and
                  renewable energy applications.
                  <span class="read-more">
                    Students gain experience in labs with simulations and
                    field-based energy systems.</span>
                </p>
                <button class="btn btn-info p-2 text-white read-more-btn">
                  Read More
                </button>
              </div>
            </div>
          </div>

          <!-- Department 6 -->
          <div class="col">
            <div class="card dept-card h-100">
              <img src="./assets/img/programs/card.jpg" class="card-img-top" alt="Mechanical Engineering" />
              <div class="card-body">
                <h5 class="card-title">Mechanical Engineering</h5>
                <p class="card-text">
                  Gain knowledge in thermodynamics, design, materials, and
                  industrial automation.
                  <span class="read-more">
                    Emphasis is placed on innovation, manufacturing processes,
                    and technical drawing for practical implementation.</span>
                </p>
                <button class="btn btn-info p-2 text-white read-more-btn">
                  Read More
                </button>
              </div>
            </div>
          </div>

          <!-- Department 7 -->
          <div class="col">
            <div class="card dept-card h-100">
              <img src="./assets/img/programs/card.jpg" class="card-img-top" alt="Education & Pedagogy" />
              <div class="card-body">
                <h5 class="card-title">Education & Pedagogy</h5>
                <p class="card-text">
                  Offers teacher training with emphasis on classroom management,
                  curriculum development, and child psychology.
                  <span class="read-more">
                    Practical teaching experience and use of modern
                    instructional methods are part of the program.</span>
                </p>
                <button class="btn btn-info p-2 text-white read-more-btn">
                  Read More
                </button>
              </div>
            </div>
          </div>

          <!-- Department 8 -->
          <div class="col">
            <div class="card dept-card h-100">
              <img src="./assets/img/programs/card.jpg" class="card-img-top" alt="Law & Legal Studies" />
              <div class="card-body">
                <h5 class="card-title">Law & Legal Studies</h5>
                <p class="card-text">
                  Covers legal systems, criminal law, civil rights, and ethics.
                  <span class="read-more">
                    Students learn critical thinking and advocacy with mock
                    trials and research work.</span>
                </p>
                <button class="btn btn-info p-2 text-white read-more-btn">
                  Read More
                </button>
              </div>
            </div>
          </div>

          <!-- Department 9 -->
          <div class="col">
            <div class="card dept-card h-100">
              <img src="./assets/img/programs/card.jpg" class="card-img-top" alt="Agricultural Science" />
              <div class="card-body">
                <h5 class="card-title">Agricultural Science</h5>
                <p class="card-text">
                  Learn modern farming, soil science, irrigation, and
                  agribusiness management.
                  <span class="read-more">
                    We combine field work with technology-based farming
                    solutions to enhance food production.</span>
                </p>
                <button class="btn btn-info p-2 text-white read-more-btn">
                  Read More
                </button>
              </div>
            </div>
          </div>

          <!-- Department 10 -->
          <div class="col">
            <div class="card dept-card h-100">
              <img src="./assets/img/programs/card.jpg" class="card-img-top" alt="Media & Communication" />
              <div class="card-body">
                <h5 class="card-title">Media & Communication</h5>
                <p class="card-text">
                  Study journalism, digital media, content creation, and PR
                  practices for the modern world.
                  <span class="read-more">
                    Courses cover storytelling, social media strategy, ethics in
                    media, and practical audio/video production.</span>
                </p>
                <button class="btn btn-info p-2 text-white read-more-btn">
                  Read More
                </button>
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