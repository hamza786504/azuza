<!DOCTYPE html>
<html lang="zxx">

<head>
  <meta charset="UTF-8">
  <meta name="description" content="Male_Fashion Template">
  <meta name="keywords" content="Male_Fashion, unica, creative, html">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Male-Fashion | Template</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&display=swap"
    rel="stylesheet">

  <!-- Css Styles -->
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
  <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
  <link rel="stylesheet" href="css/magnific-popup.css" type="text/css">
  <link rel="stylesheet" href="css/nice-select.css" type="text/css">
  <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
  <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
  <link rel="stylesheet" href="css/style.css" type="text/css">
</head>

<body style="background-color: #09090b;">
  <!-- Page Preloder -->
  <div id="preloder">
    <div class="loader"></div>
  </div>

  <!-- Offcanvas Menu Begin -->
  <div class="offcanvas-menu-overlay"></div>
  <!-- <div class="offcanvas-menu-wrapper">
        <div class="offcanvas__option">
            <div class="offcanvas__links">
                <a href="#">Sign in</a>
                <a href="#">FAQs</a>
            </div>
            <div class="offcanvas__top__hover">
                <span>Usd <i class="arrow_carrot-down"></i></span>
                <ul>
                    <li>USD</li>
                    <li>EUR</li>
                    <li>USD</li>
                </ul>
            </div>
        </div>
        <div class="offcanvas__nav__option">
            <a href="#" class="search-switch"><img src="img/icon/search.png" alt=""></a>
            <a href="#"><img src="img/icon/heart.png" alt=""></a>
            <a href="#"><img src="img/icon/cart.png" alt=""> <span>0</span></a>
            <div class="price">$0.00</div>
        </div>
        <div id="mobile-menu-wrap"></div>
        <div class="offcanvas__text">
            <p>Free shipping, 30-day return or refund guarantee.</p>
        </div>
    </div> -->
  <!-- Offcanvas Menu End -->

  <?php include_once("./partials/header.php"); ?>

  <!-- Hero Section Begin -->
  <section class="position-relative w-100 vh-100 overflow-hidden">
    <!-- Background Video -->
    <video id="heroVideo" autoplay muted loop class="h-100" style="z-index: 100; width: 100vw; object-fit: cover;">
      <source src="./banner-video.mp4" type="video/mp4" />
    </video>

    <!-- Black Overlay -->
    <div class="position-absolute"
      style="top:0; left:0; height: 100%; width: 100%; z-index: 300; background-color: #0000005e; content: ''">
    </div>

  </section>
  <!-- Hero Section End -->





  <section class="testimonial-section position-relative text-center">
    <div style="max-width: 80%; margin: auto;">
      <p class="text-info mb-2" style="font-weight: bold;">Testimonials</p>
      <h2 class="mb-5 text-white" style="font-weight: bold;">What People Think About Us</h2>

      <img src="./img/absolute-mint-ice-1.png" id="leaf1" style="width: 150px; position:absolute; left: 0; " alt="" />
      <img src="./img/absolute-mint-ice-1.png" id="leaf2" style="width: 150px; position:absolute; right: 0;" alt="" />
      <div class="row g-4">
        <!-- Card 1 -->
        <div class="col-md-4 mb-4">
          <div class="testimonial-card h-100" style="background: linear-gradient(#2d2d31 , #09090b);">
            <svg fill="#30FDFF" style="margin-bottom: 20px" xmlns="http://www.w3.org/2000/svg" width="48" height="37"
              viewBox="0 0 48 37">
              <path class="cls-1"
                d="m37,37c6.07,0,11-4.93,11-11s-4.93-11-11-11c-.32,0-.63.02-.94.05.54-4.81,2.18-9.43,4.79-13.52.19-.31.2-.7.03-1.01-.18-.32-.51-.52-.88-.52h-2c-.27,0-.54.11-.73.31-5.14,5.41-11.27,14.26-11.27,25.69,0,6.07,4.93,10.99,11,11h0Zm-26,0c6.07,0,11-4.93,11-11s-4.93-11-11-11c-.32,0-.63.02-.94.05.54-4.81,2.18-9.43,4.79-13.52.19-.31.2-.7.03-1.01-.18-.32-.51-.52-.87-.52h-2c-.27,0-.54.11-.73.31C6.13,5.72,0,14.57,0,26c0,6.07,4.93,10.99,11,11h0Zm0,0">
              </path>
            </svg>
            <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Zoe Jim">
            <p class="text-white">Great service and tasty shisha! Mauris venenatis est ut ante egestas, at maximus dolor
              dictum. Donec auctor mauris sit amet euismod tristique.</p>
            <h6>Zoe Jim</h6>
            <i data-feather="message-square" class="quote-icon"></i>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="col-md-4 mb-4">
          <div class="testimonial-card h-100" style="background: linear-gradient(#2d2d31 , #09090b);">
            <svg fill="#30FDFF" style="margin-bottom: 20px" xmlns="http://www.w3.org/2000/svg" width="48" height="37"
              viewBox="0 0 48 37">
              <path class="cls-1"
                d="m37,37c6.07,0,11-4.93,11-11s-4.93-11-11-11c-.32,0-.63.02-.94.05.54-4.81,2.18-9.43,4.79-13.52.19-.31.2-.7.03-1.01-.18-.32-.51-.52-.88-.52h-2c-.27,0-.54.11-.73.31-5.14,5.41-11.27,14.26-11.27,25.69,0,6.07,4.93,10.99,11,11h0Zm-26,0c6.07,0,11-4.93,11-11s-4.93-11-11-11c-.32,0-.63.02-.94.05.54-4.81,2.18-9.43,4.79-13.52.19-.31.2-.7.03-1.01-.18-.32-.51-.52-.87-.52h-2c-.27,0-.54.11-.73.31C6.13,5.72,0,14.57,0,26c0,6.07,4.93,10.99,11,11h0Zm0,0">
              </path>
            </svg>
            <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Mark Rojers">
            <p class="text-white">Great service and tasty shisha! Mauris venenatis est ut ante egestas, at maximus dolor
              dictum. Donec auctor mauris sit amet euismod tristique.</p>
            <h6>Mark Rojers</h6>
            <i data-feather="message-square" class="quote-icon"></i>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="col-md-4 mb-4">
          <div class="testimonial-card h-100" style="background: linear-gradient(#2d2d31 , #09090b);">
            <svg fill="#30FDFF" style="margin-bottom: 20px" xmlns="http://www.w3.org/2000/svg" width="48" height="37"
              viewBox="0 0 48 37">
              <path class="cls-1"
                d="m37,37c6.07,0,11-4.93,11-11s-4.93-11-11-11c-.32,0-.63.02-.94.05.54-4.81,2.18-9.43,4.79-13.52.19-.31.2-.7.03-1.01-.18-.32-.51-.52-.88-.52h-2c-.27,0-.54.11-.73.31-5.14,5.41-11.27,14.26-11.27,25.69,0,6.07,4.93,10.99,11,11h0Zm-26,0c6.07,0,11-4.93,11-11s-4.93-11-11-11c-.32,0-.63.02-.94.05.54-4.81,2.18-9.43,4.79-13.52.19-.31.2-.7.03-1.01-.18-.32-.51-.52-.87-.52h-2c-.27,0-.54.11-.73.31C6.13,5.72,0,14.57,0,26c0,6.07,4.93,10.99,11,11h0Zm0,0">
              </path>
            </svg>
            <img src="https://randomuser.me/api/portraits/men/76.jpg" alt="James Swan">
            <p class="text-white">Great service and tasty shisha! Mauris venenatis est ut ante egestas, at maximus dolor
              dictum. Donec auctor mauris sit amet euismod tristique.</p>
            <h6>James Swan</h6>
            <i data-feather="message-square" class="quote-icon"></i>
          </div>
        </div>

      </div>
    </div>
  </section>



  <section class="testimonial-section position-relative pt-5" style="padding-bottom: 80px;">
    <div style="max-width: 80%; margin: auto;">
      <div class="row align-items-center g-5">

        <img src="./img/absolute-mint-ice-1.png" id="leaf3" style="width: 150px; position:absolute; left: 0; z-index: 0;" alt="" />
        <img src="./img/absolute-mint-ice-1.png" id="leaf4"
          style="transform: rotateZ(180deg);  z-index: 0; width: 150px; position:absolute; right: 0;" alt="" />

        <!-- Left Image with border effect -->
        <div class="col-md-6 position-relative text-center">
          <div class="position-relative d-inline-block">

            <!-- Border Frame -->
            <div style="position:absolute; top: 50%; left: 50%; background-color: black; 
             transform: translate(-50% , -50%); z-index: 0; 
             border: 3px solid #17a2b8; width: 65%; height: 130%;">
            </div>

            <!-- Video -->
            <video src="./img/1-video.mp4" autoplay muted loop
              style="width: 80%; position: relative; z-index: 1;"></video>
          </div>
        </div>

        <!-- Right Content -->
        <div class="col-md-6 text-white" style="background-color: #09090b !important; margin-top: 80px;">
          <p class="text-info fw-bold mb-3" style="font-size: 20px;">Convenience</p>
          <h2 class="fw-bold mb-4" style="z-index: 100 !important;">Cordless Convenience</h2>
          <p class="mb-4">
            Enjoy the best shisha moments with friends anywhere. The ENSŌ features a swap-out battery for easy,
            on-the-go use.
          </p>

          <div class="d-flex align-items-center text-center">
            <div class="flex-1 mr-5">
              <h3 class="fw-bold text-info" style="font-size: 40px;">30+</h3>
              <p class="small">FOOD VARIANT</p>
            </div>
            <div class="flex-1">
              <h3 class="fw-bold text-info" style="font-size: 40px;">100+</h3>
              <p class="small">PERSON CAPACITY</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <section class="testimonial-section position-relative py-5" style="margin-top: 80px; margin-bottom: 80px;">
    <div style="max-width: 80%; margin: auto;">
      <div class="row align-items-center g-5">

        <img src="./img/absolute-mint-ice-1.png" id="leaf3" style="width: 150px; position:absolute; left: 0; " alt="" />
        <img src="./img/absolute-mint-ice-1.png" id="leaf4"
          style="transform: rotateZ(180deg); width: 150px; position:absolute; right: 0;" alt="" />

        <!-- Left Image with border effect -->
        <div class="col-md-6 text-white" style="background-color: #09090b !important; margin-top: 80px;">
          <p class="text-info fw-bold mb-3" style="font-size: 20px;">Magnetic Property</p>
          <h2 class="fw-bold mb-4">Magnetic Simplicity</h2>
          <p class="mb-4">
            The magnetically attachable mouthpieces effortlessly eliminate the clutter and hassle of awkwardly hanging
            shisha pipes.
          </p>

          <div class="d-flex align-items-center text-center">
            <div class="flex-1 mr-5">
              <h3 class="fw-bold text-info" style="font-size: 40px;">30+</h3>
              <p class="small">FOOD VARIANT</p>
            </div>
            <div class="flex-1">
              <h3 class="fw-bold text-info" style="font-size: 40px;">100+</h3>
              <p class="small">PERSON CAPACITY</p>
            </div>
          </div>
        </div>

        <!-- Right Content -->
        <div class="col-md-6 position-relative text-center">
          <div class="position-relative d-inline-block">

            <!-- Border Frame -->
            <div style="position:absolute; top: 50%; left: 50%; background-color: black; 
             transform: translate(-50% , -50%); z-index: 0; 
             border: 3px solid #17a2b8; width: 65%; height: 130%;">
            </div>

            <!-- Video -->
            <video src="./img/2-video.mp4" autoplay muted loop
              style="width: 80%; position: relative; z-index: 1;"></video>
          </div>
        </div>
      </div>
    </div>
  </section>


  <section class="testimonial-section position-relative py-5" style="margin-top: 80px; margin-bottom: 80px;">
    <div style="max-width: 80%; margin: auto;">
      <div class="row align-items-center g-5">
        <!-- Left Image with border effect -->
        <div class="col-md-6 text-white" style="background-color: #09090b !important; margin-top: 80px;">
          <p class="text-info fw-bold mb-3" style="font-size: 20px;">Formidable Clouds</p>
          <h2 class="fw-bold mb-4">ENSŌ's custom Heating algorythm ensures</h2>
        </div>

        <!-- Right Content -->
        <div class="col-md-6 position-relative text-center">
          <div class="position-relative d-inline-block">
            <!-- Video -->
            <video src="./img/3- video.mp4" autoplay muted loop
              style="width: 100%; position: relative; z-index: 1;"></video>
          </div>
        </div>
      </div>
    </div>
  </section>



  <section
    style=" background: linear-gradient(rgba(0,0,0,0.4) , rgba(0,0,0,0.4)),url('./img/fire-bg.png') center center / cover no-repeat fixed;"
    class="py-5 text-white" style="max-width: 80%; margin: auto;">

    <div class="container">
      <!-- Title -->
      <div class="text-center mb-5">
        <p class="text-info fw-bold mb-2">Where to Find</p>
        <h2 class="fw-bold">Have an Event Coming Up?</h2>
        <p class="text-white mt-3">
          Don’t miss out on this exotic fusion of cultures! The kitchen is gorgeous in every way.
        </p>
      </div>

      <div class="row align-items-stretch g-4">
        <!-- Left: Google Map -->
        <div class="col-lg-6">
          <div class="ratio ratio-16x9 shadow h-100">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1983.3855553012745!2d-0.11954348433661635!3d51.5032977796358!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x487604b900000001%3A0x3bbd8a947b4108a7!2sLondon%20Eye!5e0!3m2!1sen!2suk!4v1672522522222!5m2!1sen!2suk"
              height="450" style="border:0; width: 100%; height: 100%;" allowfullscreen="" loading="lazy">
            </iframe>
          </div>
        </div>

        <!-- Right: Opening Hours -->
        <div class="col-lg-6 d-flex align-items-center">
          <div class="w-100 p-4 border border-info rounded shadow-lg" style="background-color: rgba(0,0,0,0.6);">
            <h3 class="fw-bold mb-4">Opening Hours</h3>
            <ul class="list-unstyled">
              <li class="d-flex justify-content-between border-bottom border-info py-2">
                <span>Monday</span><span>CLOSED</span>
              </li>
              <li class="d-flex justify-content-between border-bottom border-info py-2">
                <span>Tuesday</span><span>02:00PM - 11:00PM</span>
              </li>
              <li class="d-flex justify-content-between border-bottom border-info py-2">
                <span>Wednesday</span><span>02:00PM - 11:00PM</span>
              </li>
              <li class="d-flex justify-content-between border-bottom border-info py-2">
                <span>Thursday</span><span>02:00PM - 11:00PM</span>
              </li>
              <li class="d-flex justify-content-between border-bottom border-info py-2">
                <span>Friday</span><span>02:00PM - 11:00PM</span>
              </li>
              <li class="d-flex justify-content-between border-bottom border-info py-2">
                <span>Saturday</span><span>02:00PM - 11:00PM</span>
              </li>
              <li class="d-flex justify-content-between py-2">
                <span>Sunday</span><span>02:00PM - 12:00PM</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>



  <section class="testimonial-section position-relative py-5 bg-black text-white"
    style="margin-top: 80px; margin-bottom: 80px;">
    <div style="max-width: 80%; margin: auto;">
      <h3 style="margin: 0 auto 20px;  text-transform: capitalize;">The AZUZA timeline
      </h3>
      <div class="accordion accordion-flush" id="accordionFlushExample">

        <!-- Item 1 -->
        <div class="accordion-item bg-black border-secondary">
          <h2 class="accordion-header" id="flush-headingOne">
            <button class="accordion-button collapsed bg-black text-white border-0" type="button"
              data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false"
              aria-controls="flush-collapseOne">
              2020
            </button>
          </h2>
          <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne"
            data-bs-parent="#accordionFlushExample">
            <div class="accordion-body text-white">
              <p>Concept Phase and Blueprint</p>
              <p>Development</p>
            </div>
          </div>
        </div>

        <!-- Item 2 -->
        <div class="accordion-item bg-black border-secondary">
          <h2 class="accordion-header" id="flush-headingTwo">
            <button class="accordion-button collapsed bg-black text-white border-0" type="button"
              data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false"
              aria-controls="flush-collapseTwo">
              2021 - 2023
            </button>
          </h2>
          <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo"
            data-bs-parent="#accordionFlushExample">
            <div class="accordion-body text-white">Seven prototypes were developed to achieve the optimal design.</div>
          </div>
        </div>

        <!-- Item 3 -->
        <div class="accordion-item bg-black border-secondary">
          <h2 class="accordion-header" id="flush-headingThree">
            <button class="accordion-button collapsed bg-black text-white border-0" type="button"
              data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false"
              aria-controls="flush-collapseThree">
              2023.DEC
            </button>
          </h2>
          <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree"
            data-bs-parent="#accordionFlushExample">
            <div class="accordion-body text-white">Molding started for the final product</div>
          </div>
        </div>

        <!-- Item 4 -->
        <div class="accordion-item bg-black border-secondary">
          <h2 class="accordion-header" id="flush-headingFour">
            <button class="accordion-button collapsed bg-black text-white border-0" type="button"
              data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="false"
              aria-controls="flush-collapseFour">
              2024. JAN
            </button>
          </h2>
          <div id="flush-collapseFour" class="accordion-collapse collapse" aria-labelledby="flush-headingFour"
            data-bs-parent="#accordionFlushExample">
            <div class="accordion-body text-white">Molding finished</div>
          </div>
        </div>

        <!-- Item 5 -->
        <div class="accordion-item bg-black border-secondary">
          <h2 class="accordion-header" id="flush-headingFive">
            <button class="accordion-button collapsed bg-black text-white border-0" type="button"
              data-bs-toggle="collapse" data-bs-target="#flush-collapseFive" aria-expanded="false"
              aria-controls="flush-collapseFive">
              2024. FEB
            </button>
          </h2>
          <div id="flush-collapseFive" class="accordion-collapse collapse" aria-labelledby="flush-headingFive"
            data-bs-parent="#accordionFlushExample">
            <div class="accordion-body text-white">The first units shipped to industry professionals and beta testers
            </div>
          </div>
        </div>

        <!-- Item 6 -->
        <div class="accordion-item bg-black border-secondary">
          <h2 class="accordion-header" id="flush-headingSix">
            <button class="accordion-button collapsed bg-black text-white border-0" type="button"
              data-bs-toggle="collapse" data-bs-target="#flush-collapseSix" aria-expanded="false"
              aria-controls="flush-collapseSix">
              2024. MARCH
            </button>
          </h2>
          <div id="flush-collapseSix" class="accordion-collapse collapse" aria-labelledby="flush-headingSix"
            data-bs-parent="#accordionFlushExample">
            <div class="accordion-body text-white">Mass production</div>
          </div>
        </div>

        <!-- Item 7 -->
        <div class="accordion-item bg-black border-secondary">
          <h2 class="accordion-header" id="flush-headingSeven">
            <button class="accordion-button collapsed bg-black text-white border-0" type="button"
              data-bs-toggle="collapse" data-bs-target="#flush-collapseSeven" aria-expanded="false"
              aria-controls="flush-collapseSeven">
              2024. APR.16-28
            </button>
          </h2>
          <div id="flush-collapseSeven" class="accordion-collapse collapse" aria-labelledby="flush-headingSeven"
            data-bs-parent="#accordionFlushExample">
            <div class="accordion-body text-white">Shisha Messe 2024. Frankfurt</div>
          </div>
        </div>

        <!-- Item 8 -->
        <div class="accordion-item bg-black border-secondary">
          <h2 class="accordion-header" id="flush-headingEight">
            <button class="accordion-button collapsed bg-black text-white border-0" type="button"
              data-bs-toggle="collapse" data-bs-target="#flush-collapseEight" aria-expanded="false"
              aria-controls="flush-collapseEight">
              2024. AUGUST
            </button>
          </h2>
          <div id="flush-collapseEight" class="accordion-collapse collapse" aria-labelledby="flush-headingEight"
            data-bs-parent="#accordionFlushExample">
            <div class="accordion-body text-white">Enso's are in the warehouse and being shipped to customers.</div>
          </div>
        </div>

      </div>
    </div>
  </section>



  <!-- Latest Blog Section Begin -->
  <section class="latest spad">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="section-title">
            <span class="text-info">Latest News</span>
            <h2 class="text-white">Fashion New Trends</h2>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-4 col-md-6 col-sm-6">
          <div class="blog__item">
            <div class="blog__item__pic set-bg" data-setbg="img/blog/blog-1.jpg"></div>
            <div class="blog__item__text">
              <span><img src="img/icon/calendar.png" alt=""> 16 February 2020</span>
              <h5>What Curling Irons Are The Best Ones</h5>
              <a href="#">Read More</a>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-6">
          <div class="blog__item">
            <div class="blog__item__pic set-bg" data-setbg="img/blog/blog-2.jpg"></div>
            <div class="blog__item__text">
              <span><img src="img/icon/calendar.png" alt=""> 21 February 2020</span>
              <h5>Eternity Bands Do Last Forever</h5>
              <a href="#">Read More</a>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-6">
          <div class="blog__item">
            <div class="blog__item__pic set-bg" data-setbg="img/blog/blog-3.jpg"></div>
            <div class="blog__item__text">
              <span><img src="img/icon/calendar.png" alt=""> 28 February 2020</span>
              <h5>The Health Benefits Of Sunglasses</h5>
              <a href="#">Read More</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Latest Blog Section End -->


  <style>
    /* Override Bootstrap accordion for dark theme */
    .accordion-button::after {
      filter: invert(1);
      /* makes arrow icon white */
    }

    .accordion-button:not(.collapsed) {
      background-color: #111 !important;
      color: #fff !important;
    }
  </style>




  <?php include_once("./partials/footer.php"); ?>


  <!-- Search Begin -->
  <div class="search-model">
    <div class="h-100 d-flex align-items-center justify-content-center">
      <div class="search-close-switch">+</div>
      <form class="search-model-form">
        <input type="text" id="search-input" placeholder="Search here.....">
      </form>
    </div>
  </div>
  <!-- Search End -->

  <!-- Js Plugins -->
  <!-- <script src="https://cdn.tailwindcss.com"></script> -->
  <script src="js/jquery-3.3.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
<script src="js/jquery.nice-select.min.js"></script>
<script src="js/jquery.nicescroll.min.js"></script>
<script src="js/jquery.magnific-popup.min.js"></script>
<script src="js/jquery.countdown.min.js"></script>
<script src="js/jquery.slicknav.js"></script>
<script src="js/mixitup.min.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/main.js"></script>
</body>

</html>