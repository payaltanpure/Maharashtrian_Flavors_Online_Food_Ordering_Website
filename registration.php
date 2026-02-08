<?php
include "connect.php";
session_start();

// Create a log table if it doesn't exist
try {
    $conn->query("
        CREATE TABLE IF NOT EXISTS registration_log (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_email VARCHAR(100),
            registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Trigger creation via PHP cannot use DELIMITER, so we check if trigger exists first
    $checkTrigger = $conn->query("SHOW TRIGGERS LIKE 'registration1'");
    if ($checkTrigger->num_rows == 0) {
        $conn->query("
            CREATE TRIGGER after_registration_insert
            AFTER INSERT ON registration1
            FOR EACH ROW
            INSERT INTO registration_log (user_email) VALUES (NEW.email)
        ");
    }

} catch (Exception $e) {
    // Ignore errors
}

// Registration logic
$success = false;

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['pass'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $city = $_POST['city'];

    $insert = "INSERT INTO `registration1`(`name`, `email`, `password`, `gender`, `age`, `city`) 
               VALUES ('$name','$email','$pass','$gender','$age','$city')";
    


    $result = $conn->query($insert);

    if ($result) {
        $success = true; // Registration successful
    }

    /*$sql = "CREATE INDEX index_email ON registration1(email)";

   if ($conn->query($sql) === TRUE) {
        echo "Index created successfully!";
    } else {
        echo "Error creating index: " . $conn->error;
    }*/

    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Maharashtrian Flavours</title>

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />
    <link href="lib/twentytwenty/twentytwenty.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary m-1" role="status"><span class="sr-only">Loading...</span></div>
        <div class="spinner-grow text-dark m-1" role="status"><span class="sr-only">Loading...</span></div>
        <div class="spinner-grow text-secondary m-1" role="status"><span class="sr-only">Loading...</span></div>
    </div>
    <!-- Spinner End -->

    <!-- Topbar Start -->
    <div class="container-fluid bg-light ps-5 pe-0 d-none d-lg-block">
        <div class="row gx-0">
            <div class="col-md-6 text-center text-lg-start mb-2 mb-lg-0">
                <div class="d-inline-flex align-items-center">
                    <small class="py-2"><i class="far fa-clock text-primary me-2"></i>Opening Hours: Mon - Sun : 10.00 am - 09.00 pm</small>
                </div>
            </div>
            <div class="col-md-6 text-center text-lg-end">
                <div class="position-relative d-inline-flex align-items-center bg-primary text-white top-shape px-5">
                    <div class="me-3 pe-3 border-end py-2">
                        <p class="m-0"><i class="fa fa-envelope-open me-2"></i>maharashtrianflavours@gmail.com</p>
                    </div>
                    <div class="py-2">
                        <p class="m-0"><i class="fa fa-phone-alt me-2"></i>+91 78765 56787</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow-sm px-5 py-3 py-lg-0">
        <a href="index.html" class="navbar-brand p-0">
            <h1 class="m-2 text-primary">Maharashtrian Flavours</h1>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto py-0">
                <a href="index.php" class="nav-item nav-link active">Home</a>
                <a href="team.php" class="nav-item nav-link">Our Menu</a>
                <a href="contact.php" class="nav-item nav-link">Contact</a>
                <a href="registration.php" class="nav-item nav-link">Register Here </a>
            </div>
            <a class="nav-link" href="login.php"><button class="btn btn-primary text-light fw-bold">LOG IN</button></a>
            <a class="nav-link" href="appointment.php"><button class="btn btn-primary text-light fw-bold">Order Here</button></a>
        </div>
    </nav>
    <!-- Navbar End -->

    <!-- Registration Form Start -->
    <div class="container-fluid bg-primary bg-appointment mb-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container text-center">
            <div class="row gx-5">
                <div class="col-lg-6 py-5"></div>
                <div class="login-container p-xxl-3">
                    <h2 class="display-3 mb-4 pt-2 text-font-2 text-light">REGISTER TO ORDER</h2>
                    <form id="registrationForm" method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control text-font" name="name" id="name" placeholder=" ">
                                    <label for="name" class="form-label">Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="email" class="form-control text-font" name="email" id="email" placeholder=" ">
                                    <label for="email" class="form-label">Email</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="password" class="form-control text-font" name="pass" id="password" placeholder=" ">
                                    <label for="password" class="form-label">Password</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="password" class="form-control text-font" id="confirmPassword" placeholder=" ">
                                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                                </div>
                            </div>
                        </div>
                        <div class="row text-light">
                            <div class="col-md-6">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="gender" id="male" value="male">
                                    <label class="form-check-label" for="male">Male</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="gender" id="female" value="female">
                                    <label class="form-check-label" for="female">Female</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="number" class="form-control text-font" id="age" name="age" placeholder=" ">
                                    <label for="age" class="form-label">Age</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control text-font" id="city" name="city" placeholder=" ">
                                    <label for="city" class="form-label">City</label>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block fw-bold text-light" name="add">Register</button>
                        <button type="reset" class="btn btn-outline-secondary fw-bold btn-block">Clear</button>
                    </form>
                    <p class="mt-3 pt-2">Already registered? <a href="login.php" class="color-3">Login</a></p>
                </div>
                <div class="col-md-6 login-image pt-4">
                    <img src="images/register/register-bg.gif" class="img-fluid" alt="">
                </div>
            </div>
        </div>
    </div>
    <!-- Registration Form End -->

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-warning">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-font">Successfully Registered</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-white">
                    <p class="text-font">Congratulations! You are registered successfully.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary fw-bold text-white" data-bs-dismiss="modal" onclick="window.location.href = 'login.php';">OK</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
    <script src="lib/twentytwenty/jquery.event.move.js"></script>
    <script src="lib/twentytwenty/jquery.twentytwenty.js"></script>
    <script src="js/main.js"></script>

    <!-- Trigger Modal if registration successful -->
    <?php if(isset($success) && $success): ?>
    <script>
        var successModal = new bootstrap.Modal(document.getElementById('successModal'));
        successModal.show();
    </script>
    <?php endif; ?>
</body>
</html>
