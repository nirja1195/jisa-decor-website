{{-- Reusable JISA DECOR Independence Day (15 Aug) Sky, Flying Birds, Tricolor Balloons, Red Fort, Ashoka Chakra & Waving Flag Footer Scene --}}
<div class="id-footer-scene" aria-hidden="true">
    <svg class="id-scene-svg" viewBox="0 0 1440 275" preserveAspectRatio="xMidYMax slice" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="idBlueSky" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#FFF8F1" stop-opacity="0"/>
                <stop offset="20%" stop-color="#E0F2FE" stop-opacity="0.72"/>
                <stop offset="68%" stop-color="#BAE6FD" stop-opacity="0.62"/>
                <stop offset="100%" stop-color="#DCFCE7" stop-opacity="0.72"/>
            </linearGradient>
        </defs>

        <rect x="0" y="0" width="1440" height="275" fill="url(#idBlueSky)"/>

        {{-- Patriotic Blue Sky Clouds & Red Fort Monument Inspiration --}}
        <g class="id-layer-bg id-bg-wrap">
            <g fill="#FFFFFF" opacity="0.72">
                <ellipse cx="210" cy="72" rx="56" ry="20"/>
                <ellipse cx="242" cy="64" rx="40" ry="18"/>
                <ellipse cx="780" cy="64" rx="64" ry="22"/>
                <ellipse cx="818" cy="56" rx="42" ry="18"/>
            </g>
            {{-- Red Fort Silhouette --}}
            <g transform="translate(825, 108)" fill="#B91C1C" opacity="0.22">
                <rect x="0" y="54" width="260" height="113"/>
                <rect x="0" y="24" width="26" height="143"/>
                <rect x="234" y="24" width="26" height="143"/>
                <circle cx="13" cy="22" r="13"/>
                <circle cx="247" cy="22" r="13"/>
                <rect x="96" y="34" width="68" height="133"/>
                <path d="M110 167 L110 118 Q130 98 150 118 L150 167 Z" fill="#FFF8F1" opacity="0.7"/>
                <circle cx="114" cy="26" r="11"/>
                <circle cx="146" cy="26" r="11"/>
            </g>
        </g>

        {{-- Flowing Tricolor Ribbons --}}
        <g class="id-layer-ribbons id-ribbon-flow">
            <path d="M-40 198 Q260 154 580 204 T1140 194 T1500 202" fill="none" stroke="#FF9933" stroke-width="5" opacity="0.82"/>
            <path d="M-40 205 Q260 161 580 211 T1140 201 T1500 209" fill="none" stroke="#FFFFFF" stroke-width="4.5" opacity="0.92"/>
            <path d="M-40 212 Q260 168 580 218 T1140 208 T1500 216" fill="none" stroke="#138808" stroke-width="5" opacity="0.82"/>
        </g>

        {{-- Rising Tricolor Balloons --}}
        <g class="id-layer-balloons">
            <g class="id-balloon-bob" transform="translate(225, 142)">
                <line x1="0" y1="24" x2="-4" y2="56" stroke="#64748B" stroke-width="1"/>
                <ellipse cx="0" cy="0" rx="16" ry="22" fill="#FF9933"/>
                <line x1="28" y1="28" x2="26" y2="62" stroke="#64748B" stroke-width="1"/>
                <ellipse cx="28" cy="6" rx="15" ry="21" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="1"/>
                <line x1="54" y1="22" x2="56" y2="56" stroke="#64748B" stroke-width="1"/>
                <ellipse cx="54" cy="-2" rx="16" ry="22" fill="#138808"/>
            </g>
            <g class="id-balloon-bob" transform="translate(625, 128)">
                <line x1="0" y1="22" x2="0" y2="52" stroke="#64748B" stroke-width="1"/>
                <ellipse cx="0" cy="0" rx="14" ry="19" fill="#FF9933"/>
                <line x1="26" y1="20" x2="26" y2="52" stroke="#64748B" stroke-width="1"/>
                <ellipse cx="26" cy="-4" rx="14" ry="19" fill="#138808"/>
            </g>
        </g>

        {{-- Flying Birds in Background Sky --}}
        <g class="id-layer-birds id-bird-glide" fill="none" stroke="#1E3A8A" stroke-width="2" stroke-linecap="round">
            <path d="M440 76 Q448 66 456 76 Q464 66 472 76"/>
            <path d="M485 58 Q492 50 499 58 Q506 50 513 58"/>
            <path d="M525 84 Q531 76 537 84 Q543 76 549 84"/>
            <path d="M1305 64 Q1313 54 1321 64 Q1329 54 1337 64"/>
        </g>

        {{-- Standalone Decorative 24-Spoke Ashoka Chakra --}}
        <g class="id-layer-chakra" transform="translate(415, 148)">
            <circle cx="0" cy="0" r="42" fill="rgba(255,255,255,0.72)" stroke="#138808" stroke-width="2"/>
            <g class="pat-chakra-spin">
                <circle cx="0" cy="0" r="32" fill="none" stroke="#000080" stroke-width="2.8"/>
                <circle cx="0" cy="0" r="5.5" fill="#000080"/>
                @for($s = 0; $s < 24; $s++)
                    <line x1="0" y1="0" x2="0" y2="-31" stroke="#000080" stroke-width="1.2" transform="rotate({{ $s * 15 }})"/>
                @endfor
            </g>
        </g>

        {{-- Large Waving Indian National Flag (3:2 Proportion with Exact 24-Spoke Ashoka Chakra) --}}
        <g class="id-layer-flag" transform="translate(1110, 44)">
            <rect x="-8" y="0" width="7" height="231" rx="3" fill="#B45309" stroke="#FACC15" stroke-width="1"/>
            <circle cx="-4.5" cy="-4" r="6.5" fill="#FACC15" stroke="#92400E" stroke-width="1"/>
            <g class="pat-flag-wave" transform="translate(0, 6)">
                <rect x="0" y="0" width="180" height="40" fill="#FF9933"/>
                <rect x="0" y="40" width="180" height="40" fill="#FFFFFF"/>
                <rect x="0" y="80" width="180" height="40" fill="#138808"/>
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

        {{-- Celebratory Tricolor Confetti --}}
        <g class="id-layer-confetti">
            <rect class="vp-petal-fall-1" x="170" y="34" width="10" height="5" rx="1.5" fill="#FF9933"/>
            <rect class="vp-petal-fall-2" x="470" y="28" width="10" height="5" rx="1.5" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="0.5"/>
            <rect class="vp-petal-fall-1" x="720" y="36" width="10" height="5" rx="1.5" fill="#138808"/>
            <rect class="vp-petal-fall-2" x="960" y="24" width="10" height="5" rx="1.5" fill="#FACC15"/>
        </g>
    </svg>
</div>
