<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Darcel Couture | Tops</title>
  <link rel="shortcut icon" href="./image/new logo.png" type="image/x-icon">
  <link rel="stylesheet" href="./CSS/tops.css">
  <link rel="stylesheet" href="./bootstrap-5.3.8-dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="./fontawesome-free-7.1.0-web/css/all.css">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  
  <style>
    .dresses-container {
      overflow: hidden;
    }

    .gallery-item {
      position: relative;
      overflow: hidden;
    }

    .gallery-item img {
      width: 100%;
      transition: all 0.8s ease-in-out;
    }


    .gallery-item .img-hover {
      position: absolute;
      top: 0;
      left: 0;
      opacity: 0;
    }

    /* hover effect */

    .gallery-item:hover .img-main {
      transform: scale(1.1);
      opacity: 0;
    }

    .gallery-item:hover .img-hover {
      transform: scale(1.1);
      opacity: 1;
    }

    /* name tag */

    .name-tag {
      position: absolute;
      bottom: 10px;
      left: 50%;
      transform: translateX(-50%);
      background: rgba(0, 0, 0, 0.6);
      color: white;
      padding: 6px 15px;
      font-size: 14px;
      border-radius: 20p;
    }
  </style>
</head>

<body>

  <section class="Tops">


    <nav class="navbar navbar-expand-lg luxury-navbar fixed-top">
      <div class="container">

        <!-- LEFT: LOGO -->
        <a class="navbar-brand" href="./indexpage.html">
          <img src="./image/new logo.png" alt="Darcel Couture Logo" class="logo">
        </a>

        <!-- MOBILE TOGGLER -->
        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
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

              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="./dresses.html">Dresses</a></li>
                <li><a class="dropdown-item" href="./jumpsuit.html">Jumpsuits</a></li>
                <li><a class="dropdown-item active" href="./tops.html">Tops</a></li>

              </ul>
            </li>

            <!-- CONTACT MODAL BUTTON -->
            <li class="nav-item">
              

              <a class="nav-link" href="./contactus.html">Contact</a>
            </li>

          </ul>



          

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

  </section>

  <!-- Tops -->

   <div class="containe py-5 dresses-container m-5">

    <div class="text-center gallery-h pt-3">
      <h1>Dresses</h1>
    </div>


    <div class="row g-4 pt-5">

      <!-- 1 -->
      <div class="col-md-3 col-6">
        <div class="gallery-item">

          <img src="./image/gallery imgs/cece shorts 1.webp" class="img-main">
          <img src="./image/gallery imgs/cece shorts 2.jpg" class="img-hover">

          <div class="name-tag">Cece Shorts</div>

        </div>
      </div>

      <!-- 2 -->
      <div class="col-md-3 col-6">
        <div class="gallery-item">

          <img src="./image/gallery imgs/aby 1.webp" class="img-main">
          <img src="./image/gallery imgs/aby 2.jpg" class="img-hover">

          <div class="name-tag">Aby</div>

        </div>
      </div>

      <!-- 3 -->
      <div class="col-md-3 col-6">
        <div class="gallery-item">

          <img src="./image/gallery imgs/dere 1.webp" class="img-main">
          <img src="./image/gallery imgs/dere 2.jpg" class="img-hover">

          <div class="name-tag">Dere</div>

        </div>
      </div>

      <!-- 4 -->
      <div class="col-md-3 col-6">
        <div class="gallery-item">

          <img src="./image/gallery imgs/amy 1.jpg" class="img-main">
          <img src="./image/gallery imgs/amy 2.webp" class="img-hover">

          <div class="name-tag">Amy</div>

        </div>
      </div>

      <!-- 5 -->
      <div class="col-md-3 col-6">
        <div class="gallery-item">

          <img src="./image/gallery imgs/angie 1.jpg" class="img-main">
          <img src="./image/gallery imgs/angie 2.webp" class="img-hover">

          <div class="name-tag">Angie</div>

        </div>
      </div>

      <!-- 6 -->
      <div class="col-md-3 col-6">
        <div class="gallery-item">

          <img src="./image/gallery imgs/bebe 1.webp" class="img-main">
          <img src="./image/gallery imgs/bebe 2.webp" class="img-hover">

          <div class="name-tag">Bebe</div>

        </div>
      </div>

      <!-- 7 -->
      <div class="col-md-3 col-6">
        <div class="gallery-item">

          <img src="./image/gallery imgs/belize 1.webp" class="img-main">
          <img src="./image/gallery imgs/belize 2.webp" class="img-hover">

          <div class="name-tag">Belize</div>

        </div>
      </div>

      <!-- 8 -->
      <div class="col-md-3 col-6">
        <div class="gallery-item">

          <img src="./image/gallery imgs/chad 1.jpg" class="img-main">
          <img src="./image/gallery imgs/chad 2.jpg" class="img-hover">

          <div class="name-tag">Chad</div>

        </div>
      </div>

      <!-- 9 -->
      <div class="col-md-3 col-6">
        <div class="gallery-item">

          <img src="./image/gallery imgs/dakar wrap top 1.webp" class="img-main">
          <img src="./image/gallery imgs/dakar wrap top 2.webp" class="img-hover">

          <div class="name-tag">Nema</div>

        </div>
      </div>

      <!-- 10 -->
      <div class="col-md-3 col-6">
        <div class="gallery-item">

          <img src="./image/gallery imgs/amber 1.jpg" class="img-main">
          <img src="./image/gallery imgs/amber 2.webp" class="img-hover">

          <div class="name-tag">Amber</div>

        </div>
      </div>

      <!-- 11 -->
      <div class="col-md-3 col-6">
        <div class="gallery-item">

          <img src="./image/gallery imgs/idara 1.webp" class="img-main">
          <img src="./image/gallery imgs/idara 2.webp" class="img-hover">

          <div class="name-tag">Idara</div>

        </div>
      </div>

      <!-- 12 -->
      <div class="col-md-3 col-6">
        <div class="gallery-item">

          <img src="./image/gallery imgs/kigali 1.webp" class="img-main">
          <img src="./image/gallery imgs/kigali 2.jpg" class="img-hover">

          <div class="name-tag">Designer Look</div>

        </div>
      </div>

    </div>
  </div>



      <!-- pagination -->

      <nav aria-label="...">
        <ul class="text-light pagination mt-5 justify-content-center">

          <li class="page-item active"><a class="page-link bg-dark" href="./tops.html">1</a></li>
          <li class="page-item"><a class="text-dark page-link" href="#">2</a></li>

          <li class="page-item"><a class="page-link text-dark" href="#">>></a></li>

        </ul>
      </nav>
    </div>
  </section>

  <!-- Quick Links Section -->
  <section class="bg-dark text-light py-5 mt-5 quick-links">
    <div class="container">
      <div class="row">

        <!-- Quick Links -->
        <div class=" col-md-4 mb-4">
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