<?php

  function gk_service_styling() {
    wp_enqueue_style('standard', get_template_directory_uri() . '/assets/css/standard.css');
    wp_enqueue_style('mapbox-css', 'https://api.mapbox.com/mapbox-gl-js/v3.1.0/mapbox-gl.css');
    wp_enqueue_script('mapbox-js', 'https://api.mapbox.com/mapbox-gl-js/v3.1.0/mapbox-gl.js','','',array('strategy' => 'async', 'in_footer' => 'true'));
	wp_enqueue_script('scripts', get_template_directory_uri() . '/assets/js/scripts.js','','',array('in_footer' => 'true'));
	wp_enqueue_script('map', get_template_directory_uri() . '/assets/js/map.js',array('mapbox-js'),'',array('in_footer' => 'true'));
  }

  add_action('wp_enqueue_scripts', 'gk_service_styling');

  function website_fonts() { 
  ?> 

  <!-- Code snippet to speed up Google Fonts rendering: googlefonts.3perf.com --> 
  <link rel="dns-prefetch" href="https://fonts.gstatic.com"> 
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="anonymous"> 
  <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@300&family=Mohave:wght@300;500&display=swap" as="fetch" crossorigin="anonymous"> 
  <script type="text/javascript"> 
  !function(e,n,t){"use strict";var o="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@300&family=Mohave:wght@300;500&display=swap",r="__3perf_googleFontsStylesheet";function c(e){(n.head||n.body).appendChild(e)}function a(){var e=n.createElement("link");e.href=o,e.rel="stylesheet",c(e)}function f(e){if(!n.getElementById(r)){var t=n.createElement("style");t.id=r,c(t)}n.getElementById(r).innerHTML=e}e.FontFace&&e.FontFace.prototype.hasOwnProperty("display")?(t[r]&&f(t[r]),fetch(o).then(function(e){return e.text()}).then(function(e){return e.replace(/@font-face {/g,"@font-face{font-display:swap;")}).then(function(e){return t[r]=e}).then(f).catch(a)):a()}(window,document,localStorage); 
  </script>
  <!-- End of code snippet for Google Fonts -->
  
  <?php
  }

add_action( 'wp_head', 'website_fonts' );
add_theme_support( 'title-tag' );                                         // Add title tag to titlebar
add_theme_support( 'post-thumbnails' );                                   // Add post and page thumbnail support
add_theme_support( 'wp-block-styles' );                                   // Add support for Block Styles.
add_theme_support( 'align-wide' );                                        // Add support for full and wide align images.
add_filter( 'show_admin_bar', '__return_false' );                         // Remove admin bar
add_filter( 'auto_update_plugin', '__return_true' );                      // Auto update plugins

?>