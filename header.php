<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <!-- Google tag (gtag.js) -->
  <!-- Installed 01Aug2025 -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-WJLRSB81YG"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());

	  gtag('config', 'G-WJLRSB81YG');
	</script>

  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Jacob's Well Resort Occidental Mindoro</title>
  <?php wp_head(); ?>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;600;700&display=swap" rel="stylesheet">


</head>
<body <?php body_class(); ?>>

<header class="site-header">
  
  <div class="nav-container">
    <div class="logo">
      <a href="#home">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="Jacob's Well Logo" style="height: 60px;">
      </a>
    </div>

    <nav class="main-nav" id="mainNav">
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#rooms">Rooms & Rates</a></li>
        <li><a href="#amenities">Amenities</a></li>
        <li><a href="#activities">Activities</a></li>
        <li><a href="#gallery">Gallery</a></li>
        <li><a href="#contact">Contact Us</a></li>
      </ul>
    </nav>

    <div class="nav-toggle" id="navToggle">☰</div>
  </div>

</header>

