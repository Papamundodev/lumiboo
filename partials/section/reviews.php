<?php
$section_reviews = $args['section_reviews'] ?? [];
?>

<?php if (!empty($section_reviews)) : ?>
    <section class="section-reviews" aria-labelledby="section-reviews-title">
        <div class="container">
            <div class="section-reviews-header section-header">
                <?php if (!empty($section_reviews['title'])) : ?>
                    <h2 id="section-reviews-title" class="section-title"><?= strip_tags($section_reviews['title'], '<strong>'); ?></h2>
                <?php endif; ?>
                <?php if (!empty($section_reviews['text'])) : ?>
                    <div class="content-wysiwyg">
                        <?= wpautop($section_reviews['text']); ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php if (!empty($section_reviews['shortcode_badge'])) : ?>
                <?= do_shortcode($section_reviews['shortcode_badge']); ?>
            <?php endif; ?>
            <?php if (!empty($section_reviews['shortcode'])) : ?>
                <?= do_shortcode($section_reviews['shortcode']); ?>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>