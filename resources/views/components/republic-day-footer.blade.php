{{-- Reusable JISA DECOR Republic Day (26 Jan) Waving Indian Flag, 24-Spoke Ashoka Chakra, India Gate & Tricolor Ribbons Footer Scene --}}
<div class="rd-footer-scene" aria-hidden="true">
    <svg class="rd-scene-svg" viewBox="0 0 1440 275" preserveAspectRatio="xMidYMax slice" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="rdPatrioticSky" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#FFF8F1" stop-opacity="0"/>
                <stop offset="20%" stop-color="#FFEDD5" stop-opacity="0.65"/>
                <stop offset="68%" stop-color="#FFFFFF" stop-opacity="0.72"/>
                <stop offset="100%" stop-color="#DCFCE7" stop-opacity="0.68"/>
            </linearGradient>
            <radialGradient id="rdGoldenGlow" cx="76%" cy="54%" r="38%">
                <stop offset="0%" stop-color="#FEF08A" stop-opacity="0.72"/>
                <stop offset="52%" stop-color="#FF9933" stop-opacity="0.2"/>
                <stop offset="100%" stop-color="#138808" stop-opacity="0"/>
            </radialGradient>
        </defs>

        <rect x="0" y="0" width="1440" height="275" fill="url(#rdPatrioticSky)"/>
        <rect x="0" y="0" width="1440" height="275" fill="url(#rdGoldenGlow)"/>

        {{-- Patriotic India Gate Inspired Sandstone Monument Backdrop --}}
        <g class="rd-layer-bg rd-bg-wrap" transform="translate(860, 72)">
            <rect x="0" y="18" width="230" height="18" rx="2" fill="#D97706" opacity="0.24"/>
            <rect x="18" y="36" width="194" height="167" fill="#B45309" opacity="0.22"/>
            <rect x="76" y="88" width="78" height="115" rx="39" fill="#FFF8F1" opacity="0.72"/>
            <rect x="34" y="60" width="24" height="143" fill="#92400E" opacity="0.18"/>
            <rect x="172" y="60" width="24" height="143" fill="#92400E" opacity="0.18"/>
            <ellipse cx="115" cy="18" rx="34" ry="8" fill="#B45309" opacity="0.26"/>
        </g>

        {{-- Flowing Tricolor Ribbons (Saffron, White, India Green) --}}
        <g class="rd-layer-ribbons rd-ribbon-flow">
            <path d="M-40 198 Q240 156 540 202 T1120 196 T1500 202" fill="none" stroke="#FF9933" stroke-width="5" opacity="0.78"/>
            <path d="M-40 205 Q240 163 540 209 T1120 203 T1500 209" fill="none" stroke="#FFFFFF" stroke-width="4.5" opacity="0.92"/>
            <path d="M-40 212 Q240 170 540 216 T1120 210 T1500 216" fill="none" stroke="#138808" stroke-width="5" opacity="0.78"/>
        </g>

        {{-- Standalone Rotating 24-Spoke Ashoka Chakra Emblem (Left Center) --}}
        <g class="rd-layer-chakra" transform="translate(360, 146)">
            <circle cx="0" cy="0" r="46" fill="rgba(255,255,255,0.68)" stroke="#FF9933" stroke-width="2"/>
            <g class="pat-chakra-spin">
                <circle cx="0" cy="0" r="34" fill="none" stroke="#000080" stroke-width="3"/>
                <circle cx="0" cy="0" r="6" fill="#000080"/>
                @for($s = 0; $s < 24; $s++)
                    <line x1="0" y1="0" x2="0" y2="-33" stroke="#000080" stroke-width="1.3" transform="rotate({{ $s * 15 }})"/>
                @endfor
            </g>
        </g>

        {{-- Large Waving Indian National Flag (3:2 Proportion with True 24-Spoke Ashoka Chakra) --}}
        <g class="rd-layer-flag" transform="translate(1110, 44)">
            <rect x="-8" y="0" width="7" height="231" rx="3" fill="#B45309" stroke="#FACC15" stroke-width="1"/>
            <circle cx="-4.5" cy="-4" r="6.5" fill="#FACC15" stroke="#92400E" stroke-width="1"/>
            <g class="pat-flag-wave" transform="translate(0, 6)">
                {{-- Saffron Band --}}
                <rect x="0" y="0" width="180" height="40" fill="#FF9933"/>
                {{-- White Band --}}
                <rect x="0" y="40" width="180" height="40" fill="#FFFFFF"/>
                {{-- India Green Band --}}
                <rect x="0" y="80" width="180" height="40" fill="#138808"/>
                {{-- Exact Centered Navy Blue 24-Spoke Ashoka Chakra --}}
                <g transform="translate(90, 60)">
                    <circle cx="0" cy="0" r="16" fill="none" stroke="#000080" stroke-width="1.8"/>
                    <circle cx="0" cy="0" r="3" fill="#000080"/>
                    @for($s = 0; $s < 24; $s++)
                        <line x1="0" y1="0" x2="0" y2="-15.5" stroke="#000080" stroke-width="0.9" transform="rotate({{ $s * 15 }})"/>
                    @endfor
                </g>
                <rect x="0" y="0" width="180" height="120" fill="none" stroke="rgba(0,0,128,0.16)" stroke-width="1"/>
            </g>
        </g>

        {{-- Flower Petals (Saffron, White, Green) --}}
        <g class="rd-layer-petals">
            <ellipse class="vp-petal-fall-1" cx="220" cy="40" rx="6" ry="3.2" fill="#FF9933" transform="rotate(20 220 40)"/>
            <ellipse class="vp-petal-fall-2" cx="495" cy="32" rx="6" ry="3.2" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="0.5" transform="rotate(-18 495 32)"/>
            <ellipse class="vp-petal-fall-1" cx="760" cy="28" rx="6" ry="3.2" fill="#138808" transform="rotate(14 760 28)"/>
            <ellipse class="vp-petal-fall-2" cx="980" cy="38" rx="6" ry="3.2" fill="#FF9933" transform="rotate(-22 980 38)"/>
        </g>

        {{-- Floating Tricolor & Golden Particles --}}
        <g class="rd-layer-particles">
            <circle class="vp-orb-pulse-1" cx="165" cy="96" r="4" fill="#FF9933"/>
            <circle class="vp-orb-pulse-2" cx="465" cy="68" r="3.5" fill="#FACC15"/>
            <circle class="vp-orb-pulse-1" cx="650" cy="84" r="4" fill="#138808"/>
            <circle class="vp-orb-pulse-2" cx="1355" cy="70" r="3.8" fill="#FACC15"/>
        </g>
    </svg>
</div>
