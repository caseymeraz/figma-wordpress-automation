<?php
/**
 * Juris Base Theme Functions
 *
 * @package Juris_Base_Theme
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Theme Setup
 */
function juris_theme_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));

    // Editor styles
    add_theme_support('editor-styles');
    add_editor_style('style.css');
}
add_action('after_setup_theme', 'juris_theme_setup');

/**
 * Enqueue Theme Assets
 */
function juris_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style(
        'juris-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap',
        array(),
        null
    );

    // Theme stylesheet
    wp_enqueue_style(
        'juris-style',
        get_stylesheet_uri(),
        array('juris-fonts'),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'juris_enqueue_assets');

/**
 * Register ACF Blocks
 */
function juris_register_acf_blocks() {
    if (!function_exists('acf_register_block_type')) {
        return;
    }

    // Testimonial Block
    acf_register_block_type(array(
        'name'              => 'testimonial',
        'title'             => __('Testimonial', 'juris-base-theme'),
        'description'       => __('Client testimonial block with quote and attribution', 'juris-base-theme'),
        'render_template'   => 'acf-blocks/testimonial/testimonial.php',
        'category'          => 'juris-blocks',
        'icon'              => 'format-quote',
        'keywords'          => array('testimonial', 'quote', 'review'),
        'supports'          => array(
            'anchor' => true,
            'align' => array('wide', 'full'),
        ),
    ));

    // CTA Block
    acf_register_block_type(array(
        'name'              => 'cta',
        'title'             => __('CTA Block', 'juris-base-theme'),
        'description'       => __('Call-to-action block with heading, text, and button', 'juris-base-theme'),
        'render_template'   => 'acf-blocks/cta/cta.php',
        'category'          => 'juris-blocks',
        'icon'              => 'megaphone',
        'keywords'          => array('cta', 'call to action', 'button'),
        'supports'          => array(
            'anchor' => true,
            'align' => array('wide', 'full'),
        ),
    ));

    // Feature Grid Block
    acf_register_block_type(array(
        'name'              => 'feature-grid',
        'title'             => __('Feature Grid', 'juris-base-theme'),
        'description'       => __('Grid of features with icons, headings, and descriptions', 'juris-base-theme'),
        'render_template'   => 'acf-blocks/feature-grid/feature-grid.php',
        'category'          => 'juris-blocks',
        'icon'              => 'grid-view',
        'keywords'          => array('features', 'grid', 'services'),
        'supports'          => array(
            'anchor' => true,
            'align' => array('wide', 'full'),
        ),
    ));
}
add_action('acf/init', 'juris_register_acf_blocks');

/**
 * Register Custom Block Category
 */
function juris_register_block_category($categories) {
    return array_merge(
        array(
            array(
                'slug'  => 'juris-blocks',
                'title' => __('Juris Blocks', 'juris-base-theme'),
                'icon'  => 'admin-site-alt3',
            ),
        ),
        $categories
    );
}
add_filter('block_categories_all', 'juris_register_block_category', 10, 1);

/**
 * Register ACF Field Groups
 */
function juris_register_acf_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    // Testimonial Block Fields
    acf_add_local_field_group(array(
        'key' => 'group_testimonial',
        'title' => 'Testimonial Block Fields',
        'fields' => array(
            array(
                'key' => 'field_testimonial_quote',
                'label' => 'Quote',
                'name' => 'quote',
                'type' => 'textarea',
                'required' => 1,
                'rows' => 4,
            ),
            array(
                'key' => 'field_testimonial_author',
                'label' => 'Author Name',
                'name' => 'author',
                'type' => 'text',
                'required' => 1,
            ),
            array(
                'key' => 'field_testimonial_role',
                'label' => 'Role/Title',
                'name' => 'role',
                'type' => 'text',
            ),
            array(
                'key' => 'field_testimonial_image',
                'label' => 'Author Photo',
                'name' => 'author_image',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'thumbnail',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'block',
                    'operator' => '==',
                    'value' => 'acf/testimonial',
                ),
            ),
        ),
    ));

    // CTA Block Fields
    acf_add_local_field_group(array(
        'key' => 'group_cta',
        'title' => 'CTA Block Fields',
        'fields' => array(
            array(
                'key' => 'field_cta_heading',
                'label' => 'Heading',
                'name' => 'heading',
                'type' => 'text',
                'required' => 1,
            ),
            array(
                'key' => 'field_cta_text',
                'label' => 'Text',
                'name' => 'text',
                'type' => 'textarea',
                'rows' => 3,
            ),
            array(
                'key' => 'field_cta_button_text',
                'label' => 'Button Text',
                'name' => 'button_text',
                'type' => 'text',
                'default_value' => 'Get Started',
            ),
            array(
                'key' => 'field_cta_button_url',
                'label' => 'Button URL',
                'name' => 'button_url',
                'type' => 'url',
                'default_value' => 'https://jurisdigital.com/quote-form/',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'block',
                    'operator' => '==',
                    'value' => 'acf/cta',
                ),
            ),
        ),
    ));

    // Feature Grid Block Fields
    acf_add_local_field_group(array(
        'key' => 'group_feature_grid',
        'title' => 'Feature Grid Block Fields',
        'fields' => array(
            array(
                'key' => 'field_features',
                'label' => 'Features',
                'name' => 'features',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Feature',
                'sub_fields' => array(
                    array(
                        'key' => 'field_feature_icon',
                        'label' => 'Icon',
                        'name' => 'icon',
                        'type' => 'image',
                        'return_format' => 'array',
                        'preview_size' => 'thumbnail',
                    ),
                    array(
                        'key' => 'field_feature_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_feature_description',
                        'label' => 'Description',
                        'name' => 'description',
                        'type' => 'textarea',
                        'rows' => 3,
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'block',
                    'operator' => '==',
                    'value' => 'acf/feature-grid',
                ),
            ),
        ),
    ));
}
add_action('acf/init', 'juris_register_acf_fields');

/**
 * Disable theme.json caching during development
 * Set WP_DEBUG to true in wp-config.php to enable
 */
if (defined('WP_DEBUG') && WP_DEBUG) {
    add_filter('wp_theme_json_get_style_nodes', function() {
        return array();
    });
}
