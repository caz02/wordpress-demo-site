<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header class="site-header">
  <div class="container">
    <?php if ( ! is_page_template('page-moodboard.php') ) : ?>
      <nav class="nav" aria-label="Main">
        <?php
        wp_nav_menu([
          'theme_location' => 'header_menu',
          'container'      => false,
          'menu_class'     => 'nav__list',
          'fallback_cb'    => false,
        ]);
        ?>
      </nav>
    <?php endif; ?>
  </div>
</header>
