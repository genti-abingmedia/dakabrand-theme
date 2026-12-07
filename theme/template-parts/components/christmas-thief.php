<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<svg class="christmas-thief__sprite" aria-hidden="true" viewBox="0 0 48 64">
    <defs>
        <radialGradient id="grumble-skin" cx="40%" cy="35%" r="70%"><stop offset="0" stop-color="#a9d65e"/><stop offset=".7" stop-color="#7fb03c"/><stop offset="1" stop-color="#5a8a28"/></radialGradient>
        <radialGradient id="grumble-coat" cx="40%" cy="30%" r="75%"><stop offset="0" stop-color="#3c7550"/><stop offset="1" stop-color="#1f4630"/></radialGradient>
        <linearGradient id="grumble-hat" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#de4a4f"/><stop offset="1" stop-color="#a5202d"/></linearGradient>
    </defs>

    <!-- Stolen presents, slung over his back once grabbed -->
    <g class="christmas-thief__loot">
        <rect x="0.5" y="25" width="14" height="13" rx="1" fill="#e7c56b"/>
        <path d="M7.5 25v13M.5 31h14" stroke="#9e1f2b" stroke-width="2"/>
        <rect x="2.5" y="15" width="11" height="11" rx="1" fill="#d33a3f"/>
        <path d="M8 15v11M2.5 20.5h11" stroke="#f2d88f" stroke-width="1.8"/>
        <path d="M8 15c-2-3-5-3-4.5-1S7 15 8 15Zm0 0c2-3 5-3 4.5-1S9 15 8 15Z" fill="#f2d88f"/>
        <path d="M1 27.5l13 0" stroke="#000" stroke-opacity=".12" stroke-width="1"/>
    </g>

    <!-- Legs: striped socks and curled pointy shoes with tiny bells -->
    <g class="christmas-thief__leg christmas-thief__leg--back">
        <path d="M21 46.5l-2.5 8" stroke="#163322" stroke-width="4" stroke-linecap="round"/>
        <path d="M18.6 54.2l-.6 2.6" stroke="#f6efe0" stroke-width="3.4"/>
        <path d="M18.4 55.5l-.3 1.2" stroke="#c22a3b" stroke-width="3.4"/>
        <path d="M13.5 58.2h6.8c2 0 3.2-.8 4.2-2.6.4 2-.8 4.4-3.4 4.8h-7.6Z" fill="#3b2a1c"/>
        <circle cx="24.6" cy="55.3" r="1.1" fill="#e7c56b"/>
    </g>
    <g class="christmas-thief__leg christmas-thief__leg--front">
        <path d="M26.5 46.5l3 8" stroke="#1b3a26" stroke-width="4" stroke-linecap="round"/>
        <path d="M29.4 54.2l.7 2.6" stroke="#f6efe0" stroke-width="3.4"/>
        <path d="M29.7 55.5l.3 1.2" stroke="#c22a3b" stroke-width="3.4"/>
        <path d="M26 58.2h6.8c2 0 3.2-.8 4.2-2.6.4 2-.8 4.4-3.4 4.8H26Z" fill="#4a3424"/>
        <circle cx="37.1" cy="55.3" r="1.1" fill="#f2d88f"/>
    </g>

    <!-- Back arm -->
    <g class="christmas-thief__arm christmas-thief__arm--back">
        <path d="M19 34.5c-3 1.5-5.5 3.5-7 6" stroke="#1f4630" stroke-width="4" fill="none" stroke-linecap="round"/>
        <circle cx="11.6" cy="41" r="2.6" fill="#9e1f2b"/>
        <path d="M10 39.5l3 3" stroke="#f6efe0" stroke-width="1"/>
    </g>

    <!-- Hunched knitted coat with belt -->
    <ellipse cx="24" cy="39.5" rx="10.2" ry="10.6" fill="url(#grumble-coat)"/>
    <path d="M15.5 37c5 1.6 11.5 1.6 17 0M15 42c5.5 1.6 12 1.6 18 0" stroke="#4d8a62" stroke-width=".8" fill="none" stroke-dasharray="1.2 1.2"/>
    <path d="M14.4 44.2c6 2.2 13 2.2 19.2 0l-.5 2.4c-6 2-12.4 2-18.2 0Z" fill="#4a3424"/>
    <rect x="22" y="44.4" width="4" height="3" rx=".6" fill="none" stroke="#e7c56b" stroke-width="1"/>
    <circle cx="30.5" cy="38" r=".9" fill="#e7c56b"/><circle cx="31" cy="41.5" r=".9" fill="#e7c56b"/>

    <!-- Scarf with fluttering, fringed tail -->
    <path d="M15.8 30.6c5.4 3 11 3 16.4 0l1.1 4c-6.2 3-12.4 3-18.6 0Z" fill="#c22a3b"/>
    <path d="M18.5 32.2v3M22 33v3M25.5 33v3M29 32.4v3" stroke="#f6efe0" stroke-width="1.1"/>
    <path class="christmas-thief__scarf" d="M17 33c-4 .5-7 2.5-9.5 5.5l2.6 1.8c2-2.4 4.6-4 7.6-4.5Z" fill="#a5202d"/>
    <path d="M7.5 38.5l-1.4 1.2M8.6 39.3l-1.2 1.4M9.8 40.1l-1 1.5" stroke="#f6efe0" stroke-width=".9" stroke-linecap="round"/>

    <!-- Long drooping ear with a tuft -->
    <path d="M20.5 20.5C16 19.5 10 21 6 25c4.5.4 9.6 0 14.6-1.4Z" fill="#6f9f34"/>
    <path d="M19.5 21.4c-3.4-.4-7.4.6-10.6 2.8 3.4 0 7-.4 10.4-1.2Z" fill="#d68aa0" opacity=".6"/>
    <path d="M6 25l-1.6-.6M6.2 25.4l-1.2.8" stroke="#3b2a1c" stroke-width=".7" stroke-linecap="round"/>

    <!-- Head -->
    <circle cx="28" cy="21" r="10" fill="url(#grumble-skin)"/>
    <path d="M20 24c1.6 4.6 5.6 7.4 10.4 7.2" stroke="#4f7d24" stroke-width=".8" fill="none" opacity=".6"/>
    <circle cx="33.5" cy="24.5" r="2.4" fill="#e06d7a" opacity=".35"/>
    <g fill="#4f7d24" opacity=".75"><circle cx="31.6" cy="23.6" r=".55"/><circle cx="33.2" cy="25.8" r=".5"/><circle cx="34.8" cy="23.4" r=".5"/><circle cx="23.6" cy="23" r=".5"/></g>

    <!-- Sly half-lidded eye and bushy brow -->
    <ellipse cx="31.4" cy="18.8" rx="2.9" ry="2.1" fill="#fdf8e6"/>
    <circle cx="32.6" cy="19.2" r="1.35" fill="#2d1f14"/>
    <circle cx="33" cy="18.7" r=".45" fill="#fff"/>
    <path d="M28.4 17.6c1.8-1.2 4.4-1.2 6 .1l-.2 1c-1.8-.8-3.8-.8-5.8 0Z" fill="#7fb03c"/>
    <path d="M27.4 15.6c2.2-.8 5-.6 7.4.8l-.6 1.1c-2.2-.9-4.4-1.2-6.6-.8Z" fill="#3b2a1c"/>

    <!-- Long knobbly nose with a wart -->
    <path d="M35.5 20.5c3.2-.4 5.8.6 6.2 2.6.3 1.8-1.8 2.8-4.4 2.4-1.6-.2-2.6-1.2-2.8-2.4Z" fill="#8cbf46"/>
    <ellipse cx="38.6" cy="21.6" rx="1.4" ry=".7" fill="#c3e68a" opacity=".8"/>
    <circle cx="40.2" cy="24" r=".6" fill="#5a8a28"/>

    <!-- Toothy smirk -->
    <path d="M29.8 27.3c2 1.3 4.6 1.2 6.6-.7" stroke="#2f4a16" stroke-width="1.2" fill="none" stroke-linecap="round"/>
    <path d="M33 27.9l.7 1.5.8-1.6Z" fill="#fdf8e6"/>

    <!-- Knitted beanie: ribbed cuff, stripes, droopy tip and pompom -->
    <path d="M18 17.4c.6-7.6 8.6-11.8 16.6-7.8l1.4 5c-6-2-12.4-1.2-18 2.8Z" fill="url(#grumble-hat)"/>
    <path d="M21 12.4c4-2.4 8.4-2.8 12.4-1.6M19.6 14.8c4.6-2.8 9.8-3.4 15-2" stroke="#f6efe0" stroke-width="1.3" fill="none"/>
    <path d="M19.4 11.6c-3.8-2.4-8.2-2.6-11.6-.4 1 1.2 2.4 1.6 3.8 1.2 2.4-.6 4.6-.4 7 .8Z" fill="#a5202d"/>
    <path d="M14 10.4l1 1.8M11 10.6l.8 1.6" stroke="#f6efe0" stroke-width="1"/>
    <path d="M16.8 16.2c6-4.2 13-5.2 19.6-3.4l.6 2.6c-6.6-1.6-13.4-.8-19.4 3.2Z" fill="#f6efe0"/>
    <path d="M19.4 16.2l.6 1.2M22.4 14.7l.5 1.3M25.6 13.8l.4 1.3M28.8 13.4l.3 1.3M32 13.4l.2 1.3M35 13.8l.1 1.3" stroke="#d9cfb8" stroke-width=".7"/>
    <circle cx="7" cy="12.4" r="3.2" fill="#e7c56b"/>
    <circle cx="6" cy="11.4" r="1.1" fill="#f6e2a4"/>
    <path d="M5 14.2l.8-.6M8.6 14.6l-.4-.8M9.6 12l-.8.2" stroke="#c9a54c" stroke-width=".6"/>

    <!-- Front arm, mitten reaching for the loot -->
    <g class="christmas-thief__arm christmas-thief__arm--front">
        <path d="M30 35c3 .2 5.6-1.2 7.6-3.4" stroke="#2c5a3a" stroke-width="4" fill="none" stroke-linecap="round"/>
        <path d="M36.2 31.2l2.6-.4" stroke="#f6efe0" stroke-width="2.2" stroke-linecap="round"/>
        <ellipse cx="40.2" cy="30.2" rx="2.7" ry="2.3" fill="#c22a3b"/>
        <ellipse cx="41.6" cy="28.4" rx="1" ry="1.3" fill="#c22a3b"/>
    </g>
</svg>
