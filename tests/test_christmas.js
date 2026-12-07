const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

const source = fs.readFileSync('theme/assets/js/christmas.js', 'utf8');

function setup({ reducedMotion = false, scenePresent = true, randoms = [] } = {}) {
    let now = 0, id = 0, overlayObserver;
    const timers = new Map(), documentEvents = {}, windowEvents = {}, thiefEvents = {}, snowAttributes = {};
    const media = { matches: reducedMotion, addEventListener: (_, callback) => { media.change = callback; } };
    const thief = {
        hidden: true, inert: true,
        addEventListener: (name, callback) => { thiefEvents[name] = callback; }
    };
    function element(initial = {}) {
        const attrs = { ...initial };
        return {
            attrs,
            getAttribute: name => (name in attrs ? attrs[name] : null),
            setAttribute: (name, value) => { attrs[name] = value; },
            removeAttribute: name => { delete attrs[name]; },
            hasAttribute: name => name in attrs,
            appendChild: child => { child.parentNode = element.last = attrs.name; },
        };
    }
    const left = element({ name: 'left' }), right = element({ name: 'right' });
    thief.parentNode = 'left';
    const attributes = { 'data-state': 'idle' };
    const scene = {
        querySelector: () => thief,
        querySelectorAll: () => [left],
        getAttribute: name => (name in attributes ? attributes[name] : null),
        setAttribute: (name, value) => { attributes[name] = value; },
        removeAttribute: name => { delete attributes[name]; },
        hasAttribute: name => name in attributes
    };
    const document = {
        hidden: false, overlay: false, activeElement: { matches: () => false },
        querySelector: selector => selector === '[data-christmas-snow]'
            ? { toggleAttribute: (name, value) => { snowAttributes[name] = value; } }
            : selector === '[data-christmas-heist]' ? (scenePresent ? scene : null) : (document.overlay ? {} : null),
        querySelectorAll: () => [{}],
        addEventListener(name, callback) { (documentEvents[name] ||= []).push(callback); }
    };
    const window = { matchMedia: () => media,
        addEventListener: (name, callback) => { windowEvents[name] = callback; } };
    window.MutationObserver = function (callback) { overlayObserver = callback; this.observe = () => {}; };
    vm.runInNewContext(source, {
        document, window, Math: Object.assign(Object.create(Math), { random: () => (randoms.length ? randoms.shift() : 0) }),
        setTimeout: (callback, delay) => { timers.set(++id, { callback, at: now + delay }); return id; },
        clearTimeout: timer => timers.delete(timer),
    });
    function advance(ms) {
        const end = now + ms;
        for (;;) {
            const due = [...timers.entries()].filter(([, t]) => t.at <= end).sort((a, b) => a[1].at - b[1].at)[0];
            if (!due) break;
            timers.delete(due[0]);
            now = due[1].at;
            due[1].callback();
        }
        now = end;
    }
    return {
        advance, thief, document, media, attributes, snowAttributes, thiefEvents, documentEvents, windowEvents,
        left, right,
        state: () => attributes['data-state'],
        route: () => attributes['data-route'],
        robbed: (corner = left) => 'data-robbed' in corner.attrs,
        pending: () => timers.size,
        fire: name => (documentEvents[name] || []).forEach(callback => callback({ key: 'Escape' })),
        overlay: () => overlayObserver(),
    };
}

test('the full heist: sneak slowly, grab the presents, bolt, restock later', () => {
    const t = setup();
    t.advance(2999);
    assert.equal(t.thief.hidden, true);
    t.advance(1);
    assert.equal(t.thief.hidden, false);
    assert.equal(t.state(), 'ready');
    t.advance(40);
    assert.equal(t.state(), 'sneaking');
    assert.equal(t.thief.inert, false);
    t.advance(6499);
    assert.equal(t.state(), 'sneaking');
    assert.equal(t.robbed(), false);
    t.advance(1);
    assert.equal(t.state(), 'grabbing');
    assert.equal(t.robbed(), true);
    t.advance(700);
    assert.equal(t.state(), 'fleeing');
    assert.equal(t.thief.inert, true);
    t.advance(260);
    assert.equal(t.state(), 'idle');
    assert.equal(t.thief.hidden, true);
    assert.equal(t.robbed(), true);
    t.advance(6000);
    assert.equal(t.robbed(), false);
});

test('the next heist waits 35-50 seconds after the last', () => {
    const t = setup();
    t.advance(3000 + 40 + 6500 + 700 + 260);
    assert.equal(t.state(), 'idle');
    t.advance(34999);
    assert.equal(t.thief.hidden, true);
    t.advance(1);
    assert.equal(t.thief.hidden, false);
});

test('catching him while sneaking sends him off empty-handed', () => {
    const t = setup();
    t.advance(3000 + 40 + 1000);
    t.thiefEvents.click();
    assert.equal(t.state(), 'fleeing');
    assert.equal(t.robbed(), false);
    t.advance(260);
    assert.equal(t.thief.hidden, true);
    assert.equal(t.robbed(), false);
});

test('catching him mid-grab makes him drop the presents', () => {
    const t = setup();
    t.advance(3000 + 40 + 6500 + 100);
    assert.equal(t.robbed(), true);
    t.fire('keydown');
    assert.equal(t.state(), 'fleeing');
    assert.equal(t.robbed(), false);
});

test('clicks while idle do nothing', () => {
    const t = setup();
    t.thiefEvents.click();
    assert.equal(t.state(), 'idle');
});

test('an overlay opening mid-heist aborts it and restores the presents', () => {
    const t = setup();
    t.advance(3000 + 40 + 6500 + 100);
    t.document.overlay = true;
    t.overlay();
    assert.equal(t.state(), 'idle');
    assert.equal(t.thief.hidden, true);
    assert.equal(t.robbed(), false);
});

test('blocked heists are skipped and rescheduled', () => {
    const t = setup();
    t.document.overlay = true;
    t.advance(3000);
    assert.equal(t.thief.hidden, true);
    t.document.overlay = false;
    t.advance(35000);
    assert.equal(t.thief.hidden, false);
});

test('hidden tabs stop the heist and pause snow; visible tabs reschedule', () => {
    const t = setup();
    t.advance(3000 + 40);
    t.document.hidden = true;
    t.fire('visibilitychange');
    assert.equal(t.thief.hidden, true);
    assert.equal(t.snowAttributes['data-paused'], true);
    assert.equal(t.pending(), 0);
    t.document.hidden = false;
    t.fire('visibilitychange');
    assert.equal(t.snowAttributes['data-paused'], false);
    assert.equal(t.pending(), 1);
});

test('reduced motion never starts a heist', () => {
    const t = setup({ reducedMotion: true });
    t.advance(120000);
    assert.equal(t.thief.hidden, true);
    assert.equal(t.pending(), 0);
});

test('switching to reduced motion mid-heist stops it', () => {
    const t = setup();
    t.advance(3000 + 40);
    t.media.matches = true;
    t.media.change();
    assert.equal(t.thief.hidden, true);
    assert.equal(t.pending(), 0);
});

test('pages without the scene still sync snow', () => {
    const t = setup({ scenePresent: false });
    assert.equal(t.snowAttributes['data-paused'], false);
    assert.equal(t.pending(), 0);
});

test('climbing raids come up from below faster and drop away even faster', () => {
    // random: initial delay, corner, route (climb)
    const t = setup({ randoms: [0, 0, 0.9] });
    t.advance(3000 + 40);
    assert.equal(t.route(), 'climb');
    assert.equal(t.state(), 'sneaking');
    t.advance(4499);
    assert.equal(t.robbed(), false);
    t.advance(1);
    assert.equal(t.robbed(), true);
    t.advance(700);
    assert.equal(t.state(), 'fleeing');
    t.advance(219);
    assert.equal(t.thief.hidden, false);
    t.advance(1);
    assert.equal(t.thief.hidden, true);
});

test('walking raids come in from the left edge', () => {
    const t = setup({ randoms: [0, 0, 0.1] });
    t.advance(3000 + 40);
    assert.equal(t.route(), 'walk');
    assert.equal(t.thief.parentNode, 'left');
});

test('no raid starts while the presents are already gone', () => {
    const t = setup();
    t.left.attrs['data-robbed'] = '';
    t.advance(3000 + 40);
    assert.equal(t.thief.hidden, true);
    assert.equal(t.pending(), 1);
});
