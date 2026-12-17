<?php

/**
 * Section "banner" — carrousel de logos partenaires (groupe ACF `section_banner` : title, logos[image, link], order).
 * Défilement infini piloté par resources/scripts/banner.js.
 *
 * @var array $args ['section_banner' => array] — à défaut, lu sur l'objet courant.
 */

$object = get_queried_object();
$section_banner = $args['section_banner'] ?? (get_field('section_banner', $object->ID ?? 0) ?: []);

$logos = array_values(array_filter($section_banner['logos'] ?? [], static function ($logo): bool {
    return is_array($logo) && !empty($logo['image']['url']);
}));

if (empty($logos)) {
    return;
}

$title = trim((string) ($section_banner['title'] ?? ''));
?>

<section id="section-banner" class="section-banner" <?= $title !== '' ? 'aria-labelledby="section-banner-title"' : ''; ?>>
    <div class="section-header">
        <?php if ($title !== '') : ?>
            <h2 id="section-banner-title" class="section-title"><?= strip_tags($title); ?></h2>
        <?php endif; ?>
    </div>
    <div class="scroller" data-count="<?= count($logos); ?>">
        <div class="scroller-inner">
            <?php foreach ($logos as $logo) : ?>
                <?php
                $image = $logo['image'];
                $image_url = $image['sizes']['partner_logo'] ?? $image['sizes']['medium'] ?? $image['url'];
                $image_alt = $image['alt'] ?: __('Logo partenaire', 'theme_base');
                $link = (string) ($logo['link'] ?? '');
                ?>
                <?php if ($link !== '') : ?>
                    <a href="<?= esc_url($link); ?>" target="_blank" rel="noopener noreferrer" class="img-container">
                        <img src="<?= esc_url($image_url); ?>" alt="<?= esc_attr($image_alt); ?>" loading="lazy" decoding="async">
                    </a>
                <?php else : ?>
                    <div class="img-container">
                        <img src="<?= esc_url($image_url); ?>" alt="<?= esc_attr($image_alt); ?>" loading="lazy" decoding="async">
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>