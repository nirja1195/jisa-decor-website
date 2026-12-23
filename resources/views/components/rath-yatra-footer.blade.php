{{-- Reusable JISA DECOR Puri Jagannath Rath Yatra Moving Chariot Footer Scene --}}
<div class="ry-footer-scene" aria-hidden="true">
    {{-- Divine Sky, Puri Temple Skyline, Sunlight & Procession Road --}}
    <svg class="ry-scene-svg" viewBox="0 0 1440 265" preserveAspectRatio="xMidYMax slice" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="rySkyGrad" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#FFF8F1" stop-opacity="0"/>
                <stop offset="24%" stop-color="#FEF3C7" stop-opacity="0.72"/>
                <stop offset="72%" stop-color="#FDE68A" stop-opacity="0.9"/>
                <stop offset="100%" stop-color="#F59E0B" stop-opacity="0.34"/>
            </linearGradient>
            <radialGradient id="ryDivineGlow" cx="50%" cy="55%" r="38%">
                <stop offset="0%" stop-color="#FEF08A" stop-opacity="0.95"/>
                <stop offset="45%" stop-color="#F59E0B" stop-opacity="0.32"/>
                <stop offset="100%" stop-color="#F59E0B" stop-opacity="0"/>
            </radialGradient>
            <linearGradient id="ryTempleSil" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#D97706" stop-opacity="0.24"/>
                <stop offset="100%" stop-color="#9A3412" stop-opacity="0.34"/>
            </linearGradient>
            <linearGradient id="ryRoadGrad" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#C27849"/>
                <stop offset="100%" stop-color="#7C2D12"/>
            </linearGradient>
        </defs>

        <rect x="0" y="0" width="1440" height="265" fill="url(#rySkyGrad)"/>

        {{-- Soft Divine Sun & Golden Aura Rays --}}
        <g class="ry-layer-light">
            <rect x="0" y="0" width="1440" height="265" fill="url(#ryDivineGlow)"/>
            <g transform="translate(220, 62)">
                <circle cx="0" cy="0" r="38" fill="#FDE047" opacity="0.28"/>
                <circle cx="0" cy="0" r="22" fill="#FACC15" opacity="0.72"/>
                <circle cx="0" cy="0" r="14" fill="#FFFBEB" opacity="0.92"/>
            </g>
        </g>

        {{-- Distant Temple Shikharas Horizon --}}
        <g fill="url(#ryTempleSil)">
            <path d="M40 236 L60 158 C68 124 88 124 96 158 L116 236 Z"/>
            <path d="M126 236 L142 178 C148 152 162 152 168 178 L184 236 Z"/>
            <path d="M1245 236 L1266 152 C1274 118 1296 118 1304 152 L1325 236 Z"/>
            <path d="M1335 236 L1352 182 C1357 158 1372 158 1378 182 L1395 236 Z"/>
        </g>

        {{-- Royal Red & Saffron Temple Arch Garland Strip --}}
        <g class="ry-layer-flags" opacity="0.82">
            <path d="M0 198 Q180 218 360 198 T720 198 T1080 198 T1440 198" fill="none" stroke="#B91C1C" stroke-width="2" opacity="0.55"/>
            <polygon points="80,203 98,205 89,222" fill="#DC2626"/>
            <polygon points="160,206 178,206 169,224" fill="#FACC15"/>
            <polygon points="240,205 258,203 249,221" fill="#1D4ED8"/>
            <polygon points="1160,203 1178,205 1169,222" fill="#1D4ED8"/>
            <polygon points="1240,206 1258,206 1249,224" fill="#FACC15"/>
            <polygon points="1320,205 1338,203 1329,221" fill="#DC2626"/>
        </g>

        {{-- Temple Courtyard Road --}}
        <rect x="0" y="232" width="1440" height="33" fill="url(#ryRoadGrad)"/>
        <rect x="0" y="229" width="1440" height="4" fill="#FDE68A" opacity="0.8"/>

        {{-- Falling Devotional Flower Petals around Chariot --}}
        <g class="ry-layer-petals">
            <ellipse class="vp-petal-fall-1" cx="280" cy="40" rx="6" ry="3.2" fill="#F59E0B" transform="rotate(20 280 40)"/>
            <ellipse class="vp-petal-fall-2" cx="480" cy="30" rx="6" ry="3.2" fill="#DC2626" transform="rotate(-18 480 30)"/>
            <ellipse class="vp-petal-fall-1" cx="720" cy="24" rx="6" ry="3.2" fill="#FACC15" transform="rotate(14 720 24)"/>
            <ellipse class="vp-petal-fall-2" cx="960" cy="36" rx="6" ry="3.2" fill="#FFFDF7" transform="rotate(-22 960 36)"/>
            <ellipse class="vp-petal-fall-1" cx="1165" cy="42" rx="6" ry="3.2" fill="#F97316" transform="rotate(24 1165 42)"/>
        </g>

        {{-- Golden Glowing Particles --}}
        <g class="ry-layer-particles">
            <circle class="vp-orb-pulse-1" cx="380" cy="74" r="3.2" fill="#FEF08A"/>
            <circle class="vp-orb-pulse-2" cx="620" cy="54" r="3" fill="#FACC15"/>
            <circle class="vp-orb-pulse-1" cx="840" cy="60" r="3.2" fill="#FEF08A"/>
            <circle class="vp-orb-pulse-2" cx="1050" cy="70" r="3" fill="#F59E0B"/>
        </g>
    </svg>

    {{-- MOVING TRADITIONAL WOODEN RATH (NANDIGHOSHA CHARIOT) --}}
    <div class="ry-chariot-wrap">
        <div class="ry-chariot-body">
            {{-- Top Shikhara Dome, Golden Kalasha & Gently Waving Saffron/Red/Blue Flags --}}
            <svg class="ry-chariot-svg" viewBox="0 0 310 230" fill="none" xmlns="http://www.w3.org/2000/svg">
                {{-- Top Temple Flag Poles & Waving Flags --}}
                <g class="ry-layer-flags">
                    <line x1="155" y1="8" x2="155" y2="32" stroke="#92400E" stroke-width="2.5"/>
                    <path class="ry-flag-wave" d="M155 9 Q178 4 198 11 Q178 19 155 21 Z" fill="#EA580C" stroke="#FEF08A" stroke-width="0.9"/>
                    <line x1="88" y1="30" x2="88" y2="54" stroke="#92400E" stroke-width="2"/>
                    <path class="ry-flag-wave" d="M88 31 Q106 27 120 33 Q106 38 88 40 Z" fill="#1D4ED8"/>
                    <line x1="222" y1="30" x2="222" y2="54" stroke="#92400E" stroke-width="2"/>
                    <path class="ry-flag-wave" d="M222 31 Q240 27 254 33 Q240 38 222 40 Z" fill="#DC2626"/>
                </g>

                {{-- Golden Kalasha & Chakra Finial --}}
                <circle cx="155" cy="34" r="5.5" fill="#FACC15" stroke="#B45309" stroke-width="1.2"/>
                <polygon points="148,42 162,42 155,34" fill="#F59E0B"/>

                {{-- Tiered Traditional Crimson & Golden-Yellow Striped Nandighosha Canopy --}}
                <path d="M98 62 Q155 34 212 62 L236 86 Q155 76 74 86 Z" fill="#B91C1C" stroke="#FACC15" stroke-width="1.4"/>
                <path d="M114 58 Q155 42 196 58 L206 78 Q155 72 104 78 Z" fill="#FACC15" opacity="0.92"/>
                <path d="M128 54 Q155 42 182 54 L188 74 Q155 70 122 74 Z" fill="#DC2626"/>
                {{-- Royal Gold Fringe Arch --}}
                <path d="M64 88 L246 88 L254 98 L56 98 Z" fill="#F59E0B" stroke="#92400E" stroke-width="1.4"/>
                <path d="M64 98 Q82 108 100 98 T136 98 T172 98 T208 98 T246 98" fill="#B91C1C" stroke="#FEF08A" stroke-width="1"/>

                {{-- Wooden Mandapa Pillars & Carved Sanctum Frame --}}
                <rect x="64" y="98" width="12" height="72" fill="#92400E" stroke="#F59E0B" stroke-width="1"/>
                <rect x="234" y="98" width="12" height="72" fill="#92400E" stroke="#F59E0B" stroke-width="1"/>
                <rect x="76" y="98" width="158" height="72" fill="#451A03"/>

                {{-- Garlands & Drapery Border around Sanctum --}}
                <path d="M76 98 Q115 112 155 100 Q195 112 234 98" fill="none" stroke="#F97316" stroke-width="4" stroke-dasharray="5 3"/>

                {{-- Carved Wooden Chariot Base Platform --}}
                <rect x="44" y="168" width="222" height="18" rx="4" fill="#B45309" stroke="#FEF08A" stroke-width="1.3"/>
                <rect x="34" y="182" width="242" height="9" rx="3" fill="#78350F" stroke="#F59E0B" stroke-width="1.1"/>
                {{-- Pull Rope (Ratha Dori) Front --}}
                <path d="M276 184 Q295 190 308 188" fill="none" stroke="#FDE68A" stroke-width="3" stroke-linecap="round"/>

                {{-- TWO LARGE ROTATING WOODEN TEMPLE WHEELS --}}
                {{-- Back Wheel --}}
                <g transform="translate(92, 198)">
                    <g class="ry-wheel-spin">
                        <circle cx="0" cy="0" r="24" fill="#78350F" stroke="#F59E0B" stroke-width="3"/>
                        <circle cx="0" cy="0" r="18" fill="none" stroke="#FEF08A" stroke-width="1.2"/>
                        <circle cx="0" cy="0" r="5" fill="#FACC15" stroke="#92400E" stroke-width="1.2"/>
                        <g stroke="#FDE68A" stroke-width="2">
                            <line x1="0" y1="-21" x2="0" y2="21"/>
                            <line x1="-21" y1="0" x2="21" y2="0"/>
                            <line x1="-15" y1="-15" x2="15" y2="15"/>
                            <line x1="15" y1="-15" x2="-15" y2="15"/>
                        </g>
                    </g>
                </g>
                {{-- Front Wheel --}}
                <g transform="translate(218, 198)">
                    <g class="ry-wheel-spin">
                        <circle cx="0" cy="0" r="24" fill="#78350F" stroke="#F59E0B" stroke-width="3"/>
                        <circle cx="0" cy="0" r="18" fill="none" stroke="#FEF08A" stroke-width="1.2"/>
                        <circle cx="0" cy="0" r="5" fill="#FACC15" stroke="#92400E" stroke-width="1.2"/>
                        <g stroke="#FDE68A" stroke-width="2">
                            <line x1="0" y1="-21" x2="0" y2="21"/>
                            <line x1="-21" y1="0" x2="21" y2="0"/>
                            <line x1="-15" y1="-15" x2="15" y2="15"/>
                            <line x1="15" y1="-15" x2="-15" y2="15"/>
                        </g>
                    </g>
                </g>
            </svg>

            {{-- Sacred Lord Jagannath, Balabhadra & Subhadra Framed Inside Sanctum --}}
            <div class="ry-deities-sanctum ry-layer-deities">
                <img
                    src="{{ asset('assets/images/festivals/rath-yatra-deities.jpg') }}"
                    alt="Sacred Trinity Lord Balabhadra, Devi Subhadra and Lord Jagannath inside Rath"
                    class="ry-deities-img"
                    loading="lazy"
                >
            </div>
        </div>
    </div>
</div>
