(function () {
    'use strict';
    var snow = document.querySelector('[data-christmas-snow]');
    function syncSnow() {
        if (snow) snow.toggleAttribute('data-paused', document.hidden);
    }
    document.addEventListener('visibilitychange', syncSnow);
    syncSnow();

    // Grumble sneaks up on a tree's presents, grabs them, then vanishes the way he came.
    var scene = document.querySelector('[data-christmas-heist]');
    if (!scene || !window.matchMedia) return;
    var thief = scene.querySelector('[data-christmas-thief]');
    var corners = scene.querySelectorAll('[data-christmas-corner]');
    if (!thief || !corners.length) return;
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    var overlays = 'dialog[open], .offcanvas.show, .offcanvas.showing, .offcanvas.hiding, .modal.show, .catalog-filters.is-open, .product-lightbox:not([hidden]), .site-search[open]';
    var ROUTES = {
        walk: { approach: 6500, flee: 260 },
        climb: { approach: 4500, flee: 220 }
    };
    var GRAB_MS = 700;
    var RESTOCK_MS = 6000;
    var nextTimer, stepTimer;
    var restockTimers = [];
    var corner = corners[0];
    var route = 'walk';
    var returnFocus;

    function randomDelay(minimum, maximum) {
        return minimum + Math.floor(Math.random() * (maximum - minimum));
    }

    function state() {
        return scene.getAttribute('data-state');
    }

    function setState(value) {
        scene.setAttribute('data-state', value);
    }

    function robbed(target, value) {
        if (value) target.setAttribute('data-robbed', '');
        else target.removeAttribute('data-robbed');
    }

    function clearRestocks() {
        restockTimers.forEach(clearTimeout);
        restockTimers = [];
    }

    function restockAll() {
        clearRestocks();
        Array.prototype.forEach.call(corners, function (target) { robbed(target, false); });
    }

    // Pick a corner that still has presents, then walk in from its edge or climb up from below.
    function chooseRaid() {
        var stocked = Array.prototype.filter.call(corners, function (target) {
            return !target.hasAttribute('data-robbed');
        });
        if (!stocked.length) return false;
        corner = stocked[Math.floor(Math.random() * stocked.length)];
        route = Math.random() < 0.5 ? 'walk' : 'climb';
        if (thief.parentNode !== corner) corner.appendChild(thief);
        scene.setAttribute('data-route', route);
        return true;
    }

    function blocked() {
        var focused = document.activeElement;
        return document.hidden || reduced.matches || document.querySelector(overlays) ||
            (focused && focused.matches('input, textarea, select, [contenteditable="true"]'));
    }

    function schedule(initial) {
        clearTimeout(nextTimer);
        if (!document.hidden && !reduced.matches) {
            nextTimer = setTimeout(sneak, initial ? randomDelay(3000, 7000) : randomDelay(35000, 50000));
        }
    }

    function releaseFocus() {
        if (document.activeElement === thief && returnFocus && returnFocus.isConnected) {
            returnFocus.focus({ preventScroll: true });
        }
    }

    function hideThief() {
        releaseFocus();
        thief.inert = true;
        thief.hidden = true;
        setState('idle');
    }

    function finish() {
        var target = corner;
        hideThief();
        if (target.hasAttribute('data-robbed')) {
            restockTimers.push(setTimeout(function () { robbed(target, false); }, RESTOCK_MS));
        }
        schedule(false);
    }

    function flee() {
        clearTimeout(stepTimer);
        releaseFocus();
        thief.inert = true;
        setState('fleeing');
        stepTimer = setTimeout(finish, ROUTES[route].flee);
    }

    function grab() {
        robbed(corner, true);
        setState('grabbing');
        stepTimer = setTimeout(flee, GRAB_MS);
    }

    function sneak() {
        if (blocked() || !chooseRaid()) {
            schedule(false);
            return;
        }
        thief.hidden = false;
        thief.inert = true;
        setState('ready');
        // Let the start position paint before the slow walk transition begins.
        stepTimer = setTimeout(function () {
            if (blocked()) { abort(); return; }
            setState('sneaking');
            thief.inert = false;
            stepTimer = setTimeout(grab, ROUTES[route].approach);
        }, 40);
    }

    // Overlays, hidden tabs and motion changes end a heist with nothing taken.
    function abort() {
        clearTimeout(stepTimer);
        restockAll();
        hideThief();
        schedule(false);
    }

    // Catching him makes him drop the presents and run.
    function caught() {
        var current = state();
        if (current !== 'sneaking' && current !== 'grabbing') return;
        clearTimeout(stepTimer);
        robbed(corner, false);
        flee();
    }

    thief.inert = true;
    thief.addEventListener('focus', function (event) { returnFocus = event.relatedTarget; });
    thief.addEventListener('click', caught);
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') caught();
    });
    document.addEventListener('visibilitychange', abort);
    if (reduced.addEventListener) reduced.addEventListener('change', abort);
    else if (reduced.addListener) reduced.addListener(abort);
    window.addEventListener('pagehide', function () {
        clearTimeout(nextTimer);
        clearTimeout(stepTimer);
        clearRestocks();
        thief.hidden = true;
    });
    window.addEventListener('pageshow', function (event) { if (event.persisted) abort(); });

    if (window.MutationObserver) {
        var observer = new window.MutationObserver(function () {
            if (state() !== 'idle' && document.querySelector(overlays)) abort();
        });
        document.querySelectorAll('dialog, .offcanvas, .modal, .catalog-filters, .product-lightbox, .site-search').forEach(function (overlay) {
            observer.observe(overlay, { attributes: true, attributeFilter: ['class', 'open', 'hidden'] });
        });
    }
    schedule(true);
}());
