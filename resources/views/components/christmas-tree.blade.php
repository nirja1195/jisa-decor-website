@props(['variant' => 'hero'])

<div class="xmas-tree-wrap xmas-tree-wrap--{{ $variant }}" aria-hidden="true">
    <svg class="xmas-tree-svg" viewBox="0 0 140 180" fill="none" xmlns="http://www.w3.org/2000/svg">
        {{-- Glowing Top Star --}}
        <g class="xmas-tree-star">
            <path d="M70 4L74.5 15L86 15.5L77 22.8L80 34L70 27.6L60 34L63 22.8L54 15.5L65.5 15L70 4Z" fill="#D6A64F" stroke="#F8DF9C" stroke-width="1.2"/>
        </g>

        {{-- Tree Trunk --}}
        <rect x="61" y="138" width="18" height="22" rx="3" fill="#5D351E"/>

        {{-- Layered Pine Boughs --}}
        <path d="M70 24L42 64H98L70 24Z" fill="#1D5E43"/>
        <path d="M70 44L32 96H108L70 44Z" fill="#174C36"/>
        <path d="M70 68L20 132H120L70 68Z" fill="#13402D"/>
        <path d="M70 96L12 144H128L70 96Z" fill="#174C36"/>

        {{-- Subtle Snow Tips --}}
        <path d="M56 54C62 56 78 56 84 54" stroke="#FFF9F2" stroke-width="2" stroke-linecap="round" opacity="0.65"/>
        <path d="M44 86C56 90 84 90 96 86" stroke="#FFF9F2" stroke-width="2" stroke-linecap="round" opacity="0.55"/>
        <path d="M32 122C50 127 90 127 108 122" stroke="#FFF9F2" stroke-width="2" stroke-linecap="round" opacity="0.5"/>

        {{-- Garland Wire --}}
        <path d="M51 54Q70 64 89 54" stroke="#D6A64F" stroke-width="1.2" opacity="0.8"/>
        <path d="M39 88Q70 100 101 88" stroke="#D6A64F" stroke-width="1.2" opacity="0.8"/>
        <path d="M27 122Q70 136 113 122" stroke="#D6A64F" stroke-width="1.2" opacity="0.8"/>

        {{-- Ornaments & Twinkling Lights --}}
        <circle class="xmas-tree-bulb b1" cx="62" cy="48" r="3.4" fill="#D6A64F"/>
        <circle class="xmas-tree-bulb b2" cx="78" cy="56" r="3.6" fill="#B3262E"/>
        <circle class="xmas-tree-bulb b3" cx="50" cy="80" r="3.8" fill="#B3262E"/>
        <circle class="xmas-tree-bulb b4" cx="70" cy="86" r="3.6" fill="#F6D17A"/>
        <circle class="xmas-tree-bulb b5" cx="90" cy="79" r="3.5" fill="#D6A64F"/>
        <circle class="xmas-tree-bulb b6" cx="40" cy="114" r="4" fill="#F6D17A"/>
        <circle class="xmas-tree-bulb b7" cx="64" cy="120" r="4" fill="#B3262E"/>
        <circle class="xmas-tree-bulb b8" cx="84" cy="114" r="3.8" fill="#D6A64F"/>
        <circle class="xmas-tree-bulb b9" cx="102" cy="119" r="4" fill="#B3262E"/>
        <circle class="xmas-tree-bulb b10" cx="28" cy="136" r="3.6" fill="#D6A64F"/>
        <circle class="xmas-tree-bulb b11" cx="110" cy="136" r="3.6" fill="#F6D17A"/>

        {{-- Wrapped Gift Boxes Underneath --}}
        <g class="xmas-tree-gifts">
            <rect x="24" y="144" width="24" height="20" rx="3" fill="#B3262E"/>
            <rect x="34" y="144" width="4" height="20" fill="#D6A64F"/>
            <rect x="24" y="152" width="24" height="3.5" fill="#D6A64F"/>
            <path d="M36 144C32 139 27 141 31 144M36 144C40 139 45 141 41 144" stroke="#D6A64F" stroke-width="1.6" stroke-linecap="round"/>

            <rect x="92" y="146" width="22" height="18" rx="3" fill="#D6A64F"/>
            <rect x="101" y="146" width="4" height="18" fill="#B3262E"/>
            <rect x="92" y="153" width="22" height="3.2" fill="#B3262E"/>
            <path d="M103 146C99 141 95 143 99 146M103 146C107 141 111 143 107 146" stroke="#B3262E" stroke-width="1.5" stroke-linecap="round"/>
        </g>
    </svg>
</div>
