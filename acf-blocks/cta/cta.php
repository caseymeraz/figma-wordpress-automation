<?php
/**
 * CTA Block Template
 *
 * @package Juris_Base_Theme
 */

$heading = get_field('heading');
$text = get_field('text');
$button_text = get_field('button_text') ?: 'Get Started';
$button_url = get_field('button_url') ?: 'https://jurisdigital.com/quote-form/';

// Block attributes
$block_id = 'cta-' . $block['id'];
$class_name = 'cta-block';
if (!empty($block['className'])) {
    $class_name .= ' ' . $block['className'];
}
if (!empty($block['align'])) {
    $class_name .= ' align' . $block['align'];
}
?>

<div id="<?php echo esc_attr($block_id); ?>" class="<?php echo esc_attr($class_name); ?>" style="background: linear-gradient(135deg, rgba(111, 255, 44, 0.1), rgba(20, 238, 238, 0.1)); padding: 3rem 2rem; border-radius: 12px; text-align: center; margin: 3rem 0;">

    <?php if ($heading) : ?>
        <h2 style="font-size: 32px; font-weight: 700; color: var(--wp--preset--color--jd-black); margin: 0 0 1rem 0; font-family: var(--wp--preset--font-family--be-vietnam);">
            <?php echo esc_html($heading); ?>
        </h2>
    <?php endif; ?>

    <?php if ($text) : ?>
        <p style="font-size: 18px; color: #444; margin: 0 0 2rem 0; max-width: 600px; margin-left: auto; margin-right: auto;">
            <?php echo esc_html($text); ?>
        </p>
    <?php endif; ?>

    <a href="<?php echo esc_url($button_url); ?>"
       class="wp-block-button__link"
       style="display: inline-block; background: var(--wp--preset--color--jd-black); color: var(--wp--preset--color--jd-white); padding: 14px 32px; border-radius: 8px; font-weight: 600; text-decoration: none; font-size: 16px; transition: all 0.3s ease;">
        <?php echo esc_html($button_text); ?>
    </a>

</div>

<style>
    #<?php echo esc_attr($block_id); ?> a:hover {
        background: var(--wp--preset--color--jd-blue) !important;
        color: var(--wp--preset--color--jd-black) !important;
    }
</style>
