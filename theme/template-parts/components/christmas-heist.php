<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="christmas-heist" data-christmas-heist data-state="idle">
    <div class="christmas-heist__corner christmas-heist__corner--left" data-christmas-corner="left">
        <svg class="christmas-heist__tree" aria-hidden="true" viewBox="0 0 64 90">
            <path d="M32 10 14 38h8L8 60h10L2 82h60L46 60h10L42 38h8Z" fill="#1f6b3a"/>
            <path d="M32 10 23 24h18ZM20 40l-6 9M44 40l6 9M16 62l-8 12M48 62l8 12" stroke="#2f8a4d" stroke-width="2" fill="none" stroke-linecap="round"/>
            <path d="M18 50c10 4 20 4 30-2M12 72c14 5 28 5 42-2" stroke="#e7c56b" stroke-width="1.5" fill="none"/>
            <circle cx="24" cy="44" r="2.6" fill="#d33a3f"/><circle cx="41" cy="36" r="2.4" fill="#e7c56b"/>
            <circle cx="34" cy="58" r="2.6" fill="#e7c56b"/><circle cx="20" cy="70" r="2.8" fill="#d33a3f"/>
            <circle cx="46" cy="68" r="2.6" fill="#d33a3f"/><circle cx="31" cy="76" r="2.4" fill="#f6efe0"/>
            <rect x="28" y="82" width="8" height="8" fill="#6b4226"/>
            <path d="m32 1 2.4 5 5.4.6-4 3.7 1.1 5.3L32 13l-4.9 2.6 1.1-5.3-4-3.7 5.4-.6Z" fill="#f2d88f"/>
        </svg>
        <svg class="christmas-heist__presents" aria-hidden="true" viewBox="0 0 56 30">
            <rect x="1" y="10" width="20" height="19" rx="1.5" fill="#d33a3f"/><path d="M11 10v19M1 18h20" stroke="#e7c56b" stroke-width="3"/>
            <rect x="19" y="4" width="18" height="25" rx="1.5" fill="#e7c56b"/><path d="M28 4v25M19 14h18" stroke="#9e1f2b" stroke-width="3"/>
            <path d="M28 4c-3-4-8-4-7-1s5 2 7 1Zm0 0c3-4 8-4 7-1s-5 2-7 1Z" fill="#9e1f2b"/>
            <rect x="35" y="14" width="20" height="15" rx="1.5" fill="#f6efe0"/><path d="M45 14v15M35 21h20" stroke="#1f6b3a" stroke-width="3"/>
        </svg>
        <button class="christmas-thief" type="button" data-christmas-thief hidden aria-label="<?php esc_attr_e('Catch Grumble', 'dakabrand'); ?>">
            <?php get_template_part('template-parts/components/christmas-thief'); ?>
        </button>
    </div>
</div>
