<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Darcel Couture | Home</title>
    <link rel="shortcut icon" href="./image/new logo.png" type="image/x-icon">
    <link rel="stylesheet" href="./bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="./CSS/hero.css">
    <link rel="stylesheet" href="./fontawesome-free-7.1.0-web/css/all.css">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500&display=swap"
        rel="stylesheet">
</head>

<body>



    <!-- NAV SECTION -->


    <nav class="navbar navbar-expand-lg luxury-navbar fixed-top">
        <div class="container ">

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

                    <!-- CONTACT BUTTON -->
                    <li class="nav-item">


                        <a class="nav-link" href="./contactus.html">Contact</a>
                    </li>

                </ul>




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

    <!-- Hero page -->

    <div class="modal fade" id="heroModal" tabindex="-1" aria-labelledby="heroModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="heroModalLabel">
                        Welcome To Darcel couture👋
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p class="text-center">
                        We're thrilled to have you here!
                    </p>

                    <form>
                        <input type="text" class="form-control mb-3" placeholder="Your Name">
                        <input type="email" class="form-control mb-3" placeholder="Email">
                        <input type="email" class="form-control mb-3" placeholder="Phone Number">
                        <textarea class="form-control mb-3" rows="4" placeholder="Message"></textarea>

                        <button class="btn btn-info w-100">Send Message</button>
                    </form>

                </div>

                <div class="modal-footer">
                    <!-- <button
          type="button"
          class="btn btn-secondary"
          data-bs-dismiss="modal"
        >
          Close
        </button> -->
                    <a href="./indexpage.html" class="btn btn-primary">Continue</a>
                </div>

            </div>
        </div>
    </div>

    <section class="hero position-relative overflow-hidden">
        <video class="hero-video" autoplay muted loop playsinline>
            <source src="./video/889e247ec8da45a48c09d859e88994f7.HD-720p-4.5Mbps-70320644.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>

        <div class="container h-100 position-relative z-1">
            <div class="row h-100 align-items-center text-center text-white">
                <div class="hero-content">
                    <h1 class="display-4 fw-bold">Darcel Couture</h1>
                    <p class="lead mb-5">Refreshing, modern taste of traditional fashion.</p>

                    <button type="button" class="btn btn-light btn-lg book-button" data-bs-toggle="modal"
                        data-bs-target="#heroModal">
                        Book an Appointment
                    </button>

                </div>
            </div>
        </div>

        <div class="hero-overlay"></div>

    </section>

    <section class="py-5 trending">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="fw-bold">Trending Collections</h2>
                <p class="text-muted">Discover our most loved styles</p>
            </div>

            <div id="trendCarousel" class="carousel slide" data-bs-ride="carousel">

                <div class="carousel-inner">

                    <div class="carousel-item active">
                        <div class="row">

                            <div class="col-md-4">
                                <div class="trend-card">
                                    <img src="./image/gallery imgs/amber 1.jpg" class="img-fluid">
                                    <h5>Amber Collection</h5>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="trend-card">
                                    <img src="./image/dress/Rose 1.webp" class="img-fluid">
                                    <h5>Rose Dress</h5>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="trend-card">
                                    <img src="./image/gallery imgs/amy 1.jpg" class="img-fluid">
                                    <h5>Amy Jumpsuit</h5>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="carousel-item">
                        <div class="row">

                            <div class="col-md-4">
                                <div class="trend-card">
                                    <img src="./image/tops/3W1A0251.jpg" class="img-fluid">
                                    <h5>Shola Set</h5>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="trend-card">
                                    <img src="./image/tops/3W1A0289.webp" class="img-fluid">
                                    <h5>Hi Lo Top</h5>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="trend-card">
                                    <img src="./image/tops/3W1A0311.webp" class="img-fluid">
                                    <h5>Luxury Top</h5>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#trendCarousel"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>

                <button class="carousel-control-next" type="button" data-bs-target="#trendCarousel"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>

            </div>

        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="fw-bold">Featured Products</h2>
            </div>

            <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">

                <div class="carousel-inner">

                    <div class="carousel-item active">

                        <div class="row">

                            <div class="col-md-3">
                                <div class="product-card">
                                    <img src="./image/tops/TOP & PANT SET.jpg" class="img-fluid">
                                    <h6>Top & Pant Set</h6>
                                    <p>₦45,000</p>
                                    <button class="btn btn-dark btn-sm">View</button>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="product-card">
                                    <img src="./image/tops/3W1A5101.webp" class="img-fluid">
                                    <h6>Luxury Top</h6>
                                    <p>₦38,000</p>
                                    <button class="btn btn-dark btn-sm">View</button>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="product-card">
                                    <img src="./image/tops/3W1A7764.webp" class="img-fluid">
                                    <h6>Hi Lo Top</h6>
                                    <p>₦42,000</p>
                                    <button class="btn btn-dark btn-sm">View</button>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="product-card">
                                    <img src="./image/gallery imgs/zaria 1.jpg" class="img-fluid">
                                    <h6>Kaftan</h6>
                                    <p>₦50,000</p>
                                    <button class="btn btn-dark btn-sm">View</button>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>

    <!-- category SECTION -->

    <section class="category-section">
        <div class="text-center pb-4">
            <h1>Our Collections</h1>
        </div>
        <div class="category-container">

            <!-- TOP -->
            <div class="category-card">
                <img src="./image/gallery imgs/amber 1.jpg" alt="Top">
                <div class="overlay">
                    <a href="./tops.html" class="category-btn">TOP</a>
                </div>
            </div>

            <!-- DRESSES -->
            <div class="category-card">
                <img src="./image/dress/Rose 1.webp" alt="Dresses">
                <div class="overlay">
                    <a href="./dresses.html" class="category-btn">DRESSES</a>
                </div>
            </div>

            <!-- JUMPSUIT -->
            <div class="category-card">
                <img src="./image/gallery imgs/amy 1.jpg" alt="Jumpsuit">
                <div class="overlay">
                    <a href="./jumpsuit.html" class="category-btn">JUMPSUIT</a>
                </div>
            </div>

        </div>

    </section>



    <!-- Gallery -->


    <section class="gallery">
        <div class="containe gap-1 py-5 gallery overflow-hidden">

            <div class="text-center gallery-h">
                <h1>GALLERY</h1>
            </div>
            <div class="row g-4 gallery-list">


                <div class="col-12 col-md-4 col-lg-3 text-center">
                    <a href=""><img src="./image/gallery imgs/zaria 1.jpg" class="gallery-img" alt="Image 1"></a>

                    <div class="img-a">
                        <a href="">KAFTAN</a>
                    </div>
                </div>

                <div class="col-12 col-md-4 col-lg-3 text-center">
                    <a href=""><img src="./image/tops/TOP & PANT SET.jpg" class="gallery-img" alt="Image 2"></a>

                    <div class="img-a">
                        <a href="">TOP & PANT SET</a>
                    </div>
                </div>

                <div class="col-12 col-md-4 col-lg-3 text-center">
                    <a href=""><img src="./image/tops/3W1A0251.jpg" class="gallery-img" alt="Image 3"></a>

                    <div class="img-a">
                        <a href="">SHOLA TOP & PANTS</a>
                    </div>
                </div>

                <div class="col-12 col-md-4 col-lg-3 text-center">
                    <img src="./image/tops/3W1A0289.webp" class="gallery-img" alt="Image 4">

                    <div class="img-a">
                        <a href="">TOP</a>
                    </div>
                </div>

                <div class="col-12 col-md-4 col-lg-3 text-center">
                    <a href=""><img src="./image/tops/3W1A0311.webp" class="gallery-img" alt="Image 5"></a>

                    <div class="img-a">
                        <a href="">HI LO TOP</a>
                    </div>
                </div>

                <div class="col-12 col-md-4 col-lg-3 text-center">
                    <a href=""><img src="./image/tops/3W1A2418.webp" class="gallery-img" alt="Image 6"></a>

                    <div class="img-a">
                        <a href="">KAFTAN DRESS AND SHORTS SET</a>
                    </div>
                </div>

                <div class="col-12 col-md-4 col-lg-3 text-center">
                    <a href=""><img src="./image/tops/3W1A5101.webp" class="gallery-img" alt="Image 7"></a>

                    <div class="img-a">
                        <a href="">TOP AND PANT SET</a>
                    </div>
                </div>

                <div class="col-12 col-md-4 col-lg-3 text-center">
                    <a href=""><img src="./image/tops/3W1A7764.webp" class="gallery-img" alt="Image 8"></a>

                    <div class="img-a">
                        <a href="">HI LO TOP</a>
                    </div>
                </div>

            </div>
            <div class="mt-5 gallery-btn text-center">
                <a class="btn btn-primary" href="./gallery.html" role="button">View Gallery</a>
            </div>
        </div>

    </section>


    <section class="py-5" id="about">
        <div class="container">
            <div class="row align-items-center g-4">



                <!-- CEO Image -->
                <div class="col-lg-5 text-center ceo">
                    <img src="./image/gallery imgs/dakar wrap top 1.webp" alt="CEO of Darcel Couture"
                        class="img-fluid rounded shadow">
                    <h5 class="mt-3 fw-semibold">Darling Ogbonna</h5>
                    <p class="text-muted mb-0">Founder & Creative Director</p>
                </div>

                <!-- About Content -->
                <div class="col-lg-7 about-h">
                    <h2 class="fw-bold mb-3">About Darcel Couture</h2>
                    <p>
                        Darcel Couture is a celebration of elegance, confidence, and timeless
                        style. Founded with a passion for craftsmanship and modern sophistication,
                        our brand is dedicated to creating fashion pieces that empower individuals
                        to express their unique identity with grace and boldness.
                    </p>
                    <p>
                        Every Darcel Couture design is thoughtfully crafted, blending contemporary
                        trends with classic silhouettes. We believe fashion is more than clothing —
                        it’s a statement, a mood, and a reflection of self.
                    </p>
                    <p class="mb-0">
                        From luxurious fabrics to meticulous detailing, our collections are made
                        for those who value refinement, authenticity, and distinction — fashion
                        that leaves a lasting impression.
                    </p>
                </div>

            </div>
        </div>
    </section>



    <!-- reviews section -->


    <!-- Bootstrap CSS -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> -->

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        .review-card {
            border: none;
            border-radius: 15px;
            transition: 0.5s ease;
            background: white;
        }

        .review-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .stars {
            color: grey;
        }

        .verified-badge {
            font-size: 12px;
        }

        .customer-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
        }

        .review-card p {
            color: black;
        }

        .review-card p::after {
            content: "";
            display: block;
            width: 60px;
            height: 3px;
            color: black;
        }
    </style>
    </head>

    <body>

        <section class="py-5 review ">
            <div class="container review">
                <div class="text-center mb-5">
                    <h2 class="fw-bold">What Our Customers Say</h2>

                </div>

                <div class="row g-4">

                    <!-- Review 1 -->
                    <div class="col-md-6 col-lg-3">
                        <div class="card review-card p-4 text-center">
                            <img src="./image/reviews img/nigerian-woman-portrait-smiling-adult_53876-284972 (1).avif"
                                class="rounded-circle mx-auto customer-img mb-3" alt="">
                            <h6 class="fw-bold mb-0">Sophia</h6>
                            <span class="badge bg-secondary verified-badge mb-2">
                                <i class="fa fa-check-circle"></i> Verified
                            </span>
                            <div class="stars mb-2">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <small class="text-muted">(5.0)</small>
                            </div>
                            <hr>
                            <p class="small">Absolutely love the quality! Fast delivery and great service.
                            </p>
                        </div>
                    </div>

                    <!-- Review 2 -->
                    <div class="col-md-6 col-lg-3">
                        <div class="card review-card p-4 text-center">
                            <img src="./image/reviews img/OIP (1).jpg" class="rounded-circle mx-auto customer-img mb-3"
                                alt="">
                            <h6 class="fw-bold mb-0">Habibat</h6>
                            <span class="badge bg-secondary verified-badge mb-2">
                                <i class="fa fa-check-circle"></i> Verified
                            </span>
                            <div class="stars mb-2">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star-half-alt"></i>
                                <small class="text-muted">(4.5)</small>

                            </div>
                            <hr>
                            <p class=" small">Very stylish and comfortable. Will definitely order again.</p>
                        </div>
                    </div>

                    <!-- Review 3 -->
                    <div class="col-md-6 col-lg-3">
                        <div class="card review-card p-4 text-center">
                            <img src="./image/reviews img/r4.jpg" class="rounded-circle mx-auto customer-img mb-3"
                                alt="">
                            <h6 class="fw-bold mb-0">Joy</h6>
                            <span class="badge bg-secondary verified-badge mb-2">
                                <i class="fa fa-check-circle"></i> Verified
                            </span>
                            <div class="stars mb-2">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <small class="text-muted">(5.0)</small>
                            </div>
                            <hr>
                            <p class=" small">Exceeded my expectations. Beautiful packaging too!</p>
                        </div>
                    </div>

                    <!-- Review 4 -->
                    <div class="col-md-6 col-lg-3">
                        <div class="card review-card p-4 text-center">
                            <img src="./image/reviews img/r5.jpg" class="rounded-circle mx-auto customer-img mb-3"
                                alt="">
                            <h6 class="fw-bold mb-0">Chinwe</h6>
                            <span class="badge bg-secondary verified-badge mb-2">
                                <i class="fa fa-check-circle"></i> Verified
                            </span>
                            <div class="stars mb-2">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <small class="text-muted">(5.0)</small>
                            </div>
                            <hr>
                            <p class=" small">Great customer support and premium quality materials.</p>
                        </div>
                    </div>

                </div>

                <div class="text-center mt-4 review-button">
                    <a class="btn btn-primary" href="./reviews.html" role="button">See more reviews</a>
                </div>
            </div>


        </section>



</html>

<!-- NEWSLETTER -->
<section class="newsletter-section text-center">

    <div class="container">

        <h2 class="fw-bold mb-3">Join Our Fashion Community</h2>

        <p class="mb-4">
            Get updates on new collections, exclusive discounts and fashion tips.
        </p>

        <form class="newsletter-form">

            <input type="email" placeholder="Enter your email">

            <button type="submit">Subscribe</button>

        </form>

    </div>

</section>
<!-- LOOKBOOK SECTION -->
<section class="lookbook">

    <div class="lookbook-overlay">

        <div class="lookbook-content text-center">

            <h2>Spring / Summer Lookbook</h2>

            <p>Discover elegance in every stitch</p>

            <a href="./gallery.html" class="btn btn-light">Explore Collection</a>

        </div>

    </div>

</section>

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
                        <a href="https://wa.me/2348038880152" class="text-light text-decoration-none" target="_blank">
                            <i class="fa-brands fa-whatsapp me-2"></i>Whatsapp
                        </a>
                    </li>

                </ul>
            </div>

        </div>
    </div>

    <footer class="text-center">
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

</html>