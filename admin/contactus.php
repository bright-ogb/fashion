<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Darcel Couture | Contact Us</title>
    <link rel="stylesheet" href="./CSS/contactus.css">
    <link rel="shortcut icon" href="./image/new logo.png" type="image/x-icon">
    <link rel="stylesheet" href="./fontawesome-free-7.1.0-web/css/all.css">
    <link rel="stylesheet" href="./bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>



<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">


<body>

    <!-- NAV SECTION -->


    <nav class="navbar navbar-expand-lg luxury-navbar fixed-top">
        <div class="container">

            <!-- LEFT: LOGO -->
            <a class="navbar-brand" href="./indexpage.html">
                <img src="./image/new logo.png" alt="Darcel Couture Logo" class="logo">
            </a>

            <!-- MOBILE TOGGLER -->
            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- CENTER + RIGHT CONTENT -->
            <div class="collapse navbar-collapse" id="navbarContent">

                <!-- CENTER MENU -->
                <ul class="navbar-nav mx-auto text-center">

                    <li class="nav-item">
                        <a class="nav-link" href="./indexpage.html">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="./about.html">About</a>
                    </li>

                    <!-- COLLECTION DROPDOWN -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            Collections
                        </a>

                        <ul class="dropdown-menu collection-dropdown">
                            <li><a class="dropdown-item" href="./dresses.html">Dresses</a></li>
                            <li><a class="dropdown-item" href="./jumpsuit.html">Jumpsuits</a></li>
                            <li><a class="dropdown-item" href="./tops.html">Tops</a></li>

                        </ul>
                    </li>

                    <!-- CONTACT MODAL BUTTON -->
                    <li class="nav-item">
                        <!-- <button class="nav-link btn contact-btn" data-bs-toggle="modal" data-bs-target="#contactModal">
                            Contact
                        </button> -->

                        <a class="nav-link active" href="./indexpage.html">Contact</a>
                    </li>

                </ul>

            </div>
        </div>

    </nav>

    <!-- HERO -->
    <section class="contact-hero">
        <h1>Contact Darcel Couture</h1>
        <p>We would love to hear from you</p>
    </section>

    <!-- CONTACT SECTION -->
    <div class="contact-container">
        <div class="contact-wrapper">

            <!-- FORM -->
            <div class="contact-form">
                <h2>Send Us a Message</h2>

                <form>
                    <div class="form-group">
                        <input type="text" placeholder="Full Name" required>
                    </div>

                    <div class="form-group">
                        <input type="email" placeholder="Email Address" required>
                    </div>

                    <div class="form-group">
                        <input type="text" placeholder="Subject">
                    </div>

                    <div class="form-group">
                        <textarea placeholder="Your Message"></textarea>
                    </div>

                    <button class="send-btn" type="submit"><a class="text-light text-decoration-none" href="../admindashboard.php">Send Message</a></button>
                </form>
            </div>

            <!-- INFO -->
            <div class="contact-info">
                <h2>Contact Information</h2>

                <div class="info-item">
                    <i class="fa-solid fa-location-dot"></i>
                    <p>Ajah, Lagos State, Nigeria</p>
                </div>

                <div class="info-item">
                    <i class="fa-solid fa-phone"></i>
                    <p>+234 803 888 0152</p>
                </div>

                <div class="info-item">
                    <i class="fa-solid fa-envelope"></i>
                    <p>info@darcelcouture.com</p>
                </div>

                <div class="info-item">
                    <i class="fa-solid fa-clock"></i>
                    <p>Mon - Sun: 7AM - 9PM</p>
                </div>

                <div class="social-icons">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="http://www.facebook.com/share/18RmzpTt5/?mibextid=wwXlfr" target="_blank"><i
                            class="fab fa-facebook-f"></i></a>
                    <a href="https://wa.me/2348038880152" target="_blank"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

        </div>
    </div>



    <!-- Quick Links Section -->
    <section class="bg-dark text-light py-5 mt-5 quick-links">
        <div class="container">
            <div class="row">

                <!-- Quick Links -->
                <div class="col-md-4 mb-4">
                    <h5 class="text-uppercase mb-3">
                        <i class="fa-solid fa-link me-2"></i>Quick Links
                    </h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="./indexpage.html" class="text-light text-decoration-none">
                                <i class="fa-solid fa-house me-2"></i>Home
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="./about.html" class="text-light text-decoration-none">
                                <i class="fa-solid fa-user me-2"></i>About Us
                            </a>
                        </li>

                        <li>
                            <a href="#" class="text-light text-decoration-none">
                                <i class="fa-solid fa-envelope me-2"></i>Contact
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Support -->
                <div class="col-md-4 mb-4">
                    <h5 class="text-uppercase mb-3">
                        <i class="fa-solid fa-circle-info me-2"></i>Support
                    </h5>
                    <ul class="list-unstyled">

                        <li class="mb-2">
                            <a href="#" class="text-light text-decoration-none">
                                <i class="fa-solid fa-headset me-2"></i>Help Center
                            </a>
                        </li>

                        <li>
                            <a href="./Terms&Conditions.html" class="text-light text-decoration-none">
                                <i class="fa-solid fa-file-contract me-2"></i>Terms & Conditions
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Social Links -->
                <div class="col-md-4 mb-4">
                    <h5 class="text-uppercase mb-3">
                        <i class="fa-solid fa-share-nodes me-2"></i>Follow Us
                    </h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="#" class="text-light text-decoration-none">
                                <i class="fa-brands fa-facebook-f me-2"></i>Facebook
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="#" class="text-light text-decoration-none">
                                <i class="fa-brands fa-instagram me-2"></i>Instagram
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="https://wa.me/2348038880152" class="text-light text-decoration-none"
                                target="_blank">
                                <i class="fa-brands fa-whatsapp me-2"></i>Whatsapp
                            </a>
                        </li>

                    </ul>
                </div>

            </div>
        </div>
        <footer class="text-center text-white">
            <hr>
            © 2026 Darcel Couture. All Rights Reserved.
        </footer>


    </section>
    <a href="https://wa.me/2348038880152?text=Hello%20Darcel%20Couture,%20I%20want%20to%20make%20an%20order"
        class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script src="./bootstrap-5.3.8-dist/js/bootstrap.bundle.js"></script>
</body>