{{-- Reusable JISA DECOR Makar Sankranti Rooftop Boy Footer Scene (Photorealistic Human Boy + Animated Kites) --}}
<div class="ms-footer-scene" aria-hidden="true">
    <svg class="ms-scene-svg" viewBox="0 0 1440 270" preserveAspectRatio="xMidYMax slice" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="msSkyGrad" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#FFF8F1" stop-opacity="0"/>
                <stop offset="22%" stop-color="#C8DBEB" stop-opacity="0.78"/>
                <stop offset="68%" stop-color="#9BBCE0" stop-opacity="0.96"/>
                <stop offset="100%" stop-color="#B9CEE2" stop-opacity="0.98"/>
            </linearGradient>
            <radialGradient id="msSunGlow" cx="16%" cy="24%" r="36%">
                <stop offset="0%" stop-color="#FEF08A" stop-opacity="0.88"/>
                <stop offset="38%" stop-color="#FDE047" stop-opacity="0.38"/>
                <stop offset="100%" stop-color="#FDE047" stop-opacity="0"/>
            </radialGradient>
            <linearGradient id="msRoofWall" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#D7CEC2"/>
                <stop offset="100%" stop-color="#AFA293"/>
            </linearGradient>
            <linearGradient id="msSkylineGrad" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#94A3B8" stop-opacity="0.34"/>
                <stop offset="100%" stop-color="#64748B" stop-opacity="0.22"/>
            </linearGradient>
        </defs>

        {{-- Natural Afternoon Sky Backdrop matching real photography tones --}}
        <rect class="ms-sky-backdrop" x="0" y="0" width="1440" height="270" fill="url(#msSkyGrad)"/>

        {{-- Soft Sunbeams & Afternoon Sun --}}
        <g class="ms-layer-sun">
            <rect x="0" y="0" width="1440" height="270" fill="url(#msSunGlow)"/>
            <g class="ms-sun-orb" transform="translate(225, 62)">
                <circle cx="0" cy="0" r="34" fill="#FDE047" opacity="0.26"/>
                <circle cx="0" cy="0" r="21" fill="#FACC15" opacity="0.72"/>
                <circle cx="0" cy="0" r="13" fill="#FEF9C3" opacity="0.92"/>
            </g>
        </g>

        {{-- Drifting Clouds --}}
        <g class="ms-layer-clouds">
            <g class="ms-cloud-drift-a" transform="translate(110, 56)">
                <path d="M0 24 C0 14, 10 8, 22 10 C27 -2, 46 -2, 54 9 C66 5, 82 13, 82 24 Z" fill="#FFFFFF" opacity="0.82"/>
            </g>
            <g class="ms-cloud-drift-b" transform="translate(565, 42)">
                <path d="M0 26 C0 16, 12 9, 25 11 C31 -2, 54 -2, 62 10 C75 6, 94 14, 94 26 Z" fill="#FFFFFF" opacity="0.76"/>
            </g>
            <g class="ms-cloud-drift-a" transform="translate(1285, 58)">
                <path d="M0 22 C0 13, 10 8, 20 10 C25 0, 43 0, 49 9 C60 6, 74 12, 74 22 Z" fill="#FFFFFF" opacity="0.78"/>
            </g>
        </g>

        {{-- Distant City Rooftops Silhouette --}}
        <g class="ms-layer-skyline" fill="url(#msSkylineGrad)">
            <rect x="0" y="192" width="105" height="60"/>
            <rect x="125" y="176" width="125" height="76"/>
            <rect x="275" y="196" width="110" height="56"/>
            <rect x="410" y="182" width="95" height="70"/>
            <rect x="535" y="198" width="140" height="54"/>
            <rect x="705" y="188" width="115" height="64"/>
            <rect x="1295" y="190" width="145" height="62"/>
        </g>

        {{-- Distant Flying Birds --}}
        <g class="ms-layer-birds" stroke="#475569" stroke-width="1.9" fill="none" stroke-linecap="round">
            <path class="ms-bird-flap-1" d="M360 76 Q367 68 374 76 Q381 68 388 76"/>
            <path class="ms-bird-flap-2" d="M402 62 Q408 56 414 62 Q420 56 426 62"/>
            <path class="ms-bird-flap-1" d="M770 52 Q777 44 784 52 Q791 44 798 52"/>
            <path class="ms-bird-flap-2" d="M812 68 Q817 63 822 68 Q827 63 832 68"/>
        </g>

        {{-- Background Colorful Indian Patangs --}}
        <g class="ms-layer-bg-kites">
            <g class="ms-bg-kite-float-1" transform="translate(175, 108) rotate(-14)">
                <path class="ms-kite-str" d="M0 18 Q-36 72 -62 120" fill="none" stroke="#FFFFFF" stroke-width="1.2" opacity="0.72"/>
                <polygon points="0,-24 20,0 0,24 -20,0" fill="#0284C7" stroke="#0369A1" stroke-width="1"/>
                <polygon points="0,-24 20,0 0,0" fill="#38BDF8" opacity="0.6"/>
                <line x1="0" y1="-24" x2="0" y2="24" stroke="#E0F2FE" stroke-width="1"/>
                <path d="M-19,0 Q0,-8 19,0" fill="none" stroke="#E0F2FE" stroke-width="1"/>
                <polygon points="0,24 -6,34 6,34" fill="#FACC15"/>
            </g>

            <g class="ms-bg-kite-float-2" transform="translate(475, 90) rotate(12)">
                <path class="ms-kite-str" d="M0 16 Q32 76 58 130" fill="none" stroke="#FFFFFF" stroke-width="1.2" opacity="0.72"/>
                <polygon points="0,-21 17,0 0,21 -17,0" fill="#16A34A" stroke="#15803D" stroke-width="1"/>
                <polygon points="0,-21 17,0 0,0" fill="#4ADE80" opacity="0.55"/>
                <line x1="0" y1="-21" x2="0" y2="21" stroke="#DCFCE7" stroke-width="1"/>
                <path d="M-16,0 Q0,-7 16,0" fill="none" stroke="#DCFCE7" stroke-width="1"/>
                <polygon points="0,21 -5,30 5,30" fill="#F97316"/>
            </g>

            <g class="ms-bg-kite-float-1" transform="translate(715, 102) rotate(-10)">
                <path class="ms-kite-str" d="M0 18 Q-28 74 -52 128" fill="none" stroke="#FFFFFF" stroke-width="1.2" opacity="0.72"/>
                <polygon points="0,-22 18,0 0,22 -18,0" fill="#FACC15" stroke="#CA8A04" stroke-width="1"/>
                <polygon points="0,0 18,0 0,22" fill="#EF4444" opacity="0.88"/>
                <line x1="0" y1="-22" x2="0" y2="22" stroke="#FEF9C3" stroke-width="1"/>
                <path d="M-17,0 Q0,-7 17,0" fill="none" stroke="#FEF9C3" stroke-width="1"/>
                <polygon points="0,22 -5,31 5,31" fill="#0284C7"/>
            </g>
        </g>

        {{-- Weathered Rooftop Parapet Wall & Decorative Festival Bunting --}}
        <g class="ms-layer-rooftop">
            <g class="ms-layer-bunting">
                <path d="M0 212 Q180 228 360 212 T720 212" fill="none" stroke="#78350F" stroke-width="1.6" opacity="0.6"/>
                <polygon points="45,214 62,216 53,231" fill="#EF4444"/>
                <polygon points="95,218 112,219 103,234" fill="#FACC15"/>
                <polygon points="145,220 162,220 153,235" fill="#0284C7"/>
                <polygon points="195,219 212,218 203,233" fill="#16A34A"/>
                <polygon points="245,216 262,214 253,230" fill="#F97316"/>
                <polygon points="410,214 427,216 418,231" fill="#FACC15"/>
                <polygon points="465,218 482,219 473,234" fill="#EF4444"/>
                <polygon points="520,220 537,220 528,235" fill="#16A34A"/>
                <polygon points="575,218 592,217 583,232" fill="#0284C7"/>
            </g>

            {{-- Terrace Parapet matching the candid photography wall tone --}}
            <rect x="0" y="232" width="1440" height="38" fill="url(#msRoofWall)"/>
            <rect x="0" y="229" width="1440" height="5" fill="#E8E0D5" stroke="#B6A897" stroke-width="0.8"/>
        </g>
    </svg>

    {{-- PHOTOREALISTIC HUMAN BOY FLYING KITE (Positioned cleanly on right side of footer) --}}
    <div class="ms-boy-photo-wrap ms-layer-boy">
        <div class="ms-boy-photo-inner">
            <img
                src="{{ asset('assets/images/festivals/makar-sankranti-boy.jpg') }}"
                alt="Indian teenager flying a kite on a sunlit rooftop terrace"
                class="ms-boy-photo"
                loading="lazy"
            >
        </div>

        {{-- Animated Connecting Kite String & Dancing Patang extending from boy's raised hand --}}
        <svg class="ms-boy-kite-link" viewBox="0 0 460 300" fill="none" xmlns="http://www.w3.org/2000/svg">
            {{-- Visible taut kite string from boy's left-hand grip upward-right toward kite --}}
            <path class="ms-kite-str ms-boy-string" d="M292 106 Q356 64 416 28" stroke="#FFFFFF" stroke-width="1.6" stroke-linecap="round" opacity="0.92"/>
            {{-- Dancing Main Patang Kite in the Sky --}}
            <g class="ms-boy-kite" transform="translate(422, 24) rotate(22)">
                <polygon points="0,-24 20,0 0,24 -20,0" fill="#EF4444" stroke="#B91C1C" stroke-width="1.2"/>
                <polygon points="0,-24 20,0 0,0" fill="#F97316"/>
                <polygon points="-20,0 0,0 0,24" fill="#FACC15" opacity="0.92"/>
                <line x1="0" y1="-24" x2="0" y2="24" stroke="#FFFBEB" stroke-width="1.2"/>
                <path d="M-19,0 Q0,-8 19,0" fill="none" stroke="#FFFBEB" stroke-width="1.2"/>
                <polygon points="0,24 -6,34 6,34" fill="#0284C7"/>
                <path class="ms-kite-tail" d="M0,34 Q8,42 2,50 T7,64" fill="none" stroke="#FDE047" stroke-width="1.8" stroke-linecap="round"/>
            </g>
        </svg>
    </div>
</div>
