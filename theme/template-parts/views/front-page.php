<?php
if (!defined('ABSPATH')) {
    exit;
}

?>
<main id="main" class="christmas-home" data-static-view="front-page">
    <?php echo staticbridge_language_switcher('language-switcher--gateway'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
    <picture class="christmas-home__background">
        <source media="(max-width: 991.98px)" srcset="<?php echo esc_url(get_template_directory_uri() . '/assets/images/black-friday-clothing-mobile.png'); ?>" width="941" height="1672">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/black-friday-clothing-desktop.png'); ?>" alt="" width="1672" height="941" fetchpriority="high">
    </picture>
    <div class="christmas-home__content">
        <p class="christmas-home__brand"><?php echo esc_html(get_bloginfo('name')); ?></p>
        <svg class="christmas-home__ornament" aria-hidden="true" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M24 4v40M6.7 14l34.6 20M6.7 34l34.6-20"/><path d="m19 6 5 5 5-5M19 42l5-5 5 5M6 20l7-1.5L10.5 12M42 28l-7 1.5 2.5 6.5M6 28l7 1.5-2.5 6.5M42 20l-7-1.5 2.5-6.5"/></svg>
        <p class="christmas-home__eyebrow"><?php esc_html_e('Season of giving', 'dakabrand'); ?></p>
        <h1><?php esc_html_e('Merry Christmas', 'dakabrand'); ?></h1>
        <p class="christmas-home__intro"><?php esc_html_e('Find the perfect gift for everyone on your list.', 'dakabrand'); ?></p>
        <nav class="christmas-home__actions" aria-label="<?php esc_attr_e('Choose a collection', 'dakabrand'); ?>">
            <a class="christmas-button christmas-button--primary" href="<?php echo esc_url(home_url(DAKABRAND_CHRISTMAS_URL)); ?>"><?php esc_html_e('Shop Christmas Gifts', 'dakabrand'); ?></a>
            <a class="christmas-button" href="<?php echo esc_url(staticbridge_department_page_url('man')); ?>"><?php esc_html_e('Man', 'dakabrand'); ?></a>
            <a class="christmas-button" href="<?php echo esc_url(staticbridge_department_page_url('woman')); ?>"><?php esc_html_e('Woman', 'dakabrand'); ?></a>
        </nav>
    </div>
</main>
