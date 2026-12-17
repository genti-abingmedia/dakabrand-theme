<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Return the storefront label for a product attribute.
 *
 * The imported shoe-size taxonomy is named "Atlete". Keep its stored name
 * intact while presenting the customer-facing label in the active language.
 */
function staticbridge_product_attribute_label(string $attribute_name): string
{
    $label = (string) wc_attribute_label($attribute_name);
    $taxonomy_name = preg_replace('/^(?:attribute_|pa_)/', '', $attribute_name);
    $is_shoe_size = 'atlete' === sanitize_title($label)
        || 'atlete' === sanitize_title((string) $taxonomy_name);

    if (!$is_shoe_size) {
        return $label;
    }

    return 'sq_AL' === staticbridge_requested_locale()
        ? __('Numri', 'dakabrand')
        : __('Size', 'dakabrand');
}

/**
 * Return a sort key that orders size choices from smallest to largest.
 *
 * Letter sizes (XXS…XXXL, 2XL…5XL) come before numeric sizes (shoe sizes,
 * waist sizes). Values that are not sizes keep their original order.
 */
function staticbridge_size_sort_key(string $label): ?array
{
    $normalized = strtoupper(trim(preg_replace('/\s+/', '', $label)));
    $letters = array(
        'XXXS' => 0, '3XS' => 0, 'XXS' => 1, '2XS' => 1, 'XS' => 2, 'S' => 3,
        'M' => 4, 'L' => 5, 'XL' => 6, 'XXL' => 7, '2XL' => 7,
        'XXXL' => 8, '3XL' => 8, 'XXXXL' => 9, '4XL' => 9, 'XXXXXL' => 10, '5XL' => 10,
    );
    if (isset($letters[$normalized])) {
        return array(0, (float) $letters[$normalized]);
    }
    if (preg_match('/^\d+(?:[.,]\d+)?/', $normalized, $match)) {
        return array(1, (float) str_replace(',', '.', $match[0]));
    }
    return null;
}

/**
 * Order variation choices from the smallest size to the largest when every
 * choice is a recognised size; otherwise keep WooCommerce's order.
 */
function staticbridge_sort_size_choices(array $choices): array
{
    $keys = array();
    foreach ($choices as $index => $choice) {
        $key = staticbridge_size_sort_key((string) $choice['label']);
        if (null === $key) {
            return $choices;
        }
        $keys[$index] = $key;
    }
    uksort($choices, static function ($a, $b) use ($keys) {
        return ($keys[$a] <=> $keys[$b]) ?: ($a <=> $b);
    });
    return array_values($choices);
}

/**
 * Return the public, static-safe product data consumed by frontend JavaScript.
 */
function staticbridge_product_data(WC_Product $product): array
{
    $variations = array();
    $options = array();
    // The product and drawer are rendered from this payload rather than a
    // WooCommerce cart session. Apply the same rule price used by the shop so
    // an item added from either surface carries its discounted unit price.
    $effective_price = staticbridge_discount_rule_price($product);
    $plain_price = static function ($amount): string {
        return html_entity_decode(wp_strip_all_tags(wc_price($amount)), ENT_QUOTES, get_bloginfo('charset'));
    };
    $minimum_price = $plain_price($product->is_type('variable') ? $product->get_variation_price('min', true) : $product->get_price());
    $maximum_price = $product->is_type('variable') ? $plain_price($product->get_variation_price('max', true)) : $minimum_price;
    $price_text = $minimum_price === $maximum_price ? $minimum_price : $minimum_price . ' – ' . $maximum_price;

    $stock_quantity = $product->managing_stock() ? $product->get_stock_quantity() : null;

    if ($product->is_type('variable')) {
        foreach ($product->get_variation_attributes() as $attribute_name => $values) {
            $choices = array();
            foreach ($values as $value) {
                $label = (string) $value;
                if (taxonomy_exists($attribute_name)) {
                    $term = get_term_by('slug', $value, $attribute_name);
                    if ($term instanceof WP_Term) {
                        $label = $term->name;
                    }
                }
                $choices[] = array('value' => (string) $value, 'label' => $label);
            }
            $options[] = array(
                'key'     => wc_variation_attribute_name($attribute_name),
                'label'   => staticbridge_product_attribute_label($attribute_name),
                'choices' => staticbridge_sort_size_choices($choices),
            );
        }

        foreach ($product->get_children() as $variation_id) {
            $variation = wc_get_product($variation_id);

            if (!$variation instanceof WC_Product_Variation) {
                continue;
            }

            $variation_effective_price = staticbridge_discount_rule_price($variation);
            $variation_regular_price = $variation->get_regular_price();

            $variations[] = array(
                'variation_id' => $variation->get_id(),
                'attributes'   => $variation->get_variation_attributes(),
                'price'        => $variation_effective_price,
                'regular_price'=> $variation_regular_price,
                'sale_price'   => (float) $variation_effective_price < (float) $variation_regular_price ? $variation_effective_price : $variation->get_sale_price(),
                'price_html'   => wp_kses_post($variation->get_price_html()),
                'stock_status' => $variation->get_stock_status(),
                'stock_quantity' => $variation->managing_stock() ? $variation->get_stock_quantity() : null,
                'purchasable'  => $variation->is_purchasable(),
            );
        }
    }

    return array(
        'product_id'   => $product->get_id(),
        'name'         => $product->get_name(),
        'permalink'    => get_permalink($product->get_id()),
        'image'        => wp_get_attachment_url($product->get_image_id()) ?: wc_placeholder_img_src(),
        'category'     => wp_strip_all_tags(wc_get_product_category_list($product->get_id(), ', ')),
        'price_text'   => $price_text,
        'currency'     => get_woocommerce_currency(),
        'slug'         => $product->get_slug(),
        'sku'          => $product->get_sku(),
        'type'         => $product->get_type(),
        'price'        => $effective_price,
        'regular_price'=> $product->get_regular_price(),
        'sale_price'   => (float) $effective_price < (float) $product->get_regular_price() ? $effective_price : $product->get_sale_price(),
        'stock_status' => $product->get_stock_status(),
        'stock_quantity' => $stock_quantity,
        'purchasable'  => $product->is_purchasable(),
        'options'      => $options,
        'variations'   => $variations,
    );
}
