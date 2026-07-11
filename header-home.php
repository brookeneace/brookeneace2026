<?php
$current = basename($_SERVER['PHP_SELF']); // e.g. 'about.php'
?>

<!doctype html>
<html class="no-js" lang="">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title></title>
  <meta name="description" content="">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link rel="manifest" href="site.webmanifest">
  <link rel="apple-touch-icon" href="icon.png">
  <!-- Place favicon.ico in the root directory -->
  <link href="https://fonts.googleapis.com/css?family=Cormorant+Garamond|Montserrat:300,500,600" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&family=Playfair+Display:wght@400..900&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/ed9e4ff3f8.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
  <link rel="stylesheet" href="css/normalize.css">
  <link rel="stylesheet" href="sass/main.css">
  

</head>

<body class="home">
  <!--[if lte IE 9]>
    <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
  <![endif]-->

  <!-- Add your site or application content here -->
    
  <nav class="home-new">
    <section class="nav-content"><div class="nav-interior">
    <a href="index.php" class="namespan"><span><img src="img/initials.svg" /></span></a>
    <div class="home-nav">
      <ul>
        <li><a href="about.php" class="<?= $current === 'about.php' ? 'active' : '' ?>">About</a></li>
        <!-- <li><a href="experience.php">Experience</a></li> -->
        <li><a href="contact.php" class="<?= $current === 'contact.php' ? 'active' : '' ?>">Contact</a></li>  
      </ul>
    </div>
    </div> </section>
  </nav>
