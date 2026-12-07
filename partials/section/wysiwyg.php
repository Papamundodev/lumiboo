<?php
$section = $args['section_wysiwyg'] ?? [];
?>

<?php if (!empty($section['text'])) : ?>
    <section class="section-wysiwyg">
        <div class="container">
            <div class="content-wysiwyg">
                <?= wpautop($section['text']); ?>
            </div>
        </div>
    </section>
<?php endif; ?>
