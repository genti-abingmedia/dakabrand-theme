<?php
if (!defined('ABSPATH')) {
    exit;
}

$man_categories = array(
    __('Christmas', 'dakabrand') => DAKABRAND_CHRISTMAS_MAN_URL,
    __('New', 'dakabrand')      => '/product-category/man/',
    __('Puffers', 'dakabrand')  => '/product-category/man/clothing-man/?categories=jackets-man%3AJackets&page=1&limit=20&keyword=Puffer',
    __('Sneakers', 'dakabrand') => '/product-category/man/?categories=shoes-man%3ASHOES',
    __('Hoodies', 'dakabrand')  => '/product-category/man/clothing-man/?categories=hoodies-man%3AHoodies',
    __('Shirts', 'dakabrand')   => '/product-category/man/clothing-man/?categories=shirts-man%3AShirts',
    __('Jeans', 'dakabrand')    => '/product-category/man/clothing-man/?categories=jeans-man%3AJeans',
    __('Sets', 'dakabrand')     => '/product-category/man/?page=1&limit=20&keyword=set',
    __('Jackets', 'dakabrand')  => '/product-category/man/clothing-man/?categories=jackets-man%3AJackets',
    __('Watches', 'dakabrand')  => '/product-category/man/accessories-man/?categories=watches-man%3AWatches',
);

// Use the actual taxonomy tree, including descendants without a direct Man assignment.
$man_category_slugs = array('man');
$man_term = get_term_by('slug', 'man', 'product_cat');
if ($man_term instanceof WP_Term) {
    $man_descendants = get_terms(array(
        'taxonomy' => 'product_cat',
        'child_of' => $man_term->term_id,
        'hide_empty' => false,
        'fields' => 'slugs',
    ));
    if (!is_wp_error($man_descendants)) {
        $man_category_slugs = array_merge($man_category_slugs, $man_descendants);
    }
}

$man_catalog_url = wp_make_link_relative(staticbridge_catalog_category_url('/product-category/man/', 'man'));

$man_collections = array(
    'new'     => array(__('New In', 'dakabrand'), add_query_arg('orderby', 'date_created-desc', $man_catalog_url)),
    'deals'   => array(__('Top Deals', 'dakabrand'), wp_make_link_relative(staticbridge_catalog_category_url('/product-category/man/', 'big-offer'))),
    'limited' => array(__('Limited Stock', 'dakabrand'), add_query_arg('stock_status', 'instock:instock', $man_catalog_url)),
);

?>
<main id="main" class="man-landing" data-static-view="man">
    <h1 class="screen-reader-text"><?php esc_html_e('Man', 'dakabrand'); ?></h1>

    <section class="man-hero christmas-hero" aria-label="<?php esc_attr_e('Christmas', 'dakabrand'); ?>">
        <picture class="man-hero__media">
            <img src="<?php echo esc_url(staticbridge_resize_image_url(get_template_directory_uri() . '/assets/images/man-editorial-primary.jpg', 1000, 1000)); ?>" width="1000" height="1000" alt="" fetchpriority="high">
        </picture>
        <div class="christmas-hero__copy">
            <p class="christmas-hero__eyebrow"><?php esc_html_e('Season of giving', 'dakabrand'); ?></p>
            <h2 class="christmas-hero__title"><?php esc_html_e('Merry Christmas', 'dakabrand'); ?></h2>
            <p><?php esc_html_e('Find the perfect gift for everyone on your list.', 'dakabrand'); ?></p>
            <nav class="christmas-hero__actions" aria-label="<?php esc_attr_e('Choose a collection', 'dakabrand'); ?>">
                <a class="christmas-button" href="<?php echo esc_url(home_url(add_query_arg('stock_status', 'instock:instock', $man_catalog_url))); ?>" data-stock-mode="instock"><?php esc_html_e('In Stock', 'dakabrand'); ?></a>
                <a class="christmas-button" href="<?php echo esc_url(home_url(add_query_arg('stock_status', 'onbackorder:onbackorder', $man_catalog_url))); ?>" data-stock-mode="preorder"><?php esc_html_e('Preorder', 'dakabrand'); ?></a>
                <a class="christmas-button christmas-button--primary" href="<?php echo esc_url(home_url(DAKABRAND_CHRISTMAS_MAN_URL)); ?>"><?php esc_html_e('Christmas Gifts', 'dakabrand'); ?></a>
            </nav>
        </div>
    </section>

    <nav class="man-category-nav site-shell" aria-label="<?php esc_attr_e('Shop men by category', 'dakabrand'); ?>">
        <?php foreach ($man_categories as $label => $path) : ?>
            <a href="<?php echo esc_url(home_url($path)); ?>"><?php echo esc_html($label); ?></a>
        <?php endforeach; ?>
    </nav>

    <?php foreach ($man_collections as $collection_key => $collection) : ?>
        <?php if ('deals' === $collection_key) : ?>
            <section class="man-editorials" aria-label="<?php esc_attr_e('Featured men collections', 'dakabrand'); ?>">
                <a class="man-editorial man-editorial--preorder" href="<?php echo esc_url(home_url('/product-category/man/?stock_status=onbackorder%3Aonbackorder')); ?>">
                    <img src="<?php echo esc_url(staticbridge_resize_image_url(get_template_directory_uri() . '/assets/images/man-editorial-primary.jpg', 620, 596)); ?>" width="1237" height="1190" alt="" loading="lazy">
                    <span><?php esc_html_e('Preorder Only', 'dakabrand'); ?></span>
                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 12h14M14 6l6 6-6 6"/></svg>
                </a>
                <a class="man-editorial" href="<?php echo esc_url(home_url('/product-category/man/')); ?>">
                    <img src="<?php echo esc_url(staticbridge_resize_image_url(get_template_directory_uri() . '/assets/images/man-editorial-secondary.jpg', 620, 596)); ?>" width="1237" height="1190" alt="" loading="lazy">
                    <span><?php esc_html_e('Season Essentials', 'dakabrand'); ?></span>
                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 12h14M14 6l6 6-6 6"/></svg>
                </a>
            </section>
        <?php endif; ?>

        <section class="man-collection site-shell" aria-labelledby="man-<?php echo esc_attr($collection_key); ?>-title">
            <h2 id="man-<?php echo esc_attr($collection_key); ?>-title"><?php echo esc_html($collection[0]); ?></h2>
            <div class="man-product-grid product-grid" data-product-grid data-storefront-product-cards data-catalog-source="<?php echo esc_url($collection[1]); ?>" data-catalog-limit="10" data-catalog-landing data-catalog-category-slugs="<?php echo esc_attr(wp_json_encode($man_category_slugs)); ?>" aria-busy="true"></div>
            <p class="catalog-rail-status" role="status" data-catalog-rail-status><?php esc_html_e('Loading products…', 'dakabrand'); ?></p>

            <a class="man-collection__cta" href="<?php echo esc_url(home_url($collection[1])); ?>"><?php esc_html_e('View all', 'dakabrand'); ?></a>
        </section>
    <?php endforeach; ?>
</main>
