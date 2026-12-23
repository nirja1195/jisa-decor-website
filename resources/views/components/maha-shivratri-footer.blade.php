{{-- Reusable JISA DECOR Maha Shivratri Himalayan Footer Scene --}}
<div class="msv-footer-scene" aria-hidden="true">
    <svg class="msv-scene-svg" viewBox="0 0 1440 265" preserveAspectRatio="xMidYMax slice" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="msvNightGrad" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#FFF8F1" stop-opacity="0"/>
                <stop offset="22%" stop-color="#1E293B" stop-opacity="0.82"/>
                <stop offset="65%" stop-color="#141F36" stop-opacity="0.96"/>
                <stop offset="100%" stop-color="#0F172A" stop-opacity="1"/>
            </linearGradient>
            <radialGradient id="msvDivineAura" cx="50%" cy="58%" r="36%">
                <stop offset="0%" stop-color="#FDE047" stop-opacity="0.45"/>
                <stop offset="35%" stop-color="#60A5FA" stop-opacity="0.32"/>
                <stop offset="70%" stop-color="#8B5CF6" stop-opacity="0.16"/>
                <stop offset="100%" stop-color="#0F172A" stop-opacity="0"/>
            </radialGradient>
            <linearGradient id="msvMountainBack" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#334155"/>
                <stop offset="100%" stop-color="#0F172A"/>
            </linearGradient>
            <linearGradient id="msvMountainFront" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#1E293B"/>
                <stop offset="100%" stop-color="#090D16"/>
            </linearGradient>
            <linearGradient id="msvRiverGrad" x1="0" y1="0" x2="1" y2="0">
                <stop offset="0%" stop-color="#1D4ED8" stop-opacity="0.45"/>
                <stop offset="50%" stop-color="#60A5FA" stop-opacity="0.85"/>
                <stop offset="100%" stop-color="#1D4ED8" stop-opacity="0.45"/>
            </linearGradient>
            <linearGradient id="msvTrishulGold" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#FEF08A"/>
                <stop offset="55%" stop-color="#F59E0B"/>
                <stop offset="100%" stop-color="#B45309"/>
            </linearGradient>
        </defs>

        {{-- Deep Midnight Blue Sky fading softly from Cream Header --}}
        <rect x="0" y="0" width="1440" height="265" fill="url(#msvNightGrad)"/>

        {{-- Divine Rays, Crescent Moon & Starlight --}}
        <g class="msv-layer-aura">
            <rect x="0" y="0" width="1440" height="265" fill="url(#msvDivineAura)"/>
            {{-- Subtle glowing moon on left sky --}}
            <g class="msv-moon-glow" transform="translate(260, 68)">
                <circle cx="0" cy="0" r="34" fill="#FEF9C3" opacity="0.14"/>
                <circle cx="0" cy="0" r="20" fill="#FEF08A" opacity="0.28"/>
                <path d="M-4 -14 A14 14 0 1 0 12 6 A11 11 0 1 1 -4 -14 Z" fill="#FEF9C3"/>
            </g>
            {{-- Gentle Celestial Stars --}}
            <g class="msv-layer-particles" fill="#FEF9C3">
                <circle class="msv-star-twinkle-1" cx="150" cy="58" r="1.8"/>
                <circle class="msv-star-twinkle-2" cx="420" cy="44" r="2.2"/>
                <circle class="msv-star-twinkle-1" cx="560" cy="70" r="1.6"/>
                <circle class="msv-star-twinkle-2" cx="930" cy="50" r="2"/>
                <circle class="msv-star-twinkle-1" cx="1110" cy="64" r="1.7"/>
                <circle class="msv-star-twinkle-2" cx="1295" cy="48" r="2.1"/>
            </g>
        </g>

        {{-- Himalayan Snow-Capped Mountains & Gentle Mist --}}
        <g class="msv-layer-mountains">
            <path d="M0 240 L125 142 L255 215 L395 128 L545 218 L690 154 L835 216 L995 132 L1145 208 L1295 140 L1440 228 L1440 265 L0 265 Z" fill="url(#msvMountainBack)" opacity="0.88"/>
            {{-- Snow Ridges --}}
            <path d="M125 142 L152 170 L126 164 L102 172 Z" fill="#E2E8F0" opacity="0.48"/>
            <path d="M395 128 L428 162 L396 156 L365 164 Z" fill="#E2E8F0" opacity="0.54"/>
            <path d="M995 132 L1026 164 L992 158 L964 166 Z" fill="#E2E8F0" opacity="0.52"/>
            <path d="M1295 140 L1324 168 L1292 162 L1266 170 Z" fill="#E2E8F0" opacity="0.45"/>
            <path d="M0 245 L180 185 L340 232 L515 178 L715 236 L915 184 L1115 234 L1285 180 L1440 238 L1440 265 L0 265 Z" fill="url(#msvMountainFront)" opacity="0.94"/>
            {{-- Drifting Himalayan Mist --}}
            <ellipse class="msv-mist-drift-1" cx="380" cy="212" rx="220" ry="18" fill="#CBD5E1" opacity="0.16"/>
            <ellipse class="msv-mist-drift-2" cx="1060" cy="208" rx="240" ry="18" fill="#CBD5E1" opacity="0.16"/>
        </g>

        {{-- Ornate Golden Trishul & Damaru Decorative Side Element --}}
        <g class="msv-layer-trishul" transform="translate(215, 198)">
            <rect x="-2.2" y="-76" width="4.4" height="104" rx="2" fill="url(#msvTrishulGold)"/>
            <path d="M-2 -74 L0 -96 L2 -74 Z" fill="#FEF08A"/>
            <path d="M0 -62 C-18 -64 -20 -82 -14 -92 C-12 -80 -10 -70 0 -68 C10 -70 12 -80 14 -92 C20 -82 18 -64 0 -62 Z" fill="url(#msvTrishulGold)"/>
            {{-- Damaru Drum --}}
            <path d="M-12 -48 L12 -34 L-12 -34 L12 -48 Z" fill="#D97706" stroke="#FEF08A" stroke-width="1"/>
        </g>

        {{-- Gentle Flowing River (Ganga) Shimmer at Foothills --}}
        <g class="msv-layer-river">
            <path d="M0 242 Q360 228 720 242 T1440 242 L1440 265 L0 265 Z" fill="#0B1324" opacity="0.92"/>
            <path class="msv-river-flow-1" d="M0 247 Q180 239 360 247 T720 247 T1080 247 T1440 247" fill="none" stroke="url(#msvRiverGrad)" stroke-width="2.6" stroke-dasharray="36 18"/>
            <path class="msv-river-flow-2" d="M0 256 Q220 250 440 256 T880 256 T1320 256" fill="none" stroke="#93C5FD" stroke-width="1.6" stroke-dasharray="28 24" opacity="0.58"/>
        </g>

        {{-- Floating White & Saffron Devotional Petals --}}
        <g class="msv-layer-petals">
            <ellipse class="vp-petal-fall-1" cx="340" cy="48" rx="6" ry="3.2" fill="#FFFDF7" transform="rotate(20 340 48)"/>
            <ellipse class="vp-petal-fall-2" cx="535" cy="36" rx="5.5" ry="3" fill="#F59E0B" transform="rotate(-18 535 36)"/>
            <ellipse class="vp-petal-fall-1" cx="890" cy="38" rx="6" ry="3.2" fill="#FFFDF7" transform="rotate(15 890 38)"/>
            <ellipse class="vp-petal-fall-2" cx="1090" cy="52" rx="5.5" ry="3" fill="#FDE047" transform="rotate(-24 1090 52)"/>
        </g>
    </svg>

    {{-- DIGNIFIED MEDITATING LORD SHIVA FINE-ART VISUAL --}}
    <div class="msv-shiva-visual msv-layer-shiva">
        <div class="msv-shiva-aura-halo msv-layer-aura"></div>
        <div class="msv-shiva-photo-frame">
            <img
                src="{{ asset('assets/images/festivals/maha-shivratri-shiva.jpg') }}"
                alt="Meditating Lord Shiva in peaceful moonlit Himalayan stillness"
                class="msv-shiva-photo"
                loading="lazy"
            >
        </div>
    </div>
</div>
