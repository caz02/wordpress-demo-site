<?php
// ===== Theme supports =====
// Register header menu
function acfflex_register_menus() {
  register_nav_menus([
    'header_menu' => __('Header Menu', 'acfflex'),
  ]);
}
add_action('after_setup_theme', 'acfflex_register_menus');

add_action('after_setup_theme', function () {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
});

// ===== Enqueue compiled assets from Vite =====
add_action('wp_enqueue_scripts', function () {
  $dir = get_template_directory();
  $uri = get_template_directory_uri();

  $css = $dir . '/dist/style.css';
  $js  = $dir . '/dist/main.js';

  if ( file_exists($css) ) {
    wp_enqueue_style('acfflex-style', $uri . '/dist/style.css', [], filemtime($css));
  }
  if ( file_exists($js) ) {
    wp_enqueue_script('acfflex-main', $uri . '/dist/main.js', [], filemtime($js), true);
  }
});

// ===== Carbon Fields boot + include fields =====
use Carbon_Fields\Carbon_Fields;
add_action('after_setup_theme', function () {
  // Boot Carbon Fields (required even if installed as a plugin)
  if ( class_exists( Carbon_Fields::class ) ) {
    Carbon_Fields::boot();
  }
});


// Load your custom field registrations
require_once __DIR__ . '/inc/custom-fields.php';


