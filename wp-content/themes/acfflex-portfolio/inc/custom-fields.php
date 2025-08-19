<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

// Attach fields to Pages
add_action('carbon_fields_register_fields', function () {
    Container::make('post_meta', __('Page Builder'))
        ->where('post_type', '=', 'page')
        ->add_fields([
            Field::make('complex', 'page_sections', 'Page Sections')
               ->set_layout('tabbed-horizontal') // tabs along the top
// or
// ->set_layout('grid')            // card grid UI
                ->add_fields('hero_section', 'Hero Section', [
                    Field::make('text', 'headline', 'Headline'),
                    Field::make('image', 'background', 'Background Image'),
                ])
                ->add_fields('text_section', 'Text Block', [
                    Field::make('text', 'title', 'Title'),
                    Field::make('rich_text', 'content', 'Content'),
                ])
                ->add_fields('gallery_section', 'Gallery', [
                    Field::make('media_gallery', 'images', 'Images'),
                ])
                ->add_fields('cta_section', 'Call to Action', [
                    Field::make('text', 'cta_text', 'Button Text'),
                    Field::make('text', 'cta_url', 'Button URL'),
                    
                ]),
        ]);
});

add_action('carbon_fields_register_fields', function () {
  \Carbon_Fields\Container::make('post_meta', __('Moodboard'))
    ->where('post_type', '=', 'page')
    ->where('post_template', '=', 'page-moodboard.php')
    ->add_fields([
      \Carbon_Fields\Field::make('media_gallery', 'mood_gallery', 'Images')
        ->set_help_text('Pick any images you like. They’ll display in a masonry grid.'),
    ]);
});

