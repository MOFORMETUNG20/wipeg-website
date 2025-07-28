<!DOCTYPE html>
<html lang="EN">

<head>
    <meta charset="utf-8" />
    <meta name="VIEWport" content="width=device-width, initial-scale=1.0" />
    <title>Admission Form - WIPEG GAROUA</title>
    <link href="./assets/bootstrap-5.3.5-dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="./assets/bootstrap-icons-1.11.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="./assets/css/style.css">
</head>

<body style="background-color: #2c003e; color: #fff">
    <?php
    include_once("././includes/header.php");
    include_once("././includes/navbar.php");
    include '././includes/back-to-top.html';
    ?>
    <div class="hero-section">
        <div class="hero-section container-flex  main-content m-5 p-4 rounded m-5"
            style="background-color:rgb(12, 52, 112)">
            <h2 class="text-center mb-4 fw-bold" style="color:rgb(209, 179, 10)">
                ADMISSION FORM
            </h2>
            <div class="container-fluid m-4 p-4">
                <form id="admissionForm ">
                    <div class="row">
                        <!-- Personal Information -->
                        <div class="col-md-5">
                            <h6 class="mb-3">Personal Information</h6>
                            <label for="FirstName">First Name</label>
                            <input class="form-control mb-2" name="FirstName" placeholder="First Name" />
                            <label for="LastName">Last Name</label>
                            <input class="form-control mb-2" name="LastName" placeholder=" Last Name" />
                            <label for="DOB">Date of birth</label>
                            <input type="date" name="DOB" title="date" class="form-control mb-2" />
                            <label for="POB">Place of Birth</label>
                            <input class="form-control mb-2" name="POB" placeholder="Place of Birth" />
                            <label for="Nationality">Nationality</label>
                            <input class="form-control mb-2" name="Nationality" placeholder="Nationality" />
                            <label for="Email">Email Address</label>
                            <input class="form-control mb-2" name="Email" placeholder="Email Address" />
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="Division">Division of origin</label>
                                    <input class="form-control mb-2" name="Division" placeholder="Division of Origin" />
                                </div>
                                <div class="col-md-6">
                                    <label for="Gender">Gender</label>
                                    <input class="form-control mb-2" name="Gender" placeholder="Gender" />
                                </div>
                            </div>
                        </div>
                        <!-- Program Info -->
                        <div class="col-md-3 mt-4">
                            <label for="Country">Country</label>
                            <input class="form-control mb-2" placeholder="Country" />
                            <label for="Phone">Phone Number</label>
                            <input class="form-control mb-2" name="Phone" placeholder="Phone Number" />
                            <label for="Program">Program</label>
                            <select name="Program" title="program" class="form-select mb-2">
                                <option>Select program</option>
                                <option>Science</option>
                                <option>Arts</option>
                                <option>Commercial</option>
                            </select>
                            <label for="Level">Level</label>
                            <select name="Level" title="level" class="form-select mb-2">
                                <option>Select option</option>
                                <option>Level 1</option>
                                <option>Level 2</option>
                            </select>
                            <label for="Region">Region of Origin</label>
                            <input class="form-control mb-2" name="Region" placeholder="Region of Origin" />
                            <label for="City">City/Town</label>
                            <input class="form-control mb-2" name="City" placeholder="City/Town" />

                            <label for="Picture">Upload 4 X 4 picture</label>
                            <input type="file" title="picture" name="Picture" class="form-control mb-2" />
                        </div>

                        <!-- Parents Information -->
                        <div class="col-md-4">
                            <h6 class="mb-3">Parents Information</h6>
                            <label for="PersonName">Person's Name</label>
                            <input class="form-control mb-2" name="PersonName" placeholder="Person’s Name" />
                            <label for="PersonCity">City/Town</label>
                            <input class="form-control mb-2" name="PersonCity" placeholder="City/Town" />
                            <label for="Street">Street/Quarter</label>
                            <input class="form-control mb-2" name="Street" placeholder="Street/Quarter" />
                            <label for="PersonPhone">Phone Number</label>
                            <input class="form-control mb-2" name="PersonNumber" placeholder="Phone Number" />
                            <label for="PersonEmail">Email</label>
                            <input class="form-control mb-2" name="PersonEmail" placeholder="Email" />
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="text-center">
                        <button type="submit" class="btn mt-4 px-5 fw-bold"
                            style="background-color: #00e6b8; color: black">
                            SUBMIT
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php
    include_once("././includes/footer.php");
    ?>
    <script src="./assets/bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document
            .getElementById("admissionForm")
            .addEventListener("submit", function (e) {
                e.preventDefault();
                alert("Form submitted successfully!");
            });
    </script>
</body>

</html>