<?php
include 'header.php';

?>
<title>Home | Saint Francis of Assisi College Bacoor</title>
<script async src="https://www.googletagmanager.com/gtag/js?id=G-S6BLSMCF9Q">
</script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-S6BLSMCF9Q');
</script>
</head>
<script async src="https://www.googletagmanager.com/gtag/js?id=G-7VLEHZJ5Z6"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-7VLEHZJ5Z6');
</script>

<body>
    
    
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KG6WD3G"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

<div id="fb-root"></div>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v11.0" nonce="sSX03XeH"></script>

 <?php
 include ('navbar.php')
 ?>
  
  <section id="hero" class="hero-section d-flex justify-content-center align-items-center">
    <div class="container position-relative" data-aos="zoom-in" data-aos-delay="100">
        <div class="row hero-row">
        <div class="col-md-auto hero-logo">
            <img src="img/sfac_logo.png" alt="SFAC Logo">
        </div>
        <div class="col hero-text">
            <h1>Welcome to<br> Saint Francis of Assisi College - Bacoor</h1>
            <h2>#96 Bayanan, City of Bacoor, Cavite</h2>
            <a href="contact.php" class="btn-get-started">Contact Us!</a>
        </div>
        </div>
        <div class="hero-tagline d-flex justify-content-end">
        <img src="img/Tagline.png" alt="Tagline">
        </div>
    </div>
    </section>

    <section id="events" class="events">
      <div class="container">

      <div class="row">
          <div class="col-md-6 d-flex align-items-center">
            <div class="card">
              <div class="card-img">
                <img src="img/basic_ed.jpg" alt="...">
              </div>
              <div class="card-body">
                <h5 class="card-title"><a href="department_bed.php">Basic Education Department</a></h5>
              </div>
            </div>
          </div>
          <div class="col-md-6 d-flex align-items-center">
            <div class="card">
              <div class="card-img">
                <img src="img/higher_ed.jpg" alt="...">
              </div>
              <div class="card-body">
                <h5 class="card-title"><a href="department_hed.php">Higher Education Department</a></h5>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>


<?php
include ('footer.php');
?>

