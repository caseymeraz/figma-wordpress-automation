<?php
/**
 * Testimonial Block Template
 *
 * @package Juris_Base_Theme
 */

$quote = get_field('quote');
$author = get_field('author');
$role = get_field('role');
$author_image = get_field('author_image');

// Block attributes
$block_id = 'testimonial-' . $block['id'];
$class_name = 'testimonial-block';
if (!empty($block['className'])) {
    $class_name .= ' ' . $block['className'];
}
if (!empty($block['align'])) {
    $class_name .= ' align' . $block['align'];
}
?>

<div id="<?php echo esc_attr($block_id); ?>" class="<?php echo esc_attr($class_name); ?>" style="background: #f8f8f8; border-left: 6px solid var(--wp--preset--color--jd-blue); padding: 2rem; border-radius: 0 8px 8px 0; margin: 2rem 0;">

    <?php if ($quote) : ?>
        <blockquote style="font-size: 20px; font-style: italic; color: var(--wp--preset--color--jd-black); margin: 0 0 1.5rem 0; font-family: var(--wp--preset--font-family--be-vietnam);">
            "<?php echo esc_html($quote); ?>"
        </blockquote>
    <?php endif; ?>

    <footer style="display: flex; align-items: center; gap: 1rem;">
        <?php if ($author_image) : ?>
            <img src="<?php echo esc_url($author_image['sizes']['thumbnail']); ?>"
                 alt="<?php echo esc_attr($author); ?>"
                 style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
        <?php endif; ?>

        <div>
            <?php if ($author) : ?>
                <div style="font-weight: 700; color: var(--wp--preset--color--jd-black); margin-bottom: 0.25rem;">
                    <?php echo esc_html($author); ?>
                </div>
            <?php endif; ?>

            <?php if ($role) : ?>
                <div style="font-size: 14px; color: #666;">
                    <?php echo esc_html($role); ?>
                </div>
            <?php endif; ?>
        </div>
    </footer>

</div>
