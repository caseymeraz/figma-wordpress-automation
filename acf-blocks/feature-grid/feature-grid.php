<?php
/**
 * Feature Grid Block Template
 *
 * @package Juris_Base_Theme
 */

$features = get_field('features');

// Block attributes
$block_id = 'feature-grid-' . $block['id'];
$class_name = 'feature-grid-block';
if (!empty($block['className'])) {
    $class_name .= ' ' . $block['className'];
}
if (!empty($block['align'])) {
    $class_name .= ' align' . $block['align'];
}

if (!$features) {
    return;
}
?>

<div id="<?php echo esc_attr($block_id); ?>" class="<?php echo esc_attr($class_name); ?>" style="margin: 3rem 0;">

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">

        <?php foreach ($features as $feature) : ?>
            <div style="background: #F8F8F8; padding: 2rem; border-radius: 12px; border-top: 4px solid var(--wp--preset--color--jd-blue);">

                <?php if (!empty($feature['icon'])) : ?>
                    <div style="margin-bottom: 1.5rem;">
                        <img src="<?php echo esc_url($feature['icon']['sizes']['thumbnail']); ?>"
                             alt="<?php echo esc_attr($feature['title']); ?>"
                             style="width: 60px; height: 60px; object-fit: contain;">
                    </div>
                <?php endif; ?>

                <?php if (!empty($feature['title'])) : ?>
                    <h3 style="font-size: 20px; font-weight: 700; color: var(--wp--preset--color--jd-black); margin: 0 0 1rem 0; font-family: var(--wp--preset--font-family--be-vietnam);">
                        <?php echo esc_html($feature['title']); ?>
                    </h3>
                <?php endif; ?>

                <?php if (!empty($feature['description'])) : ?>
                    <p style="font-size: 16px; color: #444; margin: 0; line-height: 1.6;">
                        <?php echo esc_html($feature['description']); ?>
                    </p>
                <?php endif; ?>

            </div>
        <?php endforeach; ?>

    </div>

</div>
