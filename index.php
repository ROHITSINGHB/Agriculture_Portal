<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" type="image/png" href="assets/img/logo.png" />
  <title>Agriculture Portal</title>

  <!--     Fonts and icons     -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
        integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

  <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" 
        integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>

  <link rel="stylesheet" href=" https://cdnjs.cloudflare.com/ajax/libs/bootstrap-social/5.1.1/bootstrap-social.min.css "/>

  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
  <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">

  <!-- Nucleo Icons -->
  <link href="assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="assets/css/nucleo-svg.css" rel="stylesheet" />

  <link rel="stylesheet" href="assets/css/creativetim.min.css" type="text/css">

  <!-- Extra upgraded CSS (only styling, no logic) -->
  <style>
    :root {
      --agri-green: #0d9464;
      --agri-green-dark: #0b7b52;
      --agri-yellow: #f6c343;
      --agri-soft-bg: #f4f7fb;
      --agri-card-radius: 1.25rem;
      --agri-shadow-soft: 0 10px 25px rgba(15, 23, 42, 0.15);
      --agri-shadow-strong: 0 18px 40px rgba(15, 23, 42, 0.25);
    }

    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Open Sans', sans-serif;
      background:
        radial-gradient(circle at top left, rgba(13,148,100,0.09), transparent 55%),
        radial-gradient(circle at bottom right, rgba(246,195,67,0.12), transparent 55%),
        var(--agri-soft-bg);
      scroll-behavior: smooth;
      color: #1f2933;
    }

    /* NAVBAR */
    #navbar-main {
      background: linear-gradient(90deg, var(--agri-green-dark), var(--agri-green)) !important;
      backdrop-filter: blur(10px);
      z-index: 1000;
    }

    .navbar-brand img {
      height: 44px;
      transition: transform 0.25s ease;
    }

    .navbar-brand img:hover {
      transform: scale(1.03);
    }

    .nav-link {
      font-weight: 500;
      font-size: 0.95rem;
      letter-spacing: 0.02em;
      transition: color 0.2s ease, transform 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
    }

    .nav-link i {
      margin-right: 4px;
    }

    .nav-link:hover {
      color: #fffbeb !important;
      transform: translateY(-1px);
    }

    /* Fancy pills for Sign Up & Login */
    .nav-pill {
      border-radius: 999px;
      padding: 0.35rem 0.95rem !important;
      border: 1px solid rgba(255,255,255,0.35);
      background: rgba(255,255,255,0.06);
      box-shadow: 0 6px 14px rgba(15, 23, 42, 0.25);
      line-height: 1.2;
      display: inline-flex;
      align-items: center;
      gap: 4px;
    }

    .nav-pill-signup {
      background: rgba(255,255,255,0.04);
    }

    .nav-pill-login {
      background: linear-gradient(135deg, #f97316, #fb923c);
      border-color: transparent;
    }

    .nav-pill:hover {
      box-shadow: 0 10px 22px rgba(15, 23, 42, 0.35);
      transform: translateY(-1px);
    }

    .nav-pill-login:hover {
      background: linear-gradient(135deg, #ea580c, #f97316);
    }

    .dropdown-menu {
      border-radius: 0.9rem;
      border: none;
      padding-top: 0.4rem;
      padding-bottom: 0.4rem;
      box-shadow: 0 14px 30px rgba(15, 23, 42, 0.25);
    }

    .dropdown-item {
      font-size: 0.9rem;
      padding: 0.45rem 1rem;
    }

    .dropdown-item:hover {
      background: rgba(13,148,100,0.08);
      color: var(--agri-green-dark);
    }

    /* JUMBOTRON / HERO */
    .jumbotron {
      background: radial-gradient(circle at top left, #ffe9a8, var(--agri-yellow)) !important;
      padding-top: 3.5rem;
      padding-bottom: 3.5rem;
      margin-bottom: 0;
      border-radius: 0 0 2rem 2rem;
      box-shadow: var(--agri-shadow-strong);
      position: relative;
      overflow: hidden;
    }

    .jumbotron::before {
      content: "";
      position: absolute;
      right: -80px;
      top: -80px;
      width: 220px;
      height: 220px;
      border-radius: 50%;
      border: 16px solid rgba(255, 255, 255, 0.35);
    }

    .jumbotron::after {
      content: "";
      position: absolute;
      left: -120px;
      bottom: -120px;
      width: 260px;
      height: 260px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(255,255,255,0.35), transparent);
    }

    .jumbotron h1 {
      font-weight: 800;
      font-size: 2.5rem;
      letter-spacing: 0.03em;
      text-transform: uppercase;
      text-shadow: 0 2px 6px rgba(15, 23, 42, 0.3);
    }

    .jumbotron p {
      font-size: 1.05rem;
      margin-bottom: 1.5rem;
      font-weight: 400;
    }

    .cg .card {
      border-radius: 1.4rem;
      border: 1px solid rgba(255,255,255,0.45);
      background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(245,255,250,0.95));
      box-shadow: 0 16px 40px rgba(15, 23, 42, 0.35);
      backdrop-filter: blur(10px);
      animation: floatCard 6s ease-in-out infinite;
    }

    @keyframes floatCard {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-6px); }
    }

    #quote {
      font-size: 1.18rem;
      line-height: 1.8;
    }

    #author {
      font-weight: 700;
      letter-spacing: 0.05em;
      text-transform: uppercase;
      font-size: 0.78rem;
    }

    #sendButton {
      border-radius: 999px;
      padding: 0.25rem 0.8rem;
      border: none;
      box-shadow: 0 6px 12px rgba(220,38,38,0.35);
    }

    #sendButton:hover {
      transform: translateY(-1px);
      box-shadow: 0 10px 18px rgba(185,28,28,0.45);
    }

    .row-header {
      align-items: center;
    }

    .row-header img {
      filter: drop-shadow(0 15px 25px rgba(15, 23, 42, 0.35));
    }

    /* SECTIONS */
    .section {
      padding-top: 4rem;
      padding-bottom: 4rem;
    }

    #services {
      background: #ffffff;
    }

    #features {
      background: #f8fafc;
    }

    .badge-primary {
      background: var(--agri-green);
    }

    .display-3 {
      font-size: 2.15rem;
      font-weight: 700;
    }

    /* INFO BLOCKS */
    .info {
      padding: 1.6rem 1.3rem;
      border-radius: var(--agri-card-radius);
      transition: all 0.25s ease-out;
      background: #ffffff;
      border: 1px solid rgba(148,163,184,0.25);
      position: relative;
      overflow: hidden;
    }

    .info::before {
      content: "";
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at top left, rgba(13,148,100,0.07), transparent 65%);
      opacity: 0;
      transition: opacity 0.25s ease-out;
    }

    .info-hover-success:hover,
    .info-hover-warning:hover {
      transform: translateY(-6px);
      box-shadow: var(--agri-shadow-soft);
      border-color: rgba(13,148,100,0.4);
    }

    .info-hover-success:hover::before,
    .info-hover-warning:hover::before {
      opacity: 1;
    }

    .info .title {
      font-weight: 700;
      margin-bottom: 0.4rem;
      color: #111827;
    }

    .info p {
      margin-bottom: 0;
      font-size: 0.96rem;
      color: #4b5563;
    }

    /* BULLET FEATURES */
    .badge-circle {
      width: 38px;
      height: 38px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      background: var(--agri-green);
      color: #fff;
      box-shadow: 0 6px 16px rgba(15, 23, 42, 0.4);
    }

    .badge-circle i {
      font-size: 0.9rem;
    }

    .list-unstyled h6 {
      font-size: 0.96rem;
      margin-bottom: 0;
    }

    .list-unstyled li + li {
      margin-top: 0.4rem;
    }

    /* IMAGES */
    img.img-fluid {
      transition: transform 0.3s ease, box-shadow 0.3s ease, filter 0.3s ease;
      border-radius: 1.1rem;
    }

    img.img-fluid:hover {
      transform: translateY(-5px) scale(1.01);
      box-shadow: 0 16px 35px rgba(15, 23, 42, 0.25);
      filter: saturate(1.08);
    }

    /* RESPONSIVE TWEAKS */
    @media (max-width: 991.98px) {
      .jumbotron {
        border-radius: 0 0 1.6rem 1.6rem;
        text-align: center;
      }

      .row-header img {
        margin-top: 1.8rem;
      }

      .section {
        padding-top: 3rem;
        padding-bottom: 3rem;
      }

      .display-3 {
        font-size: 1.8rem;
      }

      .nav-pill {
        margin-top: 0.35rem;
      }
    }

    @media (max-width: 575.98px) {
      .jumbotron {
        padding-top: 2.6rem;
        padding-bottom: 2.8rem;
      }

      .cg .card {
        margin-top: 1.4rem;
      }

      .navbar-main {
        padding-top: 0.35rem;
        padding-bottom: 0.35rem;
      }
    }

    /* ===== PROFESSIONAL HERO EXTRA CLASSES (ONLY STARTING AREA) ===== */
    .hero-pro {
      background: linear-gradient(135deg, #0f766e, #22c55e, #facc15) !important;
      position: relative;
      overflow: hidden;
    }

    .hero-pro::after {
      content: "";
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at right, rgba(255,255,255,0.25), transparent 60%);
    }

    .hero-title-pro {
      font-size: 2.8rem;
      font-weight: 800;
      letter-spacing: 1px;
      text-shadow: 0 4px 14px rgba(0,0,0,0.35);
    }

    .hero-tagline-pro {
      font-size: 1.15rem;
      opacity: 0.9;
    }

    .quote-card-pro {
      background: rgba(255,255,255,0.18) !important;
      backdrop-filter: blur(10px);
      border-radius: 18px;
      border: 1px solid rgba(255,255,255,0.35);
      box-shadow: 0 20px 40px rgba(0,0,0,0.35);
    }

    .quote-card-pro h6 {
      font-size: 1.15rem;
    }

    .hero-image-pro {
      max-width: 260px;
      animation: floatHero 5s ease-in-out infinite;
    }

    @keyframes floatHero {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }
  </style>
</head>

<body class="bg-white" id="top" onload="myFunction()">
    <!-- Navbar -->
    <nav
      id="navbar-main"
      class="
        navbar navbar-main navbar-expand-lg
        bg-default
        navbar-light
        position-sticky
        top-0
        shadow
        py-0
      "
    >
      <div class="container">
        <ul class="navbar-nav navbar-nav-hover align-items-lg-center">
          <li class="nav-item dropdown">
            <a href="index.php" class="navbar-brand mr-lg-5 text-white">
              <img src="assets/img/nav.png" />
            </a>
          </li>
        </ul>

        <button
          class="navbar-toggler bg-white"
          type="button"
          data-toggle="collapse"
          data-target="#navbar_global"
          aria-controls="navbar_global"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon text-white"></span>
        </button>
        <div class="navbar-collapse collapse bg-default" id="navbar_global">
          <div class="navbar-collapse-header">
            <div class="row">
              <div class="col-10 collapse-brand">
                <a href="index.html">
                  <img src="assets/img/nav.png" />
                </a>
              </div>
              <div class="col-2 collapse-close bg-danger">
                <button
                  type="button"
                  class="navbar-toggler"
                  data-toggle="collapse"
                  data-target="#navbar_global"
                  aria-controls="navbar_global"
                  aria-expanded="false"
                  aria-label="Toggle navigation"
                >
                  <span></span>
                  <span></span>
                </button>
              </div>
            </div>
          </div>

          <ul class="navbar-nav align-items-lg-center ml-auto">
            <li class="nav-item mr-lg-2">
              <a href="contact.php" class="nav-link">
                <span class="text-white nav-link-inner--text">
                  <i class="text-white fas fa-address-card"></i> Contact
                </span>
              </a>
            </li>

            <li class="nav-item mr-lg-2">
              <div class="dropdown show">
                <!-- SIGN UP pill -->
                <a class="nav-link dropdown-toggle text-white nav-pill nav-pill-signup"
                   href="#"
                   role="button"
                   id="dropdownMenuLink"
                   data-toggle="dropdown"
                   aria-haspopup="true"
                   aria-expanded="false">
                  <span class="nav-link-inner--text">
                    <i class="fas fa-user-plus"></i> Sign Up
                  </span>
                </a>

                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                  <a class="dropdown-item" href="farmer/fregister.php">Farmer</a>
                  <a class="dropdown-item" href="customer/cregister.php">Customer</a>
                </div>
              </div>
            </li>

            <li class="nav-item">
              <div class="dropdown show">
                <!-- LOGIN pill -->
                <a class="nav-link dropdown-toggle text-white nav-pill nav-pill-login"
                   href="#"
                   role="button"
                   id="dropdownMenuLink"
                   data-toggle="dropdown"
                   aria-haspopup="true"
                   aria-expanded="false">
                  <span class="nav-link-inner--text">
                    <i class="fas fa-sign-in-alt"></i> Login
                  </span>
                </a>

                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                  <a class="dropdown-item" href="farmer/flogin.php">Farmer</a>
                  <a class="dropdown-item" href="customer/clogin.php">Customer</a>
                  <a class="dropdown-item" href="admin/alogin.php">Admin</a>
                </div>
              </div>
            </li>

          </ul>
        </div>
      </div>
    </nav>
    <!-- End Navbar -->

<div class="wrapper">

  <div class="wrapper">
    <!-- START HERO (only styling changed) -->
    <header class="jumbotron hero-pro">
      <div class="container">
        <div class="row row-header">
          <div class="col-12 col-sm-6">
            <h1 class="text-white hero-title-pro">Agriculture Portal</h1>
            <p class="text-white hero-tagline-pro">
              A True Farmer's Friend.
            </p>
            <div class="cg">
              <div class="card card-body bg-gradient-success quote-card-pro">
                <blockquote cite="blockquote">
                  <h6 class="mb-0 text-dark">
                    <em><b id="quote"> “जय जवान, जय किसान”</b></em>
                  </h6>
                  <br />

                  <footer class="blockquote-footer vg text-dark">
                    <span id="author"> Lal Bahadur Shastri </span>
                    <button id="sendButton" class="btn btn-sm btn-outline-secondary pull-right mx-auto mr-auto bg-gradient-danger" onclick="myFunction()">
                      <i class="fa fa-refresh text-white"></i>
                    </button>
                  </footer>
                </blockquote>
              </div>
            </div>
          </div>
          <div class="col-12 col-sm-3 offset-sm-2 align-self-center">
            <img src="assets/img/plant-bulb.png" class="img-fluid hero-image-pro" alt="" />
          </div>
        </div>
      </div>
    </header>
    <!-- Page Content -->

    <!-- ======================================================================================================================================== -->

    <div class="section features-6 text-dark bg-white" id="services">
      <div class="container ">

        <div class="row">
          <div class="col-md-8 mx-auto text-center">
            <span class="badge badge-primary badge-pill mb-3">Insight</span>
            <h3 class="display-3 ">Features</h3>
          </div>
        </div>
        <br>
        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="info info-horizontal info-hover-success">
              <div class="description pl-4">
                <h3 class="title">Farmers</h3>
                <p>Farmers can get recommendations for crop n fertilizer and even 
                predict the weather and get the news related to agriculture. Farmers can directly sell the crops to the customers.</p>
              </div>
            </div>
          </div>

          <div class="col-lg-6 col-10 mx-md-auto d-none d-md-block">
            <img class="ml-lg-5  pull-right img-fluid" src="assets/img/agri.png" width="100%">
          </div>
        </div>

        <div class="row align-items-center">
          <div class="col-lg-6 col-10 mx-md-auto d-none d-md-block">
            <img class="ml-lg-5 img-fluid" src="assets/img/customers.png" width="80%">
          </div>

          <div class="col-lg-6">
            <div class="info info-horizontal info-hover-warning mt-5">
              <div class="description pl-4">
                <h3 class="title">Customers</h3>
                <p>Customers can buy crops directly from the faarmers without the involvement of any middlemen.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================================================================================================== -->

    <div class="section features-2 text-dark bg-white" id="features"> 
      <div class="container"> 
        <div class="row align-items-center"> 
          <div class="col-lg-5 col-md-8 mr-auto text-left"> 
            <div class="pr-md-5"> 
              <div class="icon icon-lg icon-shape icon-shape-primary shadow rounded-circle mb-5">
                <i class="ni ni-favourite-28"></i>
              </div>
              <h3 class="display-3 text-justify">Features</h3>
              <p>The time is now for the next step in farming. We bring you the future of farming along with great tools for asisting the farmers.</p>
              <ul class="list-unstyled mt-5"> 
                <li class="py-2"> 
                  <div class="d-flex align-items-center"> 
                    <div>
                      <div class="badge badge-circle badge-primary mr-3">
                        <i class="ni ni-settings-gear-65"></i>
                      </div>
                    </div>
                    <div>
                      <h6 class="mb-0">Highly Reliable and Accurate.</h6>
                    </div>
                  </div>
                </li>
                <li class="py-2"> 
                  <div class="d-flex align-items-center"> 
                    <div>
                      <div class="badge badge-circle badge-primary mr-3">
                        <i class="ni ni-html5"></i>
                      </div>
                    </div>
                    <div>
                      <h6 class="mb-0">Faster & Responsive website.</h6>
                    </div>
                  </div>
                </li>
                <li class="py-2"> 
                  <div class="d-flex align-items-center"> 
                    <div>
                      <div class="badge badge-circle badge-primary mr-3">
                        <i class="ni ni-settings-gear-65"></i>
                      </div>
                    </div>
                    <div>
                      <h6 class="mb-0">Real time weather forecast.</h6>
                    </div>
                  </div>
                </li>
                <li class="py-2"> 
                  <div class="d-flex align-items-center"> 
                    <div>
                      <div class="badge badge-circle badge-primary mr-3">
                        <i class="ni ni-satisfied"></i>
                      </div>
                    </div>
                    <div>
                      <h6 class="mb-0">Integrated news feature.</h6>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
          </div>

          <div class="col-lg-7 col-md-12 pl-md-0"> 
            <img class="img-fluid ml-lg-5" src="assets/img/features.png" width="100%">
          </div>

        </div>
      </div>
      <span></span>
    </div>

    <!-- ======================================================================================================================================== -->
    <!-- Technologies Used section removed as requested -->
    <!-- ======================================================================================================================================== -->

<?php require("footer.php");?>

<script>
// Replace this with a NEW Gemini API key from Google AI Studio
const apiKey = "AIzaSyB50ZIox-s8KvjTGjhqHEsICBMMJxA4qtE";

const chatbox = document.getElementById("quote");
const authorN = document.getElementById("author");

function myFunction() {
    const msg = "Give me one motivational quote about agriculture or farming in the format: Quote text - Author name.";
    fetchQuote(msg);
}

function fetchQuote(promptText) {
    try {
        const settings = {
            url: "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash-latest:generateContent?key=" + apiKey,
            method: "POST",
            timeout: 0,
            headers: {
                "Content-Type": "application/json"
            },
            data: JSON.stringify({
                contents: [
                    {
                        parts: [
                            { text: promptText }
                        ]
                    }
                ]
            })
        };

        $.ajax(settings).done(function (response) {
            chatbox.innerHTML = "";
            authorN.innerHTML = "";

            let fullText = "";

            try {
                fullText = response.candidates[0].content.parts[0].text || "";
            } catch (e) {
                fullText = "जय जवान, जय किसान - Lal Bahadur Shastri";
            }

            let quoteText = fullText;
            let authorText = "Unknown";

            if (fullText.includes(" - ")) {
                const parts = fullText.split(" - ");
                quoteText = parts[0].trim();
                authorText = parts.slice(1).join(" - ").trim();
            }

            chatbox.append(quoteText);
            authorN.append(authorText);
        }).fail(function () {
            chatbox.innerHTML = "";
            authorN.innerHTML = "";
            const fallback = "जय जवान, जय किसान";
            chatbox.append(fallback);
            authorN.append("Lal Bahadur Shastri");
        });
    } catch (error) {
        chatbox.innerHTML = "";
        authorN.innerHTML = "";
        const fallback2 = "जय जवान, जय किसान";
        chatbox.append(fallback2);
        authorN.append("Lal Bahadur Shastri");
    }
}
</script>

</body>
</html>
