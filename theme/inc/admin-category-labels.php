<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Map each product subcategory ID to its top-level category name, e.g. "Man".
 *
 * @return array<int, string>
 */
function staticbridge_admin_category_departments(): array
{
    $terms = get_terms(array('taxonomy' => 'product_cat', 'hide_empty' => false));
    if (is_wp_error($terms)) {
        return array();
    }

    $by_id = array_column($terms, null, 'term_id');
    $departments = array();
    foreach ($terms as $term) {
        $root = $term;
        $seen = array();
        while ($root->parent && isset($by_id[$root->parent]) && !isset($seen[$root->term_id])) {
            $seen[$root->term_id] = true;
            $root = $by_id[$root->parent];
        }
        if ($root->term_id !== $term->term_id) {
            $departments[$term->term_id] = mb_convert_case(html_entity_decode($root->name, ENT_QUOTES, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
        }
    }

    return $departments;
}

/**
 * Show the department after same-named categories: "Bags (Man)".
 *
 * WordPress does not tell its label filter which category it prints, so the
 * checkbox ID is matched in the browser. Stored names are never changed.
 */
function staticbridge_admin_category_labels(): void
{
    $screen = get_current_screen();
    if (!$screen || 'product' !== $screen->post_type || !in_array($screen->base, array('post', 'edit'), true)) {
        return;
    }
    ?>
    <script>
    (function () {
        var departments = <?php echo wp_json_encode((object) staticbridge_admin_category_departments(), JSON_HEX_TAG | JSON_HEX_AMP); ?>;
        function label(root) {
            root.querySelectorAll('.product_cat-checklist input[type="checkbox"], #product_catchecklist input[type="checkbox"], #product_catchecklist-pop input[type="checkbox"]').forEach(function (input) {
                var department = departments[input.value];
                var target = input.closest('label');
                if (!department || !target || target.querySelector('.dakabrand-category-department')) return;
                var suffix = document.createElement('span');
                suffix.className = 'dakabrand-category-department';
                suffix.textContent = ' (' + department + ')';
                target.appendChild(suffix);
            });
        }
        label(document);
        // WordPress reorders and adds rows when a category is created here.
        var box = document.getElementById('product_catdiv');
        if (box) new MutationObserver(function () { label(document); }).observe(box, { childList: true, subtree: true });
    })();
    </script>
    <?php
}
add_action('admin_footer', 'staticbridge_admin_category_labels');
