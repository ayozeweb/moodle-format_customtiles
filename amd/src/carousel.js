// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Scroll-snap carousel of course sections: buttons, position dots and keyboard support.
 * Without JavaScript the track still scrolls natively and the controls stay hidden.
 *
 * @module     format_customtiles/carousel
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/**
 * Set up one carousel.
 *
 * @param {HTMLElement} root carousel element
 */
const setup = (root) => {
    if (root.dataset.fctReady) {
        return;
    }
    root.dataset.fctReady = '1';
    const track = root.querySelector('[data-region="track"]');
    const nav = root.querySelector('[data-region="nav"]');
    const dots = root.querySelector('[data-region="dots"]');
    const slides = Array.from(track.children);
    const prev = root.querySelector('[data-action="prev"]');
    const next = root.querySelector('[data-action="next"]');
    if (slides.length < 2) {
        return;
    }
    nav.hidden = false;

    const dotButtons = slides.map((slide, index) => {
        const item = document.createElement('li');
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'fct-carousel__dot';
        button.setAttribute('aria-label', slide.getAttribute('aria-label'));
        button.addEventListener('click', () => goTo(index));
        item.appendChild(button);
        dots.appendChild(item);
        return button;
    });

    const current = () => {
        const left = track.scrollLeft;
        let best = 0;
        let distance = Infinity;
        slides.forEach((slide, index) => {
            const d = Math.abs(slide.offsetLeft - track.offsetLeft - left);
            if (d < distance) {
                distance = d;
                best = index;
            }
        });
        return best;
    };

    // Index a button, dot or key just asked for; scroll events are ignored until the track gets there,
    // so the controls show the destination at once instead of flickering during the smooth scroll.
    let pending = null;
    let pendingTimer = 0;

    const setActive = (index) => {
        dotButtons.forEach((button, i) => {
            if (i === index) {
                button.setAttribute('aria-current', 'true');
            } else {
                button.removeAttribute('aria-current');
            }
        });
        prev.disabled = index === 0;
        next.disabled = index === slides.length - 1;
    };

    const goTo = (index) => {
        const target = Math.max(0, Math.min(slides.length - 1, index));
        pending = target;
        window.clearTimeout(pendingTimer);
        pendingTimer = window.setTimeout(() => {
            pending = null;
            setActive(current());
        }, 1000);
        setActive(target);
        track.scrollTo({
            left: slides[target].offsetLeft - track.offsetLeft,
            behavior: reducedMotion() ? 'auto' : 'smooth',
        });
    };

    let frame = 0;
    const update = () => {
        frame = 0;
        const index = current();
        if (pending !== null) {
            if (index !== pending) {
                return;
            }
            pending = null;
            window.clearTimeout(pendingTimer);
        }
        setActive(index);
    };

    const position = () => (pending !== null ? pending : current());

    track.addEventListener('scroll', () => {
        if (!frame) {
            frame = window.requestAnimationFrame(update);
        }
    }, {passive: true});
    prev.addEventListener('click', () => goTo(position() - 1));
    next.addEventListener('click', () => goTo(position() + 1));
    track.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
            const rtl = document.dir === 'rtl';
            const forward = (e.key === 'ArrowRight') !== rtl;
            goTo(position() + (forward ? 1 : -1));
            e.preventDefault();
        }
    });
    // Open where the student is. A track that is not on screen (the other layout of the course) has no width.
    const start = slides.findIndex((slide) => root.dataset.start && slide.dataset.sectionId === root.dataset.start);
    if (start > 0 && track.clientWidth > 0) {
        track.scrollTo({left: slides[start].offsetLeft - track.offsetLeft, behavior: 'instant'});
    }
    update();
};

/**
 * Initialise every carousel on the page.
 */
export const init = () => {
    document.querySelectorAll('[data-region="fct-carousel"]').forEach(setup);
};
