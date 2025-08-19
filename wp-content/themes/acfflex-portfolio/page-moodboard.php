<?php
/**
 * Template Name: Moodboard
 */
get_header();

$images = carbon_get_post_meta( get_the_ID(), 'mood_gallery' );
$images = is_array($images) ? $images : [];

if ( count($images) > 1 ) {
  shuffle($images); // randomize only if it makes sense
}
?>
<main class="mood">
  <header class="mood__header">
    <div class="mood__title"><?php echo esc_html( get_the_title() ); ?></div>
    <nav class="mood__nav" aria-label="Moodboard links">
      <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
      <span>•</span>
      <a href="<?php echo esc_url( admin_url('post-new.php?post_type=page') ); ?>">Add</a>
      <span>•</span>
      <a href="https://lifebeyondthebraids.tumblr.com/" target="_blank" rel="noopener">Tumblr</a>
    </nav>
  </header>

  <div class="mood__wrap">
    <?php if ( ! empty($images) ) : ?>
      <div class="mood__grid">
        <?php foreach ( $images as $id ) :
          $full = wp_get_attachment_image_url( $id, 'full' );
          // Use attachment alt; fall back to file name if empty
          $alt  = get_post_meta( $id, '_wp_attachment_image_alt', true );
          if ( '' === trim( (string) $alt ) ) {
            $alt = basename( get_attached_file( $id ) );
          }
       
        ?>
          <article class="mood__post">
            <a class="mood__frame"
               href="<?php echo esc_url( $full ); ?>"
               target="_blank"
               rel="noopener"
               aria-label="Open full image in new tab">
              <?php
                // Output responsive image; 'large' keeps it light
                echo wp_get_attachment_image(
                  $id,
                  'large',
                  false,
                  [
                    'loading' => 'lazy',
                    'alt'     => esc_attr( $alt ),
                    // hint the layout that images will be around column width
                    'sizes'   => '(min-width:1200px) 280px, (min-width:900px) 33vw, (min-width:560px) 48vw, 92vw',
                  ]
                );
              ?>
            </a>
            <footer class="mood__meta">
            </footer>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <p class="mood__empty">Add images in the “Moodboard” meta box to see them here.</p>
    <?php endif; ?>
  </div>
</main>
<?php get_footer(); ?>
