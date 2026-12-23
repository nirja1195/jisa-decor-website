{{-- Reusable JISA DECOR Vasant Panchami Saraswati Puja Footer Scene --}}
<div class="vp-footer-scene" aria-hidden="true">
    <svg class="vp-scene-svg" viewBox="0 0 1440 225" preserveAspectRatio="xMidYMax slice" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="vpGlowBg" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#FFF8F1" stop-opacity="0"/>
                <stop offset="28%" stop-color="#FEF9C3" stop-opacity="0.58"/>
                <stop offset="75%" stop-color="#FDE68A" stop-opacity="0.82"/>
                <stop offset="100%" stop-color="#FCD34D" stop-opacity="0.9"/>
            </linearGradient>
            <radialGradient id="vpCenterAura" cx="50%" cy="62%" r="36%">
                <stop offset="0%" stop-color="#FEF08A" stop-opacity="0.95"/>
                <stop offset="45%" stop-color="#FDE047" stop-opacity="0.45"/>
                <stop offset="100%" stop-color="#FDE047" stop-opacity="0"/>
            </radialGradient>
            <linearGradient id="vpWoodGrad" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#D97706"/>
                <stop offset="50%" stop-color="#B45309"/>
                <stop offset="100%" stop-color="#78350F"/>
            </linearGradient>
            <linearGradient id="vpGoldGrad" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#FEF08A"/>
                <stop offset="50%" stop-color="#F59E0B"/>
                <stop offset="100%" stop-color="#B45309"/>
            </linearGradient>
            <linearGradient id="vpLotusGrad" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#FFFDF7"/>
                <stop offset="55%" stop-color="#FDE68A"/>
                <stop offset="100%" stop-color="#F59E0B"/>
            </linearGradient>
            <linearGradient id="vpBaseStep" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#FFFBEB"/>
                <stop offset="100%" stop-color="#FDE68A"/>
            </linearGradient>
        </defs>

        {{-- Soft Golden Cream Sky & Glowing Sanctuary Backdrop --}}
        <rect x="0" y="0" width="1440" height="225" fill="url(#vpGlowBg)"/>
        <rect class="vp-layer-glow" x="0" y="0" width="1440" height="225" fill="url(#vpCenterAura)"/>

        {{-- Divine Golden Halo Rings behind Veena & Lotus --}}
        <g class="vp-layer-glow" transform="translate(720, 128)">
            <circle cx="0" cy="0" r="108" fill="none" stroke="#F59E0B" stroke-width="1" stroke-dasharray="6 5" opacity="0.38"/>
            <circle class="vp-halo-spin" cx="0" cy="0" r="88" fill="none" stroke="#D97706" stroke-width="1.2" stroke-dasharray="3 8" opacity="0.48"/>
            <circle cx="0" cy="0" r="68" fill="#FEF9C3" opacity="0.45"/>
        </g>

        {{-- Decorative Golden Pedestal Steps --}}
        <rect x="0" y="198" width="1440" height="27" fill="url(#vpBaseStep)"/>
        <line x1="0" y1="198" x2="1440" y2="198" stroke="#F59E0B" stroke-width="1.5" opacity="0.45"/>

        {{-- Marigold & White Champa Floral Toran Decoration on Left & Right --}}
        <g class="vp-layer-deco">
            <path d="M40 198 Q240 162 460 198" fill="none" stroke="#D97706" stroke-width="1.5" opacity="0.45"/>
            <path d="M980 198 Q1200 162 1400 198" fill="none" stroke="#D97706" stroke-width="1.5" opacity="0.45"/>

            {{-- Floating Side Flowers --}}
            <g class="vp-flower-bob-1" transform="translate(175, 152)">
                <circle cx="0" cy="0" r="11" fill="#FACC15"/>
                <circle cx="0" cy="0" r="6" fill="#EA580C" opacity="0.75"/>
                <circle cx="38" cy="14" r="8" fill="#FFFFFF" stroke="#FDE047" stroke-width="1.5"/>
                <circle cx="38" cy="14" r="3" fill="#F59E0B"/>
            </g>
            <g class="vp-flower-bob-2" transform="translate(335, 168)">
                <circle cx="0" cy="0" r="9.5" fill="#FFFFFF" stroke="#FACC15" stroke-width="1.5"/>
                <circle cx="0" cy="0" r="3.5" fill="#F59E0B"/>
                <circle cx="32" cy="-10" r="11" fill="#F59E0B"/>
                <circle cx="32" cy="-10" r="5" fill="#FEF08A"/>
            </g>
            <g class="vp-flower-bob-2" transform="translate(1060, 162)">
                <circle cx="0" cy="0" r="11" fill="#FACC15"/>
                <circle cx="0" cy="0" r="5" fill="#EA580C" opacity="0.75"/>
                <circle cx="40" cy="-12" r="9" fill="#FFFFFF" stroke="#FDE047" stroke-width="1.5"/>
                <circle cx="40" cy="-12" r="3.5" fill="#F59E0B"/>
            </g>
            <g class="vp-flower-bob-1" transform="translate(1235, 154)">
                <circle cx="0" cy="0" r="9" fill="#FFFFFF" stroke="#FACC15" stroke-width="1.5"/>
                <circle cx="0" cy="0" r="3" fill="#F59E0B"/>
                <circle cx="34" cy="14" r="12" fill="#F59E0B"/>
                <circle cx="34" cy="14" r="5.5" fill="#FEF08A"/>
            </g>
        </g>

        {{-- CENTERPIECE SARASWATI PUJA ILLUSTRATION: Lotus + Veena + Sacred Book --}}
        <g transform="translate(720, 188)">
            {{-- Open Sacred Book (Pustak) on Left --}}
            <g class="vp-book-group" transform="translate(-156, -24)">
                <path d="M-46 14 Q-23 2 0 12 Q23 2 46 14 L50 28 Q23 18 0 28 Q-23 18 -50 28 Z" fill="#B45309"/>
                <path d="M-42 8 Q-21 -4 0 8 L0 24 Q-21 14 -42 23 Z" fill="#FFFDF7" stroke="#F59E0B" stroke-width="1"/>
                <path d="M42 8 Q21 -4 0 8 L0 24 Q21 14 42 23 Z" fill="#FFFBEB" stroke="#F59E0B" stroke-width="1"/>
                {{-- Script lines --}}
                <line x1="-34" y1="7" x2="-10" y2="9" stroke="#D97706" stroke-width="1.3" opacity="0.55"/>
                <line x1="-34" y1="13" x2="-12" y2="15" stroke="#D97706" stroke-width="1.3" opacity="0.55"/>
                <line x1="10" y1="9" x2="34" y2="7" stroke="#D97706" stroke-width="1.3" opacity="0.55"/>
                <line x1="12" y1="15" x2="34" y2="13" stroke="#D97706" stroke-width="1.3" opacity="0.55"/>
                {{-- Bookmark Ribbon --}}
                <path d="M0 24 L4 34 L0 31 L-4 34 Z" fill="#EF4444"/>
            </g>

            {{-- Glowing Marigold Flower Basket / Cluster on Right --}}
            <g transform="translate(152, -14)">
                <ellipse cx="0" cy="14" rx="28" ry="8" fill="#B45309" opacity="0.88"/>
                <circle cx="-14" cy="4" r="10" fill="#FACC15"/>
                <circle cx="-14" cy="4" r="4.5" fill="#EA580C"/>
                <circle cx="2" cy="-1" r="11.5" fill="#F59E0B"/>
                <circle cx="2" cy="-1" r="5" fill="#FEF08A"/>
                <circle cx="16" cy="5" r="9.5" fill="#FFFFFF" stroke="#FDE047" stroke-width="1.4"/>
                <circle cx="16" cy="5" r="3.5" fill="#F59E0B"/>
            </g>

            {{-- Large Blooming Golden-White Sacred Lotus Base --}}
            <g class="vp-lotus-group" transform="translate(0, -10)">
                <path d="M-76 12 Q-52 -16 -24 6 Q-40 16 -76 12 Z" fill="#FDE68A" stroke="#D97706" stroke-width="1.1"/>
                <path d="M76 12 Q52 -16 24 6 Q40 16 76 12 Z" fill="#FDE68A" stroke="#D97706" stroke-width="1.1"/>
                <path d="M-54 8 Q-36 -30 -10 2 Q-26 14 -54 8 Z" fill="url(#vpLotusGrad)" stroke="#D97706" stroke-width="1.1"/>
                <path d="M54 8 Q36 -30 10 2 Q26 14 54 8 Z" fill="url(#vpLotusGrad)" stroke="#D97706" stroke-width="1.1"/>
                <path d="M-24 6 Q0 -40 24 6 Q0 16 -24 6 Z" fill="#FFFDF7" stroke="#D97706" stroke-width="1.2"/>
                <circle cx="0" cy="-12" r="5" fill="#F59E0B"/>
            </g>

            {{-- Elegant Saraswati Veena Illustration resting above Lotus --}}
            <g class="vp-veena-float" transform="translate(0, -68) rotate(-20)">
                {{-- Top Resonator Gourd (Tumba) --}}
                <circle cx="-68" cy="-8" r="22" fill="url(#vpWoodGrad)" stroke="#FEF08A" stroke-width="1.6"/>
                <circle cx="-68" cy="-8" r="8" fill="#FFFBEB" opacity="0.24"/>
                {{-- Bottom Resonator Gourd (Large Tumba) --}}
                <circle cx="58" cy="-4" r="31" fill="url(#vpWoodGrad)" stroke="#FEF08A" stroke-width="1.8"/>
                <circle cx="58" cy="-4" r="14" fill="none" stroke="#FDE68A" stroke-width="1.2" stroke-dasharray="3 2"/>
                {{-- Dandi (Wooden Fret Neck) --}}
                <rect x="-72" y="-13" width="136" height="11" rx="5" fill="url(#vpWoodGrad)" stroke="#FDE68A" stroke-width="1.2"/>
                {{-- Curved Peacock/Dragon Pegbox Head --}}
                <path d="M-84 -10 C-98 -16 -104 -32 -90 -36 C-82 -38 -77 -31 -82 -26" fill="none" stroke="url(#vpGoldGrad)" stroke-width="4.5" stroke-linecap="round"/>
                <circle cx="-91" cy="-35" r="3.5" fill="#FEF08A"/>
                {{-- Golden Frets --}}
                <g stroke="#FEF08A" stroke-width="1.4" opacity="0.9">
                    <line x1="-42" y1="-12" x2="-42" y2="-3"/>
                    <line x1="-30" y1="-12" x2="-30" y2="-3"/>
                    <line x1="-18" y1="-12" x2="-18" y2="-3"/>
                    <line x1="-6" y1="-12" x2="-6" y2="-3"/>
                    <line x1="6" y1="-12" x2="6" y2="-3"/>
                    <line x1="18" y1="-12" x2="18" y2="-3"/>
                </g>
                {{-- Delicately Stretched Strings --}}
                <line x1="-64" y1="-10" x2="58" y2="-6" stroke="#FFFBEB" stroke-width="0.9" opacity="0.9"/>
                <line x1="-64" y1="-7.5" x2="58" y2="-3.5" stroke="#FEF08A" stroke-width="0.9" opacity="0.9"/>
                <line x1="-64" y1="-5" x2="58" y2="-1" stroke="#FFFBEB" stroke-width="0.9" opacity="0.9"/>
            </g>
        </g>

        {{-- Falling Yellow & White Petals inside Footer Scene --}}
        <g class="vp-layer-petals">
            <ellipse class="vp-petal-fall-1" cx="240" cy="40" rx="6" ry="3.5" fill="#FACC15" transform="rotate(25 240 40)"/>
            <ellipse class="vp-petal-fall-2" cx="470" cy="28" rx="5.5" ry="3" fill="#FFFDF7" transform="rotate(-20 470 28)"/>
            <ellipse class="vp-petal-fall-1" cx="635" cy="22" rx="6.5" ry="3.5" fill="#F59E0B" transform="rotate(15 635 22)"/>
            <ellipse class="vp-petal-fall-2" cx="815" cy="30" rx="6" ry="3" fill="#FFFDF7" transform="rotate(30 815 30)"/>
            <ellipse class="vp-petal-fall-1" cx="980" cy="25" rx="6" ry="3.5" fill="#FACC15" transform="rotate(-15 980 25)"/>
            <ellipse class="vp-petal-fall-2" cx="1195" cy="36" rx="5.5" ry="3" fill="#F59E0B" transform="rotate(20 1195 36)"/>
        </g>

        {{-- Soft Golden Sparkling Orbs --}}
        <g class="vp-layer-particles">
            <circle class="vp-orb-pulse-1" cx="560" cy="66" r="3.5" fill="#FEF08A"/>
            <circle class="vp-orb-pulse-2" cx="620" cy="42" r="2.6" fill="#FACC15"/>
            <circle class="vp-orb-pulse-1" cx="820" cy="44" r="3" fill="#FEF08A"/>
            <circle class="vp-orb-pulse-2" cx="885" cy="70" r="2.8" fill="#F59E0B"/>
            <circle class="vp-orb-pulse-1" cx="310" cy="94" r="3" fill="#FEF08A"/>
            <circle class="vp-orb-pulse-2" cx="1130" cy="90" r="3" fill="#FEF08A"/>
        </g>
    </svg>
</div>
