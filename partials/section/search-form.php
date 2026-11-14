<section class="section-search-form" aria-label="<?= esc_attr__('Rechercher', 'theme_base'); ?>">
    <div class="container">
        <form role="search" method="get" action="<?= esc_url(home_url('/')); ?>" class="search-form">
            <label for="search-field" class="visually-hidden"><?= __('Rechercher', 'theme_base'); ?></label>
            <input type="search" id="search-field" name="s" value="<?= esc_attr(get_search_query()); ?>" placeholder="<?= esc_attr__('Rechercher un article, un photobooth…', 'theme_base'); ?>">
            <div class="button-background-primary">
                <button type="submit" class="btn"><?= __('Rechercher', 'theme_base'); ?></button>
            </div>
        </form>
    </div>
</section>
