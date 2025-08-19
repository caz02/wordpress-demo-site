<?php
get_header();

use Carbon_Fields\Helper\Helper;

// Get all sections added on this page
$sections = carbon_get_post_meta( get_the_ID(), 'page_sections' );
?>
<main id="main" class="site-main">
  <?php if ( ! empty($sections) ): ?>
    <?php foreach ( $sections as $section ): ?>
      <?php
        $type = $section['_type'] ?? ''; // 'hero_section', 'text_section', etc.
        switch ($type) {
          case 'hero_section':
            $headline   = $section['headline']   ?? '';
            $subheading = $section['subheading'] ?? '';
            $bg_id      = $section['background'] ?? 0;
            $bg_url     = $bg_id ? wp_get_attachment_image_url($bg_id, 'full') : '';
            ?>
            <section class="module-hero" style="<?php echo $bg_url ? 'background-image:url('.esc_url($bg_url).')' : ''; ?>">
              <div class="container">
                <?php if ($headline):   ?><h1><?php echo esc_html($headline); ?></h1><?php endif; ?>
                <?php if ($subheading): ?><p><?php echo esc_html($subheading); ?></p><?php endif; ?>
              </div>
            </section>
            <?php
            break;

          case 'text_section':
            $title   = $section['title']   ?? '';
            $content = $section['content'] ?? '';
            ?>
            <section class="module-text-block">
              <div class="container">
                <?php if ($title): ?><h2><?php echo esc_html($title); ?></h2><?php endif; ?>
                <?php if ($content): ?><div class="copy"><?php echo wp_kses_post($content); ?></div><?php endif; ?>
              </div>
            </section>
            <?php
            break;

                case 'gallery_section':
                $images = $section['images'] ?? [];
                // resolve link to your moodboard page by slug
                $moodboard = get_page_by_path('some-pics-i-like'); // <-- change if your slug differs
                $mood_url  = $moodboard ? get_permalink($moodboard) : home_url('/');

                ?>
                <section class="module-gallery">
                    <div class="gallery-track">
                    <?php foreach ($images as $img_id): ?>
                        <figure class="gallery-tile">
                        <?php echo wp_get_attachment_image($img_id, 'large', false, ['loading'=>'lazy']); ?>
                        <a class="gallery-overlay" href="<?php echo esc_url($mood_url); ?>">
                            Tumblr-style page
                        </a>
                        </figure>
                    <?php endforeach; ?>
                    </div>
                    <button class="gallery-prev" aria-label="Previous">&#10094;</button>
                    <button class="gallery-next" aria-label="Next">&#10095;</button>
                </section>
                <?php
                break;

        }
      ?>
    <?php endforeach; ?>
  <?php else: ?>
    <?php if ( have_posts() ) while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
