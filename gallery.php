<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Darcel Couture |Gallery</title>
    <link rel="shortcut icon" href="./image/darcel logo.png" type="image/x-icon">
    <link rel="stylesheet" href="./bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="./fontawesome-free-7.1.0-web/css/all.css">
    <link rel="stylesheet" href="./CSS/gallery.css">
<!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>

    <!-- navbar -->

  <!-- NAV SECTION -->


    <nav class="navbar navbar-expand-lg luxury-navbar">
        <div class="container">

            <!-- LEFT: LOGO -->
            <a class="navbar-brand" href="./indexpage.html">
                <img src="./image/darcel logo.png" alt="Darcel Couture Logo" class="logo">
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
                        <a class="nav-link active" href="./indexpage.html">Home</a>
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

                        <a class="nav-link" href="./contactus.html">Contact</a>
                    </li>

                </ul>

                <!-- <div class="modal fade" id="contactModal">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content p-4">

                            <h5 class="mb-3 text-center">Contact Us</h5>

                            <form>
                                <input type="text" class="form-control mb-3" placeholder="Your Name">
                                <input type="email" class="form-control mb-3" placeholder="Email">
                                <textarea class="form-control mb-3" rows="4" placeholder="Message"></textarea>

                                <button class="btn btn-info w-100">Send Message</button>
                            </form>

                        </div>
                    </div>
                </div> -->


                <!-- RIGHT SEARCH -->
                <div class="d-flex align-items-center">
                    <button class="search-btn" data-bs-toggle="modal" data-bs-target="#searchModal">
                        <i class="bi bi-search">search</i>
                    </button>
                </div>

            </div>
        </div>

        <div class="modal fade" id="searchModal">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content p-4">

                    <input type="text" class="form-control form-control-lg" placeholder="Search items...">

                </div>
            </div>
        </div>

    </nav>

    <!-- gallery -->

    <section class="containe my-5">
        <div class="row g-3 gallery">

            <div class="text-center gallery-h">
                <h1>Gallery</h1>
            </div>

            <!-- Gallery Item -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/cece shorts 1.webp" class="img-main" alt="">
                    <img src="./image/gallery imgs/cece shorts 2.jpg" class="img-hover" alt="">
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/aby 1.webp" class="img-main" alt="">
                    <img src="./image/gallery imgs/aby 2.jpg" class="img-hover" alt="">
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/dere 1.webp" class="img-main" alt="">
                    <img src="./image/gallery imgs/dere 2.jpg" class="img-hover" alt="">
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/amy 1.jpg" class="img-main" alt="">
                    <img src="./image/gallery imgs/amy 2.webp" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/angie 1.jpg" class="img-main" alt="">
                    <img src="./image/gallery imgs/angie 2.webp" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/bebe 1.webp" class="img-main" alt="">
                    <img src="./image/gallery imgs/bebe 2.webp" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/belize 1.webp" class="img-main" alt="">
                    <img src="./image/gallery imgs/belize 2.webp" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/chad 1.jpg" class="img-main" alt="">
                    <img src="./image/gallery imgs/chad 2.jpg" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/dakar wrap top 1.webp" class="img-main" alt="">
                    <img src="./image/gallery imgs/dakar wrap top 2.webp" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/amber 1.jpg" class="img-main" alt="">
                    <img src="./image/gallery imgs/amber 2.webp" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/idara 1.webp" class="img-main" alt="">
                    <img src="./image/gallery imgs/idara 2.webp" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/kigali 1.webp" class="img-main" alt="">
                    <img src="./image/gallery imgs/kigali 2.jpg" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/ife 1.webp" class="img-main" alt="">
                    <img src="./image/gallery imgs/ife 2.webp" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/loni kimono 1.webp" class="img-main" alt="">
                    <img src="./image/gallery imgs/loni kimono 2.jpg" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/meji 1.jpg" class="img-main" alt="">
                    <img src="./image/gallery imgs/meji 2.jpg" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/mora 1.webp" class="img-main" alt="">
                    <img src="./image/gallery imgs/mora 2.webp" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/nema 1.jpg" class="img-main" alt="">
                    <img src="./image/gallery imgs/nema 2.jpg" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/nenye 1.webp" class="img-main" alt="">
                    <img src="./image/gallery imgs/nenye 2.webp" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/tola 1.webp" class="img-main" alt="">
                    <img src="./image/gallery imgs/tola 2.webp" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/olaedo 1.jpg" class="img-main" alt="">
                    <img src="./image/gallery imgs/olaedo 2.jpg" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/olaudo 1.webp" class="img-main" alt="">
                    <img src="./image/gallery imgs/olaudo 2.webp" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/tiwi 1.jpg" class="img-main" alt="">
                    <img src="./image/gallery imgs/tiwi 2.webp" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/odochi 1.webp" class="img-main" alt="">
                    <img src="./image/gallery imgs/odochi 2.webp" class="img-hover" alt="">
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="img-box">
                    <img src="./image/gallery imgs/zaria 1.jpg" class="img-main" alt="">
                    <img src="./image/gallery imgs/zaria 2.jpg" class="img-hover" alt="">
                </div>
            </div>


        </div>
    </section>


    <!-- pagination -->


    <nav aria-label="...">
        <ul class="pagination justify-content-center">
            
            <li class="page-item"><a class="page-link" href="./indexpage.html">Prev</a></li>
            <li class="page-item active"><a class="page-link bg-info" href="#">1</a></li>
            <li class="page-item "><a class="page-link" href="#">2</a></li>
            
        </ul>
    </nav>


    <!-- Quick Links Section -->
    <section class=" text-light py-5 mt-5 quick-links">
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
                            <a href="./contactus.html" class="text-light text-decoration-none">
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
                        
                        </li>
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
                            <a href="#" class="text-light text-decoration-none" target="_blank">
                                <i class="fa-brands fa-instagram me-2"></i>Instagram
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="https://wa.me/2348038880152" class="text-light text-decoration-none" target="_blank">
                                <i class="fa-brands fa-whatsapp me-2"></i>Whatsapp
                            </a>
                        </li>

                    </ul>
                </div>

            </div>
        </div>

        <footer class="text-center">
        © 2026 Darcel Couture. All Rights Reserved.
    </footer>
    </section>


<a href="https://wa.me/2348038880152?text=Hello%20Darcel%20Couture,%20I%20want%20to%20make%20an%20order" 
   class="whatsapp-float"
   target="_blank">
   <i class="fab fa-whatsapp"></i>
</a>


    <script src="./bootstrap-5.3.8-dist/js/bootstrap.bundle.js"></script>
</body>

</html>