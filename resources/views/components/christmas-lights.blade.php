@props(['variant' => 'navbar'])

<div class="xmas-lights xmas-lights--{{ $variant }}" aria-hidden="true">
    <svg class="xmas-lights__wire" viewBox="0 0 1200 26" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 3 Q37.5 14 75 3 T150 3 T225 3 T300 3 T375 3 T450 3 T525 3 T600 3 T675 3 T750 3 T825 3 T900 3 T975 3 T1050 3 T1125 3 T1200 3" stroke="#174C36" stroke-width="1.6" stroke-opacity="0.72"/>
    </svg>
    <div class="xmas-lights__bulbs">
        @php
            $colors = ['red', 'gold', 'green', 'amber'];
        @endphp
        @for($i = 0; $i < 24; $i++)
            <span class="xmas-bulb xmas-bulb--{{ $colors[$i % 4] }}" style="--xmas-delay: {{ ($i % 6) * 0.35 }}s;"></span>
        @endfor
    </div>
</div>
