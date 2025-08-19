<?php get_header(); ?>
<main id="main" class="site-main">
  <div class="container">
    <h1><?php bloginfo('name'); ?></h1>
    <p>Your new theme is active. This is index.php.</p>
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); the_content(); endwhile; endif; ?>
  </div>
</main>
<?php get_footer(); ?>
