<?php

if (!defined('ABSPATH')) {
    exit;
}

// Set to true when the Black Friday products are ready for the storefront.
// Regenerate static HTML and purge storefront/filter caches after changing it.
if (!defined('DAKABRAND_SHOW_BLACK_FRIDAY_PRODUCTS')) {
    define('DAKABRAND_SHOW_BLACK_FRIDAY_PRODUCTS', true);
}

// Where the Christmas campaign buttons and navigation links point.
// General links open both collections; Women and Man links open their own.
if (!defined('DAKABRAND_CHRISTMAS_URL')) {
    define('DAKABRAND_CHRISTMAS_URL', '/shop/?categories=christmas-women%3AChristmas%2Cchristmas-man%3AChristmas');
}
if (!defined('DAKABRAND_CHRISTMAS_WOMEN_URL')) {
    define('DAKABRAND_CHRISTMAS_WOMEN_URL', '/product-category/women/christmas-women/');
}
if (!defined('DAKABRAND_CHRISTMAS_MAN_URL')) {
    define('DAKABRAND_CHRISTMAS_MAN_URL', '/product-category/man/christmas-man/');
}
