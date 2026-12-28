<?php
if (!defined('ABSPATH')) {
    exit;
}

$woman_categories = array(
    __('Christmas', 'dakabrand') => DAKABRAND_CHRISTMAS_WOMEN_URL,
    __('New', 'dakabrand')        => '/product-category/women/',
    __('Puffers', 'dakabrand')    => '/product-category/women/?page=1&limit=20&keyword=Puffer',
    __('Bags', 'dakabrand')       => '/product-category/women/?categories=handbags%3ABags',
    __('Dresses', 'dakabrand')    => '/product-category/women/clothing/?categories=dresses%3ADresses',
    __('Shirts', 'dakabrand')     => '/product-category/women/clothing/?categories=shirts-women%3AShirts',
    __('Jeans', 'dakabrand')      => '/product-category/women/clothing/?categories=jeans-women%3AJeans',
    __('Sets', 'dakabrand')       => '/product-category/women/?page=1&limit=20&keyword=Set',
    __('Coats', 'dakabrand')      => '/product-category/women/?page=1&limit=20&keyword=coat',
    __('Sunglasses', 'dakabrand') => '/product-category/women/accessories/?categories=sunglasses-women%3ASunglasses',
);

// The filter service needs an explicit category; it ignores the archive path.
$woman_catalog_url = wp_make_link_relative(staticbridge_catalog_category_url('/product-category/women/', 'women'));

$woman_collections = array(
    'new'     => array(__('New In', 'dakabrand'), add_query_arg('orderby', 'date_created-desc', $woman_catalog_url)),
    'deals'   => array(__('Top Deals', 'dakabrand'), wp_make_link_relative(staticbridge_catalog_category_url('/product-category/women/', 'big-offer-women'))),
    'limited' => array(__('Limited Stock', 'dakabrand'), add_query_arg('stock_status', 'instock:instock', $woman_catalog_url)),
);

?>
<main id="main" class="woman-landing man-landing" data-static-view="woman">
    <h1 class="screen-reader-text"><?php esc_html_e('Woman', 'dakabrand'); ?></h1>

    <section class="woman-hero man-hero christmas-hero" aria-label="<?php esc_attr_e('Christmas', 'dakabrand'); ?>">
        <picture class="man-hero__media">
            <img src="<?php echo esc_url(staticbridge_resize_image_url(get_template_directory_uri() . '/assets/images/woman-editorial-primary.jpg', 1000, 1000)); ?>" width="1000" height="1000" alt="" fetchpriority="high">
        </picture>
        <div class="christmas-hero__copy">
            <p class="christmas-hero__eyebrow"><?php esc_html_e('Season of giving', 'dakabrand'); ?></p>
            <h2 class="christmas-hero__title"><?php esc_html_e('Merry Christmas', 'dakabrand'); ?></h2>
            <p><?php esc_html_e('Find the perfect gift for everyone on your list.', 'dakabrand'); ?></p>
            <nav class="christmas-hero__actions" aria-label="<?php esc_attr_e('Choose a collection', 'dakabrand'); ?>">
                <a class="christmas-button" href="<?php echo esc_url(home_url('/product-category/women/?stock_status=instock%3Ainstock')); ?>" data-stock-mode="instock"><?php esc_html_e('In Stock', 'dakabrand'); ?></a>
                <a class="christmas-button" href="<?php echo esc_url(home_url('/product-category/women/?stock_status=onbackorder%3Aonbackorder')); ?>" data-stock-mode="preorder"><?php esc_html_e('Preorder', 'dakabrand'); ?></a>
                <a class="christmas-button christmas-button--primary" href="<?php echo esc_url(home_url(DAKABRAND_CHRISTMAS_WOMEN_URL)); ?>"><?php esc_html_e('Christmas Gifts', 'dakabrand'); ?></a>
            </nav>
        </div>
    </section>

    <nav class="woman-category-nav man-category-nav site-shell" aria-label="<?php esc_attr_e('Shop women by category', 'dakabrand'); ?>">
        <?php foreach ($woman_categories as $label => $path) : ?>
            <a href="<?php echo esc_url(home_url($path)); ?>"><?php echo esc_html($label); ?></a>
        <?php endforeach; ?>
    </nav>

    <?php foreach ($woman_collections as $collection_key => $collection) : ?>
        <?php if ('deals' === $collection_key) : ?>
            <section class="woman-editorials man-editorials" aria-label="<?php esc_attr_e('Featured women collections', 'dakabrand'); ?>">
                <a class="woman-editorial man-editorial man-editorial--preorder" href="<?php echo esc_url(home_url('/product-category/women/?stock_status=onbackorder%3Aonbackorder')); ?>">
                    <img src="<?php echo esc_url(staticbridge_resize_image_url(get_template_directory_uri() . '/assets/images/woman-editorial-primary.jpg', 620, 596)); ?>" width="1237" height="1190" alt="" loading="lazy">
                    <span><?php esc_html_e('Preorder Only', 'dakabrand'); ?></span>
                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 12h14M14 6l6 6-6 6"/></svg>
                </a>
                <a class="woman-editorial man-editorial" href="<?php echo esc_url(home_url('/product-category/women/')); ?>">
                    <img src="<?php echo esc_url(staticbridge_resize_image_url(get_template_directory_uri() . '/assets/images/woman-editorial-secondary.jpg', 620, 596)); ?>" width="1237" height="1189" alt="" loading="lazy">
                    <span><?php esc_html_e('Season Essentials', 'dakabrand'); ?></span>
                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 12h14M14 6l6 6-6 6"/></svg>
                </a>
            </section>
        <?php endif; ?>

        <section class="woman-collection man-collection site-shell" aria-labelledby="woman-<?php echo esc_attr($collection_key); ?>-title">
            <h2 id="woman-<?php echo esc_attr($collection_key); ?>-title"><?php echo esc_html($collection[0]); ?></h2>
            <div class="woman-product-grid man-product-grid product-grid" data-product-grid data-storefront-product-cards data-catalog-source="<?php echo esc_url($collection[1]); ?>" data-catalog-limit="10" data-catalog-landing aria-busy="true"></div>
            <p class="catalog-rail-status" role="status" data-catalog-rail-status><?php esc_html_e('Loading products…', 'dakabrand'); ?></p>

            <a class="woman-collection__cta man-collection__cta" href="<?php echo esc_url(home_url($collection[1])); ?>"><?php esc_html_e('View all', 'dakabrand'); ?></a>
        </section>
    <?php endforeach; ?>
</main>
