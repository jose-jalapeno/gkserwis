<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
  <link rel="manifest" href="site.webmanifest">
	

	<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=AW-16447944090"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());

		gtag('config', 'AW-16447944090');
	</script>
	
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header>
  <div id="topbar" class="container">
    <div class="branding">
      <img src="<?php echo get_template_directory_uri(); ?>/img/gk-logo.svg" alt="Logo GK Serwis">
    </div><!-- .branding -->
    <nav id="main-menu">
      <ul>
        <li><a href="#workshop">Serwis</a></li>
        <li><a href="#tire-service">Wulkanizacja</a></li>
        <li><a href="#contact">O nas</a></li>
        <li><a href="#contact">Kontakt</a></li>
      </ul>
    </nav><!-- #main-menu -->
  </div><!-- #topbar -->
</header>

<section id="hero">

  <div class="container">
    <div id="hero-content">
      <div class="content active">
        <h2>Serwis Mercedes-Benz</h2>
        <p>Oferujemy pogwarancyjny serwis aut marki Mercedes-Benz. Posiadamy wileloletnie doświadczenie w obsłudze wszystkich modeli osobowych tej marki. Jako nieliczni, oferujemy także serwis aut AMG oraz posiadamy dostęp do cyfrowej książki serwisowej.</p>
        <a href="#workshop" class="button">Czytaj więcej</a>
      </div>

      <div class="content">
        <h2>Nowoczesna wulkanizacja</h2>
        <p>Jako jeden z nielicznych warsztatów wulkanizacyjnych w Trójmieście, posiadamy nowoczesną maszynę do wyważania kół dużych rozmiarów &mdash; nawet do 23 cali &mdash; która nie uszkodzi felgi.</p>
        <a href="#tire-service" class="button">Czytaj więcej</a>
      </div>
    </div>

    <div id="hero-controls">
      <a href="#" class="active"><span>01</span> Serwis Mercedes-Benz</a>
      <a href="#"><span>02</span> Nowoczesna wulkanizacja</a>
    </div>
  </div>

</section>

<main>