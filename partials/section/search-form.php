<section class="section-search-form" aria-label="<?= esc_attr__('Rechercher', 'lumiboo'); ?>">
    <div class="container">
        <form role="search" method="get" action="<?= esc_url(home_url('/')); ?>" class="search-form">
            <label for="search-field" class="visually-hidden"><?= esc_html__('Rechercher', 'lumiboo'); ?></label>
            <input type="search" id="search-field" name="s" value="<?= esc_attr(get_search_query()); ?>" placeholder="<?= esc_attr__('Rechercher un article, un photobooth…', 'lumiboo'); ?>">
            <div class="button-background-primary">
                <button type="submit" class="btn"><?= esc_html__('Rechercher', 'lumiboo'); ?></button>
            </div>
        </form>
    </div>
</section>
