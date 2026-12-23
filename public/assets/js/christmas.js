(function () {
    'use strict';

    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Christmas Preloader (Shows only briefly on first session entry)
    const preloader = document.getElementById('xmasPreloader');
    if (preloader) {
        const dismissPreloader = () => {
            preloader.classList.add('is-done');
            try {
                sessionStorage.setItem('jisa_xmas_loaded', '1');
            } catch (e) {}
        };

        let alreadyVisited = false;
        try {
            alreadyVisited = sessionStorage.getItem('jisa_xmas_loaded') === '1';
        } catch (e) {}

        if (alreadyVisited || reducedMotion) {
            preloader.classList.add('is-done');
        } else {
            if (document.readyState === 'complete') {
                setTimeout(dismissPreloader, 350);
            } else {
                window.addEventListener('load', function () {
                    setTimeout(dismissPreloader, 350);
                }, { once: true });
                // Safety cap so loader never delays user interaction
                setTimeout(dismissPreloader, 900);
            }
        }
    }

    if (reducedMotion) return;

    // 2. GPU-Optimized Global Snowfall (Bounded DOM node count)
    const snowLayer = document.getElementById('xmasSnowLayer');
    if (snowLayer) {
        const isSmallScreen = window.innerWidth < 768;
        const lowCore = navigator.hardwareConcurrency && navigator.hardwareConcurrency <= 2;
        const flakeCount = lowCore ? 12 : (isSmallScreen ? 14 : 26);
        const glyphs = ['\u2744', '\u2745', '\u2746', '\u2022'];

        const fragment = document.createDocumentFragment();
        for (let i = 0; i < flakeCount; i++) {
            const flake = document.createElement('span');
            flake.className = 'xmas-flake';
            flake.textContent = glyphs[i % glyphs.length];

            // Deterministic spread across viewport + subtle offset persistence
            const leftPct = ((i * 37) + 3) % 98;
            const sizePx = 7 + ((i * 5) % 9); // 7px..15px
            const durationSec = 9 + ((i * 3) % 8); // 9s..16s
            const delaySec = -1 * (((i * 2.3) % durationSec)); // pre-warmed across screen immediately
            const driftPx = ((i % 2 === 0 ? 1 : -1) * (16 + ((i * 7) % 24))) + 'px';
            const opacityVal = (0.45 + ((i % 5) * 0.1)).toFixed(2);

            flake.style.left = leftPct + '%';
            flake.style.fontSize = sizePx + 'px';
            flake.style.setProperty('--xmas-dur', durationSec + 's');
            flake.style.setProperty('--xmas-del', delaySec.toFixed(2) + 's');
            flake.style.setProperty('--xmas-drift', driftPx);
            flake.style.setProperty('--xmas-op', opacityVal);

            fragment.appendChild(flake);
        }

        snowLayer.appendChild(fragment);
    }
})();
