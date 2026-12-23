(function () {
    'use strict';

    const XMAS_SVGS = {
        wreath: '<svg class="xmas-logo-wreath" viewBox="0 0 28 28" fill="none"><circle cx="14" cy="14" r="9.5" stroke="#174C36" stroke-width="3.6" stroke-dasharray="4 1.5"/><circle cx="10" cy="6.5" r="1.7" fill="#B3262E"/><circle cx="18" cy="6.5" r="1.7" fill="#B3262E"/><circle cx="22.5" cy="14" r="1.6" fill="#D6A64F"/><circle cx="5.5" cy="14" r="1.6" fill="#D6A64F"/><path d="M11 22.5L14 19.5L17 22.5" stroke="#B3262E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        santaHat: '<svg class="xmas-santa-hat-badge" viewBox="0 0 24 24" fill="none"><path d="M4 16C6 7 15 4 21 10L18 16H4Z" fill="#B3262E"/><rect x="3" y="15" width="16" height="3.5" rx="1.75" fill="#FFFFFF"/><circle cx="21" cy="10" r="2.6" fill="#FFFFFF"/></svg>',
        tree: '<svg viewBox="0 0 140 180" fill="none" style="width:100%;height:auto;"><path d="M70 4L74.5 15L86 15.5L77 22.8L80 34L70 27.6L60 34L63 22.8L54 15.5L65.5 15L70 4Z" fill="#D6A64F" stroke="#F8DF9C" stroke-width="1.2"/><rect x="61" y="138" width="18" height="22" rx="3" fill="#5D351E"/><path d="M70 24L42 64H98L70 24Z" fill="#1D5E43"/><path d="M70 44L32 96H108L70 44Z" fill="#174C36"/><path d="M70 68L20 132H120L70 68Z" fill="#13402D"/><path d="M70 96L12 144H128L70 96Z" fill="#174C36"/><circle class="xmas-tree-bulb b1" cx="62" cy="48" r="3.4" fill="#D6A64F"/><circle class="xmas-tree-bulb b2" cx="78" cy="56" r="3.6" fill="#B3262E"/><circle class="xmas-tree-bulb b3" cx="50" cy="80" r="3.8" fill="#B3262E"/><circle class="xmas-tree-bulb b4" cx="70" cy="86" r="3.6" fill="#F6D17A"/><circle class="xmas-tree-bulb b5" cx="90" cy="79" r="3.5" fill="#D6A64F"/><circle class="xmas-tree-bulb b6" cx="40" cy="114" r="4" fill="#F6D17A"/><circle class="xmas-tree-bulb b7" cx="64" cy="120" r="4" fill="#B3262E"/><circle class="xmas-tree-bulb b8" cx="84" cy="114" r="3.8" fill="#D6A64F"/><circle class="xmas-tree-bulb b9" cx="102" cy="119" r="4" fill="#B3262E"/><rect x="24" y="144" width="24" height="20" rx="3" fill="#B3262E"/><rect x="34" y="144" width="4" height="20" fill="#D6A64F"/><rect x="92" y="146" width="22" height="18" rx="3" fill="#D6A64F"/><rect x="101" y="146" width="4" height="18" fill="#B3262E"/></svg>',
        gifts: '<svg viewBox="0 0 72 56" fill="none" style="width:100%;height:auto;"><rect x="4" y="20" width="34" height="32" rx="4" fill="#B3262E"/><rect x="18" y="20" width="6" height="32" fill="#D6A64F"/><rect x="4" y="32" width="34" height="5" fill="#D6A64F"/><path d="M21 20C15 12 9 14 14 20M21 20C27 12 33 14 28 20" stroke="#D6A64F" stroke-width="2" stroke-linecap="round"/><rect x="40" y="28" width="28" height="24" rx="4" fill="#D6A64F"/><rect x="52" y="28" width="5" height="24" fill="#B3262E"/><rect x="40" y="38" width="28" height="4" fill="#B3262E"/><path d="M54 28C49 21 44 23 48 28M54 28C59 21 64 23 60 28" stroke="#B3262E" stroke-width="1.8" stroke-linecap="round"/></svg>'
    };

    const SANKRANTI_PALETTES = [
        { main: '#DC2626', accent: '#FACC15', tail: '#0284C7', border: '#991B1B' },
        { main: '#FACC15', accent: '#EA580C', tail: '#16A34A', border: '#CA8A04' },
        { main: '#0284C7', accent: '#38BDF8', tail: '#FACC15', border: '#0369A1' },
        { main: '#16A34A', accent: '#F97316', tail: '#EF4444', border: '#15803D' },
        { main: '#EA580C', accent: '#FEF08A', tail: '#0284C7', border: '#C2410C' }
    ];

    const SANKRANTI_SVGS = {
        firkiIcon: '<svg class="ms-firki-brand-icon" viewBox="0 0 36 36" fill="none"><line x1="2" y1="18" x2="34" y2="18" stroke="#78350F" stroke-width="2.6" stroke-linecap="round"/><g class="ms-firki-spin"><rect x="10" y="7" width="16" height="22" rx="3" fill="#F59E0B" stroke="#92400E" stroke-width="1.4"/><line x1="10" y1="13" x2="26" y2="13" stroke="#EF4444" stroke-width="2.5"/><line x1="10" y1="18" x2="26" y2="18" stroke="#0284C7" stroke-width="2.5"/><line x1="10" y1="23" x2="26" y2="23" stroke="#16A34A" stroke-width="2.5"/><ellipse cx="18" cy="7" rx="9.5" ry="2.2" fill="#B45309"/><ellipse cx="18" cy="29" rx="9.5" ry="2.2" fill="#B45309"/></g></svg>',
        firkiCorner: '<svg class="ms-firki-corner" viewBox="0 0 80 80" fill="none"><line x1="8" y1="72" x2="72" y2="8" stroke="#78350F" stroke-width="4.5" stroke-linecap="round"/><g class="ms-firki-spin"><circle cx="40" cy="40" r="24" fill="#FDE68A" stroke="#B45309" stroke-width="2.5"/><circle cx="40" cy="40" r="19" stroke="#EF4444" stroke-width="3.5" stroke-dasharray="10 4"/><circle cx="40" cy="40" r="13" stroke="#0284C7" stroke-width="3.5" stroke-dasharray="8 4"/><circle cx="40" cy="40" r="7" stroke="#16A34A" stroke-width="3"/><circle cx="40" cy="40" r="3.5" fill="#78350F"/></g></svg>',
        cloud: '<svg viewBox="0 0 110 46" fill="none"><path d="M12 40 C5 40 2 34 4 28 C6 22 13 19 20 21 C25 8 44 4 56 13 C64 4 82 6 88 18 C98 18 106 25 104 34 C102 39 97 40 90 40 Z" fill="#FFFFFF" stroke="#BAE6FD" stroke-width="1.2"/></svg>',
        bird: '<svg viewBox="0 0 36 16" fill="none"><path d="M2 12 Q9 3 18 11 Q27 3 34 12" stroke="#475569" stroke-width="2.1" stroke-linecap="round"/></svg>'
    };

    const VASANT_SVGS = {
        lotusIcon: '<svg class="vp-brand-lotus" viewBox="0 0 32 32" fill="none"><path d="M16 4C19 10 21 15 16 22C11 15 13 10 16 4Z" fill="#FACC15" stroke="#B45309" stroke-width="1.2"/><path d="M16 22C10 19 6 14 7 9C11 12 14 16 16 22Z" fill="#FEF08A" stroke="#D97706" stroke-width="1.1"/><path d="M16 22C22 19 26 14 25 9C21 12 18 16 16 22Z" fill="#FEF08A" stroke="#D97706" stroke-width="1.1"/><path d="M6 21C10 24 22 24 26 21" stroke="#B45309" stroke-width="1.4" stroke-linecap="round"/></svg>',
        cornerLotus: '<svg class="vp-corner-flora" viewBox="0 0 76 68" fill="none"><circle cx="38" cy="38" r="24" fill="#FEF9C3" opacity="0.65"/><path d="M38 10C44 20 46 30 38 42C30 30 32 20 38 10Z" fill="#FFFBEB" stroke="#D97706" stroke-width="1.3"/><path d="M38 42C26 36 18 27 20 18C28 23 34 31 38 42Z" fill="#FDE68A" stroke="#D97706" stroke-width="1.2"/><path d="M38 42C50 36 58 27 56 18C48 23 42 31 38 42Z" fill="#FDE68A" stroke="#D97706" stroke-width="1.2"/><circle cx="20" cy="48" r="7" fill="#FACC15"/><circle cx="56" cy="48" r="7" fill="#F59E0B"/><circle cx="38" cy="52" r="6" fill="#FFFFFF" stroke="#FACC15" stroke-width="1.3"/></svg>',
        petal: '<svg viewBox="0 0 20 14" fill="none"><path d="M2 7C6 1 14 1 18 7C14 13 6 13 2 7Z" fill="CURRENT_FILL" stroke="rgba(180,83,9,0.28)" stroke-width="0.8"/></svg>',
        flower: '<svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="6" r="4" fill="CURRENT_FILL"/><circle cx="18" cy="11" r="4" fill="CURRENT_FILL"/><circle cx="15" cy="18" r="4" fill="CURRENT_FILL"/><circle cx="9" cy="18" r="4" fill="CURRENT_FILL"/><circle cx="6" cy="11" r="4" fill="CURRENT_FILL"/><circle cx="12" cy="12" r="3.2" fill="#D97706"/></svg>',
        butterfly: '<svg viewBox="0 0 32 24" fill="none"><path class="vp-wing-l" d="M15 12C11 3 2 2 4 10C5 13 10 14 15 13C10 15 6 18 9 21C12 22 14 17 15 13Z" fill="CURRENT_FILL" stroke="#B45309" stroke-width="0.9"/><path class="vp-wing-r" d="M17 12C21 3 30 2 28 10C27 13 22 14 17 13C22 15 26 18 23 21C20 22 18 17 17 13Z" fill="CURRENT_FILL" stroke="#B45309" stroke-width="0.9"/><line x1="16" y1="6" x2="16" y2="20" stroke="#78350F" stroke-width="1.8" stroke-linecap="round"/></svg>'
    };

    const SHIVRATRI_SVGS = {
        crescentIcon: '<svg class="msv-brand-crescent" viewBox="0 0 28 28" fill="none"><circle cx="14" cy="14" r="11" fill="#0F172A" stroke="#F59E0B" stroke-width="1.2"/><path d="M13 6 A7 7 0 1 0 21 17 A5.5 5.5 0 1 1 13 6 Z" fill="#FEF08A"/></svg>',
        cornerTrishul: '<svg class="msv-corner-trishul" viewBox="0 0 60 88" fill="none"><rect x="28" y="22" width="4" height="62" rx="2" fill="#D97706"/><path d="M28 24 L30 6 L32 24 Z" fill="#FEF08A"/><path d="M30 34 C16 32 14 18 19 10 C21 19 23 27 30 29 C37 27 39 19 41 10 C46 18 44 32 30 34 Z" fill="#F59E0B" stroke="#FEF08A" stroke-width="0.8"/><path d="M20 46 L40 57 L20 57 L40 46 Z" fill="#B45309" stroke="#FDE047" stroke-width="0.9"/></svg>',
        petal: '<svg viewBox="0 0 20 14" fill="none"><path d="M2 7C6 1 14 1 18 7C14 13 6 13 2 7Z" fill="CURRENT_FILL" stroke="rgba(148,163,184,0.35)" stroke-width="0.8"/></svg>'
    };

    const HOLI_COLORS = ['#EC4899', '#FACC15', '#F97316', '#8B5CF6', '#0EA5E9', '#10B981', '#D946EF'];

    const HOLI_SVGS = {
        pichkariIcon: '<svg class="holi-brand-pichkari" viewBox="0 0 32 32" fill="none"><g transform="rotate(-35 16 16)"><rect x="11" y="7" width="10" height="17" rx="3" fill="#EC4899" stroke="#9D174D" stroke-width="1.1"/><rect x="11" y="13" width="10" height="4" fill="#FACC15"/><polygon points="12,7 20,7 17,2 15,2" fill="#0EA5E9"/><rect x="14" y="24" width="4" height="5" fill="#8B5CF6"/></g></svg>',
        cornerSplash: '<svg class="holi-corner-deco" viewBox="0 0 80 76" fill="none"><path d="M40 12 C56 16 66 30 60 44 C66 56 50 68 36 62 C22 68 10 54 16 40 C10 26 24 10 40 12 Z" fill="#EC4899" opacity="0.28"/><circle cx="22" cy="54" r="10" fill="#FACC15" opacity="0.68"/><circle cx="56" cy="50" r="11" fill="#0EA5E9" opacity="0.65"/><circle cx="40" cy="28" r="9" fill="#8B5CF6" opacity="0.58"/><circle cx="38" cy="56" r="8" fill="#10B981" opacity="0.65"/></svg>',
        splash: '<svg viewBox="0 0 80 80" fill="none"><path d="M40 14 C54 17 65 30 60 44 C66 56 52 67 38 61 C24 68 12 55 18 40 C11 26 26 12 40 14 Z" fill="CURRENT_FILL" opacity="0.45"/><circle cx="14" cy="18" r="5" fill="CURRENT_FILL" opacity="0.55"/><circle cx="67" cy="24" r="4" fill="CURRENT_FILL" opacity="0.55"/><circle cx="62" cy="64" r="5.5" fill="CURRENT_FILL" opacity="0.5"/></svg>',
        petal: '<svg viewBox="0 0 20 14" fill="none"><path d="M2 7C6 1 14 1 18 7C14 13 6 13 2 7Z" fill="CURRENT_FILL" opacity="0.9"/></svg>'
    };

    const RATH_SVGS = {
        chakraIcon: '<svg class="ry-brand-chakra" viewBox="0 0 32 32" fill="none"><circle cx="16" cy="16" r="11.5" stroke="#B91C1C" stroke-width="2" fill="#FEF3C7"/><circle cx="16" cy="16" r="3" fill="#EA580C"/><line x1="16" y1="5" x2="16" y2="27" stroke="#D97706" stroke-width="1.4"/><line x1="5" y1="16" x2="27" y2="16" stroke="#D97706" stroke-width="1.4"/><line x1="8" y1="8" x2="24" y2="24" stroke="#D97706" stroke-width="1.4"/><line x1="24" y1="8" x2="8" y2="24" stroke="#D97706" stroke-width="1.4"/></svg>',
        cornerChakra: '<svg class="ry-corner-chakra" viewBox="0 0 80 80" fill="none"><circle cx="40" cy="40" r="30" fill="#FEF3C7" opacity="0.72" stroke="#B91C1C" stroke-width="3"/><circle cx="40" cy="40" r="22" fill="none" stroke="#F59E0B" stroke-width="1.5"/><circle cx="40" cy="40" r="6" fill="#B91C1C"/><g stroke="#D97706" stroke-width="2"><line x1="40" y1="10" x2="40" y2="70"/><line x1="10" y1="40" x2="70" y2="40"/><line x1="19" y1="19" x2="61" y2="61"/><line x1="61" y1="19" x2="19" y2="61"/></g></svg>',
        petal: '<svg viewBox="0 0 20 14" fill="none"><path d="M2 7C6 1 14 1 18 7C14 13 6 13 2 7Z" fill="CURRENT_FILL" opacity="0.92"/></svg>'
    };

    const RAKHI_SVGS = {
        brandRakhi: '<span class="rb-brand-rakhi"><img src="/assets/images/festivals/rakhi-emblem.jpg" alt="Rakhi"></span>',
        rakhiFloat: '<div class="rb-rakhi-cord"></div><div class="rb-rakhi-disc rb-rakhi-spin"><img src="/assets/images/festivals/rakhi-emblem.jpg" alt="Rakhi" class="rb-rakhi-disc-img"></div>',
        giftCorner: '<svg class="rb-corner-deco" viewBox="0 0 72 64" fill="none"><rect x="6" y="20" width="32" height="32" rx="4" fill="#B91C1C" stroke="#FEF08A" stroke-width="1.1"/><rect x="20" y="20" width="5" height="32" fill="#FACC15"/><rect x="6" y="33" width="32" height="5" fill="#FACC15"/><path d="M22.5 20 C16 10 10 12 15 20 M22.5 20 C29 10 35 12 30 20" stroke="#FACC15" stroke-width="2" fill="none"/><rect x="42" y="28" width="24" height="24" rx="4" fill="#EC4899" stroke="#FDE68A" stroke-width="1"/><rect x="52" y="28" width="4" height="24" fill="#FDE047"/><rect x="42" y="38" width="24" height="4" fill="#FDE047"/></svg>',
        heart: '<svg viewBox="0 0 24 22" fill="none"><path d="M12 20 C12 20 2 13.5 2 6.5 C2 3 4.8 1 8 1 C10 1 11.4 2.2 12 3.8 C12.6 2.2 14 1 16 1 C19.2 1 22 3 22 6.5 C22 13.5 12 20 12 20 Z" fill="CURRENT_FILL" opacity="0.72"/></svg>',
        petal: '<svg viewBox="0 0 20 14" fill="none"><path d="M2 7C6 1 14 1 18 7C14 13 6 13 2 7Z" fill="CURRENT_FILL" opacity="0.9"/></svg>'
    };

    const JANMASHTAMI_SVGS = {
        feather: '<svg viewBox="0 0 42 52" fill="none"><path d="M21 50 Q21 30 21 6" stroke="#047857" stroke-width="1.6" stroke-linecap="round"/><path d="M21 44 C10 35 6 18 21 4 C36 18 32 35 21 44 Z" fill="#047857" opacity="0.88"/><ellipse cx="21" cy="18" rx="8" ry="10.5" fill="#0E7490"/><ellipse cx="21" cy="17.5" rx="5.2" ry="6.8" fill="#1D4ED8"/><ellipse cx="21" cy="16.5" rx="2.8" ry="3.6" fill="#FACC15"/><circle cx="21" cy="16" r="1.3" fill="#0F172A"/></svg>',
        brandFeather: '<span class="kj-brand-feather"><svg viewBox="0 0 28 28" fill="none"><path d="M14 26 C6 20 5 10 14 2 C23 10 22 20 14 26 Z" fill="#047857"/><ellipse cx="14" cy="12" rx="5" ry="6.5" fill="#0E7490"/><ellipse cx="14" cy="12" rx="3" ry="4" fill="#1D4ED8"/><circle cx="14" cy="11.5" r="1.6" fill="#FACC15"/></svg></span>',
        fluteHero: '<svg class="kj-hero-flute-badge" viewBox="0 0 120 34" fill="none"><g transform="rotate(-8 60 17)"><rect x="8" y="13" width="96" height="8" rx="4" fill="#FACC15" stroke="#78350F" stroke-width="1"/><circle cx="34" cy="17" r="1.5" fill="#78350F"/><circle cx="46" cy="17" r="1.5" fill="#78350F"/><circle cx="58" cy="17" r="1.5" fill="#78350F"/><circle cx="70" cy="17" r="1.5" fill="#78350F"/><circle cx="82" cy="17" r="1.5" fill="#78350F"/><rect x="18" y="13" width="4" height="8" fill="#DC2626"/><rect x="92" y="13" width="4" height="8" fill="#0E7490"/><path d="M102 20 Q109 28 104 33 M105 20 Q113 27 110 32" stroke="#DC2626" stroke-width="1.6" fill="none" stroke-linecap="round"/><path d="M16 13 C12 4 21 0 25 9 Z" fill="#047857"/><circle cx="20" cy="8" r="2.2" fill="#1D4ED8"/><circle cx="20" cy="8" r="0.9" fill="#FACC15"/></g></svg>',
        matkiCorner: '<svg class="kj-corner-matki" viewBox="0 0 68 72" fill="none"><line x1="22" y1="0" x2="25" y2="24" stroke="#FACC15" stroke-width="1.6" stroke-dasharray="3 2"/><line x1="46" y1="0" x2="43" y2="24" stroke="#FACC15" stroke-width="1.6" stroke-dasharray="3 2"/><ellipse cx="34" cy="48" rx="22" ry="18" fill="#C2410C" stroke="#FEF08A" stroke-width="1.2"/><ellipse cx="34" cy="31" rx="14" ry="5" fill="#9A3412" stroke="#FACC15" stroke-width="1.2"/><path d="M14 46 Q34 55 54 46" stroke="#FDE047" stroke-width="1.8" stroke-dasharray="4 3" fill="none"/><path d="M21 29 Q27 22 34 26 Q41 21 47 29 C45 34 40 36 37 32 C34 38 30 37 28 32 C24 35 21 33 21 29 Z" fill="#FFFDF7"/></svg>',
        petal: '<svg viewBox="0 0 20 14" fill="none"><path d="M2 7C6 1 14 1 18 7C14 13 6 13 2 7Z" fill="CURRENT_FILL" opacity="0.92"/></svg>'
    };

    const GANESHA_SVGS = {
        brandIcon: '<span class="gc-brand-icon"><svg viewBox="0 0 28 28" fill="none"><circle cx="14" cy="14" r="12" fill="#FEF3C7" stroke="#EA580C" stroke-width="1.5"/><path d="M14 5 Q19 13 22 20 Q14 23 6 20 Q9 13 14 5 Z" fill="#FACC15" stroke="#B45309" stroke-width="1.2"/><circle cx="14" cy="9" r="1.5" fill="#B91C1C"/></svg></span>',
        marigold: '<svg viewBox="0 0 32 32" fill="none"><circle cx="16" cy="16" r="11" fill="#EA580C"/><circle cx="16" cy="16" r="7.5" fill="#FACC15"/><circle cx="16" cy="16" r="3.6" fill="#B91C1C"/></svg>',
        modak: '<svg viewBox="0 0 24 24" fill="none"><path d="M12 2 Q18 11 21 19 Q12 22 3 19 Q6 11 12 2 Z" fill="#FFFBEB" stroke="#EA580C" stroke-width="1.4"/><line x1="12" y1="3" x2="12" y2="20" stroke="#FACC15" stroke-width="1"/><line x1="9" y1="7" x2="7" y2="19" stroke="#FACC15" stroke-width="0.9"/><line x1="15" y1="7" x2="17" y2="19" stroke="#FACC15" stroke-width="0.9"/></svg>',
        modakCorner: '<svg class="gc-corner-deco" viewBox="0 0 72 52" fill="none"><ellipse cx="36" cy="39" rx="28" ry="8" fill="#F59E0B" stroke="#78350F" stroke-width="1.2"/><ellipse cx="36" cy="37" rx="23" ry="5" fill="#FEF3C7"/><path d="M22 36 Q26 22 29 19 Q32 22 35 36 Z" fill="#FFFBEB" stroke="#D97706" stroke-width="1"/><path d="M31 38 Q36 18 39 15 Q42 18 46 38 Z" fill="#FEF3C7" stroke="#EA580C" stroke-width="1.1"/><path d="M41 36 Q45 23 48 20 Q51 23 54 36 Z" fill="#FFFBEB" stroke="#D97706" stroke-width="1"/></svg>',
        diyaCorner: '<svg class="gc-corner-deco" viewBox="0 0 64 56" fill="none"><ellipse cx="32" cy="40" rx="20" ry="8" fill="#B45309" stroke="#FACC15" stroke-width="1.3"/><path d="M14 39 Q32 46 50 39" stroke="#FDE047" stroke-width="1.5" fill="none"/><path class="fest-diya-flame" d="M32 14 Q41 26 32 37 Q23 26 32 14 Z" fill="#F97316"/><circle class="fest-diya-flame" cx="32" cy="29" r="3.5" fill="#FEF08A"/></svg>',
        rangoliCorner: '<svg class="gc-corner-deco" viewBox="0 0 76 76" fill="none"><circle cx="38" cy="38" r="30" fill="#FCE7F3" opacity="0.88" stroke="#B91C1C" stroke-width="2"/><circle cx="38" cy="38" r="22" fill="#FEF3C7" stroke="#EA580C" stroke-width="1.5"/><circle cx="38" cy="38" r="13" fill="#FFFDF7" stroke="#FACC15" stroke-width="1.4"/><circle cx="38" cy="38" r="6" fill="#EA580C"/></svg>',
        petal: '<svg viewBox="0 0 20 14" fill="none"><path d="M2 7C6 1 14 1 18 7C14 13 6 13 2 7Z" fill="CURRENT_FILL" opacity="0.92"/></svg>'
    };

    const NAVRATRI_SVGS = {
        brandDandiya: '<span class="nv-brand-dandiya"><svg viewBox="0 0 28 28" fill="none"><line x1="6" y1="22" x2="22" y2="6" stroke="#DB2777" stroke-width="3" stroke-linecap="round"/><line x1="6" y1="6" x2="22" y2="22" stroke="#FACC15" stroke-width="3" stroke-linecap="round"/><circle cx="14" cy="14" r="3" fill="#B91C1C"/></svg></span>',
        garbaDancerOrb: '<svg viewBox="0 0 36 36" fill="none"><circle cx="18" cy="18" r="15" fill="rgba(252,231,243,0.9)" stroke="#DB2777" stroke-width="1.5"/><circle cx="18" cy="11" r="3.4" fill="#6D28D9"/><path d="M18 14.5 L10 26 L26 26 Z" fill="CURRENT_FILL" stroke="#FACC15" stroke-width="1"/></svg>',
        dandiyaCorner: '<svg class="nv-corner-deco" viewBox="0 0 72 52" fill="none"><g class="nv-dandiya-stick-l"><rect x="8" y="22" width="32" height="5" rx="2.5" fill="#B91C1C" stroke="#FACC15" stroke-width="0.9"/></g><g class="nv-dandiya-stick-r"><rect x="32" y="22" width="32" height="5" rx="2.5" fill="#1D4ED8" stroke="#FACC15" stroke-width="0.9"/></g><circle cx="36" cy="18" r="4" fill="#FEF08A"/></svg>',
        bandhaniCorner: '<svg class="gc-corner-deco" viewBox="0 0 72 72" fill="none"><circle cx="36" cy="36" r="28" fill="#FCE7F3" opacity="0.88" stroke="#6D28D9" stroke-width="2"/><polygon points="36,12 60,36 36,60 12,36" fill="#DB2777" stroke="#FACC15" stroke-width="1.5"/><circle cx="36" cy="36" r="8" fill="#FACC15"/></svg>',
        diyaCorner: '<svg class="gc-corner-deco" viewBox="0 0 64 56" fill="none"><ellipse cx="32" cy="40" rx="20" ry="8" fill="#9A3412" stroke="#FACC15" stroke-width="1.3"/><path class="fest-diya-flame" d="M32 14 Q41 26 32 37 Q23 26 32 14 Z" fill="#F97316"/><circle class="fest-diya-flame" cx="32" cy="29" r="3.5" fill="#FEF08A"/></svg>',
        petal: '<svg viewBox="0 0 20 14" fill="none"><path d="M2 7C6 1 14 1 18 7C14 13 6 13 2 7Z" fill="CURRENT_FILL" opacity="0.92"/></svg>'
    };

    const DUSSEHRA_SVGS = {
        brandDhanush: '<span class="ds-brand-dhanush"><svg viewBox="0 0 28 28" fill="none"><path d="M9 4 C20 9 20 19 9 24" stroke="#EA580C" stroke-width="2.4" fill="none" stroke-linecap="round"/><line x1="9" y1="5" x2="9" y2="23" stroke="#78350F" stroke-width="1"/><line x1="6" y1="14" x2="24" y2="14" stroke="#FACC15" stroke-width="2"/><polygon points="21,11 27,14 21,17" fill="#991B1B"/></svg></span>',
        firework: '<svg viewBox="0 0 48 48" fill="none"><circle cx="24" cy="24" r="18" stroke="#FACC15" stroke-width="2" stroke-dasharray="3 6"/><circle cx="24" cy="24" r="11" stroke="#EA580C" stroke-width="1.8" stroke-dasharray="2 5"/><circle cx="24" cy="24" r="3.5" fill="#FEF08A"/></svg>',
        dhanushCorner: '<svg class="ds-corner-deco" viewBox="0 0 72 64" fill="none"><path d="M18 10 C42 22 42 42 18 54" stroke="#EA580C" stroke-width="3.2" fill="none" stroke-linecap="round"/><line x1="18" y1="11" x2="18" y2="53" stroke="#FEF08A" stroke-width="1.2"/><line x1="12" y1="32" x2="60" y2="32" stroke="#FACC15" stroke-width="2.4"/><polygon points="56,27 68,32 56,37" fill="#991B1B" stroke="#FACC15" stroke-width="0.9"/></svg>',
        diyaCorner: '<svg class="ds-corner-deco" viewBox="0 0 64 56" fill="none"><ellipse cx="32" cy="40" rx="20" ry="8" fill="#9A3412" stroke="#FACC15" stroke-width="1.3"/><path class="fest-diya-flame" d="M32 14 Q41 26 32 37 Q23 26 32 14 Z" fill="#F97316"/><circle class="fest-diya-flame" cx="32" cy="29" r="3.5" fill="#FEF08A"/></svg>',
        petal: '<svg viewBox="0 0 20 14" fill="none"><path d="M2 7C6 1 14 1 18 7C14 13 6 13 2 7Z" fill="CURRENT_FILL" opacity="0.92"/></svg>'
    };

    const DIWALI_SVGS = {
        brandDiya: '<span class="dw-brand-diya"><svg viewBox="0 0 28 28" fill="none"><ellipse cx="14" cy="20" rx="10" ry="4" fill="#9A3412" stroke="#FACC15" stroke-width="1.2"/><path class="dw-flame-pulse" d="M14 5 Q19 13 14 18 Q9 13 14 5 Z" fill="#F97316"/><circle cx="14" cy="14" r="2.2" fill="#FEF08A"/></svg></span>',
        floatingDiya: '<svg viewBox="0 0 44 40" fill="none"><ellipse cx="22" cy="29" rx="15" ry="6.5" fill="#9A3412" stroke="#FACC15" stroke-width="1.3"/><path d="M9 28 Q22 33 35 28" stroke="#FACC15" stroke-width="1.2" fill="none"/><path class="dw-flame-pulse" d="M22 6 Q29 17 22 26 Q15 17 22 6 Z" fill="#F97316"/><circle class="dw-flame-pulse" cx="22" cy="19" r="3" fill="#FEF08A"/></svg>',
        firework: '<svg viewBox="0 0 48 48" fill="none"><circle cx="24" cy="24" r="19" stroke="CURRENT_STROKE1" stroke-width="2" stroke-dasharray="3 6"/><circle cx="24" cy="24" r="11.5" stroke="CURRENT_STROKE2" stroke-width="1.8" stroke-dasharray="2 5"/><circle cx="24" cy="24" r="3.8" fill="#FEF08A"/></svg>',
        rangoliCorner: '<svg class="dw-corner-deco" viewBox="0 0 76 76" fill="none"><circle cx="38" cy="38" r="30" fill="#881337" opacity="0.88" stroke="#FACC15" stroke-width="2"/><circle cx="38" cy="38" r="22" fill="#EA580C" stroke="#FEF08A" stroke-width="1.5"/><circle cx="38" cy="38" r="13" fill="#FACC15" stroke="#FFFBEB" stroke-width="1.4"/><circle cx="38" cy="38" r="6" fill="#FFFBEB"/></svg>',
        lanternCorner: '<svg class="dw-corner-deco" viewBox="0 0 64 68" fill="none"><line x1="32" y1="0" x2="32" y2="14" stroke="#D97706" stroke-width="1.6"/><polygon points="20,22 32,14 44,22" fill="#B91C1C" stroke="#FACC15" stroke-width="1"/><rect x="22" y="22" width="20" height="28" rx="4" fill="#EA580C" stroke="#FEF08A" stroke-width="1.3"/><circle cx="32" cy="36" r="5" fill="#FEF08A"/></svg>',
        petal: '<svg viewBox="0 0 20 14" fill="none"><path d="M2 7C6 1 14 1 18 7C14 13 6 13 2 7Z" fill="CURRENT_FILL" opacity="0.92"/></svg>'
    };

    const BHAI_DOOJ_SVGS = {
        brandTilak: '<span class="bd-brand-tilak"><svg viewBox="0 0 28 28" fill="none"><circle cx="14" cy="14" r="11" fill="#FFE4E6" stroke="#B91C1C" stroke-width="1.4"/><path d="M14 5 C16.5 10 17 16 14 22 C11 16 11.5 10 14 5 Z" fill="#B91C1C"/><circle cx="14" cy="23.5" r="1.8" fill="#FACC15"/></svg></span>',
        tilakOrb: '<svg viewBox="0 0 40 40" fill="none"><circle cx="20" cy="20" r="17" fill="rgba(255, 228, 230, 0.85)" stroke="#FACC15" stroke-width="1.4" stroke-dasharray="3 3"/><path d="M20 7 C22.8 14 23 22 20 31 C17 22 17.2 14 20 7 Z" fill="#B91C1C"/><ellipse cx="14.5" cy="18" rx="2" ry="1" fill="#FFFBEB"/><ellipse cx="25.5" cy="18" rx="2" ry="1" fill="#FFFBEB"/><circle cx="20" cy="33" r="2.2" fill="#F59E0B"/></svg>',
        pujaThaliCorner: '<svg class="bd-corner-deco" viewBox="0 0 76 76" fill="none"><circle cx="38" cy="38" r="32" fill="#FEF3C7" stroke="#D97706" stroke-width="2.5"/><circle cx="38" cy="38" r="25" fill="none" stroke="#B91C1C" stroke-width="1.4" stroke-dasharray="3 3"/><circle cx="25" cy="34" r="6" fill="#DC2626"/><circle cx="39" cy="24" r="5.5" fill="#FFFBEB" stroke="#B45309" stroke-width="1"/><circle cx="51" cy="36" r="5.5" fill="#F59E0B"/><path d="M38 40 Q44 47 38 54 Q32 47 38 40 Z" fill="#EA580C"/><circle cx="38" cy="48" r="2" fill="#FEF08A"/></svg>',
        floatingDiya: '<svg viewBox="0 0 44 40" fill="none"><ellipse cx="22" cy="29" rx="15" ry="6.5" fill="#9A3412" stroke="#FACC15" stroke-width="1.3"/><path d="M9 28 Q22 33 35 28" stroke="#FACC15" stroke-width="1.2" fill="none"/><path class="fest-diya-flame" d="M22 6 Q29 17 22 26 Q15 17 22 6 Z" fill="#F97316"/><circle class="fest-diya-flame" cx="22" cy="19" r="3" fill="#FEF08A"/></svg>',
        giftBox: '<svg viewBox="0 0 42 42" fill="none"><rect x="6" y="13" width="30" height="24" rx="4" fill="CURRENT_FILL" stroke="#FEF08A" stroke-width="1.3"/><rect x="19" y="13" width="4" height="24" fill="#FACC15"/><rect x="6" y="23" width="30" height="4" fill="#FACC15"/><path d="M21 13 C15 6 10 8 15 13 M21 13 C27 6 32 8 27 13" stroke="#FACC15" stroke-width="2" fill="none" stroke-linecap="round"/></svg>',
        glowHeart: '<svg viewBox="0 0 28 28" fill="none"><path d="M14 23 C14 23 4 17 4 10 C4 6.5 7 4 10.2 4 C12.1 4 13.4 5 14 6.2 C14.6 5 15.9 4 17.8 4 C21 4 24 6.5 24 10 C24 17 14 23 14 23 Z" fill="CURRENT_FILL" stroke="#FEF08A" stroke-width="1"/></svg>',
        petal: '<svg viewBox="0 0 20 14" fill="none"><path d="M2 7C6 1 14 1 18 7C14 13 6 13 2 7Z" fill="CURRENT_FILL" opacity="0.92"/></svg>'
    };

    const TULSI_VIVAH_SVGS = {
        brandTulsi: '<span class="tv-brand-tulsi"><svg viewBox="0 0 28 28" fill="none"><path d="M14 4 C18 9 19 15 14 19 C9 15 10 9 14 4 Z" fill="#15803D" stroke="#FACC15" stroke-width="1.1"/><rect x="9" y="19" width="10" height="6" rx="1.5" fill="#B91C1C" stroke="#FACC15" stroke-width="1"/></svg></span>',
        tulsiLeaf: '<svg viewBox="0 0 22 18" fill="none"><path d="M3 12 C6 3 16 2 20 8 C16 16 6 16 3 12 Z" fill="CURRENT_FILL" stroke="#DCFCE7" stroke-width="0.9"/><line x1="5" y1="11" x2="17" y2="8" stroke="#FEF08A" stroke-width="0.9"/></svg>',
        vrindavanCorner: '<svg class="tv-corner-deco" viewBox="0 0 72 72" fill="none"><ellipse cx="36" cy="22" rx="18" ry="11" fill="#15803D" stroke="#86EFAC" stroke-width="1.2"/><circle cx="28" cy="18" r="8" fill="#22C55E"/><circle cx="44" cy="18" r="8" fill="#22C55E"/><rect x="20" y="32" width="32" height="28" rx="3" fill="#B91C1C" stroke="#FACC15" stroke-width="1.4"/><polygon points="20,36 36,52 52,36" fill="#FACC15" opacity="0.88"/></svg>',
        shaligramCorner: '<svg class="tv-corner-deco" viewBox="0 0 72 64" fill="none"><rect x="14" y="42" width="44" height="12" rx="3" fill="#B91C1C" stroke="#FACC15" stroke-width="1.4"/><ellipse cx="36" cy="30" rx="15" ry="13" fill="#1F2937" stroke="#FACC15" stroke-width="1.5"/><rect x="34.5" y="23" width="3" height="9" rx="1" fill="#FEF08A"/><circle cx="36" cy="28" r="1.6" fill="#DC2626"/></svg>',
        floatingDiya: '<svg viewBox="0 0 44 40" fill="none"><ellipse cx="22" cy="29" rx="15" ry="6.5" fill="#9A3412" stroke="#FACC15" stroke-width="1.3"/><path d="M9 28 Q22 33 35 28" stroke="#FACC15" stroke-width="1.2" fill="none"/><path class="fest-diya-flame" d="M22 6 Q29 17 22 26 Q15 17 22 6 Z" fill="#F97316"/><circle class="fest-diya-flame" cx="22" cy="19" r="3" fill="#FEF08A"/></svg>',
        petal: '<svg viewBox="0 0 20 14" fill="none"><path d="M2 7C6 1 14 1 18 7C14 13 6 13 2 7Z" fill="CURRENT_FILL" opacity="0.92"/></svg>'
    };

    function buildChakraSpokes(radius) {
        let s = '';
        for (let i = 0; i < 24; i++) {
            s += `<line x1="0" y1="0" x2="0" y2="-${radius}" stroke="#000080" stroke-width="1" transform="rotate(${i * 15})"/>`;
        }
        return s;
    }

    const PATRIOTIC_SVGS = {
        brandFlag: `<span class="pat-brand-flag"><svg viewBox="0 0 36 24"><rect x="0" y="0" width="36" height="8" fill="#FF9933"/><rect x="0" y="8" width="36" height="8" fill="#FFFFFF"/><rect x="0" y="16" width="36" height="8" fill="#138808"/><circle cx="18" cy="12" r="3.4" fill="none" stroke="#000080" stroke-width="0.9"/><circle cx="18" cy="12" r="0.8" fill="#000080"/></svg></span>`,
        chakraCorner: `<svg class="pat-corner-deco" viewBox="0 0 72 72" fill="none"><circle cx="36" cy="36" r="30" fill="rgba(255,255,255,0.86)" stroke="#FF9933" stroke-width="2"/><g class="pat-chakra-spin" transform="translate(36,36)"><circle cx="0" cy="0" r="22" fill="none" stroke="#000080" stroke-width="2.2"/><circle cx="0" cy="0" r="3.8" fill="#000080"/>${buildChakraSpokes(21.5)}</g></svg>`,
        flagCorner: `<svg class="pat-corner-deco" viewBox="0 0 76 64" fill="none"><rect x="6" y="4" width="3" height="56" rx="1.5" fill="#B45309"/><g class="pat-flag-wave" transform="translate(9,6)"><rect x="0" y="0" width="60" height="13.3" fill="#FF9933"/><rect x="0" y="13.3" width="60" height="13.3" fill="#FFFFFF"/><rect x="0" y="26.6" width="60" height="13.4" fill="#138808"/><g transform="translate(30,20)"><circle cx="0" cy="0" r="5.5" fill="none" stroke="#000080" stroke-width="1"/><circle cx="0" cy="0" r="1.2" fill="#000080"/>${buildChakraSpokes(5.2)}</g></g></svg>`,
        ribbon: '<svg viewBox="0 0 42 18" fill="none"><path d="M2 9 Q12 2 22 9 T40 9" stroke="#FF9933" stroke-width="3" fill="none"/><path d="M2 12 Q12 5 22 12 T40 12" stroke="#FFFFFF" stroke-width="2.5" fill="none"/><path d="M2 15 Q12 8 22 15 T40 15" stroke="#138808" stroke-width="3" fill="none"/></svg>',
        balloon: '<svg viewBox="0 0 30 48" fill="none"><ellipse cx="15" cy="17" rx="12" ry="15.5" fill="CURRENT_FILL" stroke="rgba(0,0,128,0.18)" stroke-width="1"/><ellipse cx="11" cy="11" rx="3" ry="5" fill="rgba(255,255,255,0.45)"/><path d="M15 32.5 L12 36 H18 Z" fill="CURRENT_FILL"/><path d="M15 36 Q19 42 14 47" stroke="#64748B" stroke-width="1" fill="none"/></svg>',
        bird: '<svg viewBox="0 0 28 14" fill="none"><path d="M2 10 Q8 2 14 9 Q20 2 26 10" stroke="#1E3A8A" stroke-width="2.1" stroke-linecap="round"/></svg>',
        confetti: '<svg viewBox="0 0 18 10" fill="none"><rect x="1" y="1" width="16" height="8" rx="2" fill="CURRENT_FILL"/></svg>',
        petal: '<svg viewBox="0 0 20 14" fill="none"><path d="M2 7C6 1 14 1 18 7C14 13 6 13 2 7Z" fill="CURRENT_FILL" opacity="0.92"/></svg>'
    };

    const NEW_YEAR_SVGS = {
        brandStar: '<span class="ny-brand-star"><svg viewBox="0 0 28 28" fill="none"><polygon points="14,3 17,11 25,14 17,17 14,25 11,17 3,14 11,11" fill="#D4AF37" stroke="#F7E7CE" stroke-width="0.9"/></svg></span>',
        firework: '<svg viewBox="0 0 56 56" fill="none"><g stroke="CURRENT_STROKE1" stroke-linecap="round"><line x1="28" y1="5" x2="28" y2="14" stroke-width="1.6"/><line x1="28" y1="42" x2="28" y2="51" stroke-width="1.6"/><line x1="5" y1="28" x2="14" y2="28" stroke-width="1.6"/><line x1="42" y1="28" x2="51" y2="28" stroke-width="1.6"/><line x1="11.7" y1="11.7" x2="18.1" y2="18.1" stroke-width="1.4"/><line x1="37.9" y1="37.9" x2="44.3" y2="44.3" stroke-width="1.4"/><line x1="44.3" y1="11.7" x2="37.9" y2="18.1" stroke-width="1.4"/><line x1="18.1" y1="37.9" x2="11.7" y2="44.3" stroke-width="1.4"/></g><circle cx="28" cy="28" r="14" stroke="CURRENT_STROKE2" stroke-width="1.2" stroke-dasharray="2.5 5.5"/><circle cx="28" cy="28" r="3" fill="#FFF8F1"/><circle cx="28" cy="7" r="1.4" fill="CURRENT_STROKE1"/><circle cx="49" cy="28" r="1.4" fill="CURRENT_STROKE1"/><circle cx="28" cy="49" r="1.4" fill="CURRENT_STROKE1"/><circle cx="7" cy="28" r="1.4" fill="CURRENT_STROKE1"/></svg>',
        partyPopper: '<svg viewBox="0 0 64 64" fill="none"><path d="M12 50 L24 22 L42 40 Z" fill="#E87512" stroke="#D4AF37" stroke-width="1.8" stroke-linejoin="round"/><path d="M18 36 L33 43 M21 29 L38 38" stroke="#F7E7CE" stroke-width="2" stroke-linecap="round"/><ellipse cx="33" cy="31" rx="9" ry="4" transform="rotate(45 33 31)" fill="#49240F" stroke="#D4AF37" stroke-width="1.5"/><path d="M36 22 Q41 12 49 15" stroke="#D4AF37" stroke-width="2" stroke-linecap="round"/><path d="M40 27 Q52 24 55 31" stroke="#E87512" stroke-width="1.9" stroke-linecap="round"/><path d="M31 19 Q31 10 38 7" stroke="#F7E7CE" stroke-width="1.8" stroke-linecap="round"/><polygon points="48,7 49.5,11 53.5,12.5 49.5,14 48,18 46.5,14 42.5,12.5 46.5,11" fill="#D4AF37"/><circle cx="54" cy="22" r="2" fill="#E87512"/><circle cx="42" cy="18" r="1.6" fill="#D4AF37"/></svg>',
        goldStarsDuo: '<svg viewBox="0 0 54 54" fill="none"><polygon points="22,6 25.5,17 36.5,20.5 25.5,24 22,35 18.5,24 7.5,20.5 18.5,17" fill="#D4AF37" stroke="#F7E7CE" stroke-width="1"/><polygon points="40,28 42,34 48,36 42,38 40,44 38,38 32,36 38,34" fill="#E87512" stroke="#F7E7CE" stroke-width="0.9"/><circle cx="14" cy="40" r="2.2" fill="#D4AF37"/></svg>',
        partyBalloons: '<svg viewBox="0 0 60 72" fill="none"><ellipse cx="22" cy="24" rx="13" ry="16" fill="#D4AF37" stroke="#FFF8F1" stroke-width="1.3"/><ellipse cx="18" cy="18" rx="3" ry="5.5" fill="rgba(255,255,255,0.45)"/><ellipse cx="39" cy="29" rx="12" ry="15" fill="#49240F" stroke="#D4AF37" stroke-width="1.3"/><ellipse cx="35" cy="23" rx="2.6" ry="5" fill="rgba(247,231,206,0.35)"/><path d="M22 40 L19.5 44 H24.5 Z" fill="#D4AF37"/><path d="M39 44 L36.5 48 H41.5 Z" fill="#D4AF37"/><path d="M22 44 Q18 56 24 67" stroke="#C28D20" stroke-width="1.3" stroke-linecap="round"/><path d="M39 48 Q43 58 35 68" stroke="#C28D20" stroke-width="1.3" stroke-linecap="round"/></svg>',
        miniConfetti: '<svg viewBox="0 0 56 44" fill="none"><rect x="8" y="8" width="11" height="5" rx="2" transform="rotate(-24 8 8)" fill="#D4AF37"/><rect x="31" y="10" width="10" height="5" rx="2" transform="rotate(28 31 10)" fill="#E87512"/><polygon points="24,22 28,28 24,34 20,28" fill="#F7E7CE" stroke="#D4AF37" stroke-width="1"/><path d="M36 28 Q42 23 47 29" stroke="#D4AF37" stroke-width="2" stroke-linecap="round"/><circle cx="13" cy="30" r="2.5" fill="#E87512"/></svg>',
        partyHat: '<svg viewBox="0 0 60 68" fill="none"><polygon points="30,14 11,54 49,54" fill="#49240F" stroke="#D4AF37" stroke-width="1.8" stroke-linejoin="round"/><path d="M21 33 L39 33 M16 44 L44 44" stroke="#D4AF37" stroke-width="2.6" stroke-linecap="round"/><path d="M12 53 Q30 58 48 53" stroke="#E87512" stroke-width="3.4" stroke-linecap="round"/><circle cx="30" cy="11" r="5" fill="#E87512" stroke="#D4AF37" stroke-width="1.4"/><circle cx="26" cy="24" r="1.8" fill="#F7E7CE"/><circle cx="34" cy="39" r="1.8" fill="#F7E7CE"/></svg>',
        goldGiftBox: '<svg viewBox="0 0 60 60" fill="none"><rect x="11" y="24" width="38" height="27" rx="4" fill="#49240F" stroke="#D4AF37" stroke-width="1.6"/><rect x="9" y="17" width="42" height="9" rx="3" fill="#E87512" stroke="#D4AF37" stroke-width="1.5"/><rect x="27" y="17" width="6" height="34" fill="#D4AF37"/><path d="M30 17 C22 8 15 11 21 17 M30 17 C38 8 45 11 39 17" stroke="#D4AF37" stroke-width="2.2" stroke-linecap="round"/></svg>',
        miniSparkles: '<svg viewBox="0 0 54 54" fill="none"><polygon points="28,8 30.8,18.2 41,21 30.8,23.8 28,34 25.2,23.8 15,21 25.2,18.2" fill="#D4AF37"/><polygon points="14,34 15.6,39.4 21,41 15.6,42.6 14,48 12.4,42.6 7,41 12.4,39.4" fill="#E87512"/><circle cx="42" cy="38" r="2.2" fill="#F7E7CE" stroke="#D4AF37" stroke-width="1"/></svg>',
        starCorner: '<svg class="ny-corner-deco" viewBox="0 0 72 72" fill="none"><polygon points="36,16 39.5,32.5 56,36 39.5,39.5 36,56 32.5,39.5 16,36 32.5,32.5" fill="#D4AF37" opacity="0.58"/><circle cx="36" cy="36" r="3" fill="#FFF8F1" opacity="0.72"/></svg>',
        champagneCorner: '<svg class="ny-corner-deco" viewBox="0 0 72 72" fill="none"><circle cx="28" cy="28" r="2.2" fill="#D4AF37" opacity="0.55"/><circle cx="44" cy="24" r="1.6" fill="#F7E7CE" opacity="0.6"/><polygon points="36,18 38.2,28.8 49,31 38.2,33.2 36,44 33.8,33.2 23,31 33.8,28.8" fill="#F7E7CE" opacity="0.48"/></svg>',
        star: '<svg viewBox="0 0 24 24" fill="none"><polygon points="12,3 14.2,9.8 21,12 14.2,14.2 12,21 9.8,14.2 3,12 9.8,9.8" fill="CURRENT_FILL"/></svg>',
        ribbon: '<svg viewBox="0 0 42 18" fill="none"><path d="M2 9 Q12 2 22 9 T40 9" stroke="#D4AF37" stroke-width="2" fill="none"/></svg>',
        balloon: '<svg viewBox="0 0 30 48" fill="none"><ellipse cx="15" cy="17" rx="12" ry="15.5" fill="CURRENT_FILL" stroke="#F7E7CE" stroke-width="1"/></svg>',
        confetti: '<svg viewBox="0 0 12 6" fill="none"><rect x="1" y="1" width="10" height="4" rx="1.2" fill="CURRENT_FILL"/></svg>'
    };

    const FestivalEngine = {
        activeConfig: null,
        pollTimer: null,
        nyCountdownTimer: null,
        nySettleTimer: null,

        cleanup(root) {
            if (this.nyCountdownTimer) {
                clearInterval(this.nyCountdownTimer);
                this.nyCountdownTimer = null;
            }
            if (this.nySettleTimer) {
                clearTimeout(this.nySettleTimer);
                this.nySettleTimer = null;
            }
            const scope = root || document;
            const isDoc = scope === document;
            const targetRoot = isDoc ? document.documentElement : scope;

            if (isDoc) {
                document.body.classList.remove(
                    'jisa-fest-active',
                    'jisa-fest-desktop-off',
                    'jisa-fest-mobile-off',
                    'jisa-ny-mobile-off',
                    'jisa-content-protection',
                    'jisa-allow-over-content',
                    'jisa-reduce-motion',
                    'jisa-deco-hidden',
                    'jisa-deco-static',
                    'xmas-decor-on',
                    'xmas-sparkles-on',
                    'jisa-sankranti-active',
                    'ms-sunlight-on',
                    'jisa-vasant-active',
                    'vp-glow-on',
                    'jisa-shivratri-active',
                    'msv-aura-on',
                    'jisa-holi-active',
                    'holi-rainbow-on',
                    'jisa-rathyatra-active',
                    'ry-divine-on',
                    'jisa-rakhi-active',
                    'rb-glow-on',
                    'jisa-janmashtami-active',
                    'kj-aura-on',
                    'jisa-ganesh-active',
                    'gc-light-on',
                    'jisa-navratri-active',
                    'nv-lights-on',
                    'jisa-dussehra-active',
                    'ds-glow-on',
                    'jisa-diwali-active',
                    'dw-light-on',
                    'jisa-bhaidooj-active',
                    'bd-light-on',
                    'jisa-tulsi-active',
                    'tv-glow-on',
                    'jisa-republic-active',
                    'jisa-independence-active',
                    'pat-glow-on',
                    'jisa-newyear-active',
                    'ny-glow-on'
                );
            }

            targetRoot.removeAttribute('data-fest-speed');
            targetRoot.removeAttribute('data-fest-preset');
            targetRoot.removeAttribute('data-fest-density');
            targetRoot.removeAttribute('data-fest-intensity');
            targetRoot.removeAttribute('data-santa-speed');
            targetRoot.removeAttribute('data-lights-speed');
            targetRoot.removeAttribute('data-sparkle-intensity');
            targetRoot.removeAttribute('data-sankranti-size');
            targetRoot.removeAttribute('data-firki-speed');
            targetRoot.removeAttribute('data-vp-intensity');
            targetRoot.removeAttribute('data-msv-intensity');
            targetRoot.removeAttribute('data-holi-intensity');
            targetRoot.removeAttribute('data-holi-cloud-size');
            targetRoot.removeAttribute('data-ry-speed');
            targetRoot.removeAttribute('data-rb-rakhi-size');
            targetRoot.removeAttribute('data-rb-rot-speed');
            targetRoot.removeAttribute('data-rb-rotation');
            targetRoot.removeAttribute('data-kj-size');
            targetRoot.removeAttribute('data-gc-size');
            targetRoot.removeAttribute('data-nv-dandiya-speed');
            targetRoot.removeAttribute('data-nv-move');
            targetRoot.removeAttribute('data-nv-light');
            targetRoot.removeAttribute('data-ds-ravan-size');
            targetRoot.removeAttribute('data-ds-fire');
            targetRoot.removeAttribute('data-ds-fw');
            targetRoot.removeAttribute('data-ds-play');
            targetRoot.removeAttribute('data-dw-flame');
            targetRoot.removeAttribute('data-dw-light');
            targetRoot.removeAttribute('data-dw-rangoli-size');
            targetRoot.removeAttribute('data-dw-fw');
            targetRoot.removeAttribute('data-bd-thali-size');
            targetRoot.removeAttribute('data-bd-scene-size');
            targetRoot.removeAttribute('data-bd-particle');
            targetRoot.removeAttribute('data-tv-size');
            targetRoot.removeAttribute('data-tv-mandap');
            targetRoot.removeAttribute('data-tv-particle');
            targetRoot.removeAttribute('data-pat-flag');
            targetRoot.removeAttribute('data-pat-ribbon');
            targetRoot.removeAttribute('data-pat-bg');
            targetRoot.removeAttribute('data-ny-particle');
            targetRoot.removeAttribute('data-ny-fw');
            targetRoot.removeAttribute('data-ny-fw-intensity');
            targetRoot.style.removeProperty('--ny-text-color');

            [
                '#jisaFestStage',
                '#jisaFestSideLeft',
                '#jisaFestSideRight',
                '#jisaFestSantaMount',
                '#jisaFestNavLights',
                '#jisaFestBrandAccent',
                '#jisaFestBrandHat',
                '#jisaFestHeroBadge',
                '#jisaFestHeroSparkles',
                '#jisaFestHeroCornerLeft',
                '#jisaFestHeroCornerRight',
                '#jisaFestDividerLights',
                '#jisaFestFooterLights',
                '#jisaFestFooterCornerLeft',
                '#jisaFestFooterCornerRight',
                '#jisaFestFooterScene',
                '#jisaFestFooterGreeting'
            ].forEach((sel) => {
                scope.querySelectorAll(sel).forEach((el) => {
                    el.innerHTML = '';
                });
            });
        },

        buildLightsBarHtml(variant) {
            const colors = ['#B3262E', '#D6A64F', '#174C36', '#F4B942'];
            let bulbs = '';
            for (let i = 0; i < 24; i++) {
                const bg = colors[i % colors.length];
                const delay = ((i % 6) * 0.35).toFixed(2);
                bulbs += `<span class="fest-bulb" style="background:${bg};box-shadow:0 2px 8px ${bg};--fb-del:${delay}s;"></span>`;
            }

            return `
                <div class="fest-lights-bar fest-lights-bar--${variant}" aria-hidden="true">
                    <svg class="fest-lights-wire" viewBox="0 0 1200 26" preserveAspectRatio="none" fill="none">
                        <path d="M0 3 Q37.5 14 75 3 T150 3 T225 3 T300 3 T375 3 T450 3 T525 3 T600 3 T675 3 T750 3 T825 3 T900 3 T975 3 T1050 3 T1125 3 T1200 3" stroke="#174C36" stroke-width="1.4" stroke-opacity="0.68"/>
                    </svg>
                    <div class="fest-lights-bulbs">${bulbs}</div>
                </div>
            `;
        },

        buildBuntingHtml(count) {
            const colors = ['#EF4444', '#FACC15', '#0284C7', '#16A34A', '#F97316'];
            let flags = '';
            for (let i = 0; i < count; i++) {
                const c = colors[i % colors.length];
                const del = ((i % 5) * 0.25).toFixed(2);
                flags += `<span class="ms-bunting-flag" style="--ms-flag-color:${c};--ms-fdel:${del}s;"></span>`;
            }
            return `<div class="ms-bunting-strip" aria-hidden="true">${flags}</div>`;
        },

        buildPatangSvg(palette, showString, isLeftToRight) {
            const strPath = showString
                ? (isLeftToRight
                    ? '<path class="ms-kite-str" d="M24 34 Q-16 88 -48 148" fill="none" stroke="rgba(148,163,184,0.75)" stroke-width="1.35" stroke-linecap="round"/>'
                    : '<path class="ms-kite-str" d="M24 34 Q64 88 96 148" fill="none" stroke="rgba(148,163,184,0.75)" stroke-width="1.35" stroke-linecap="round"/>')
                : '';

            return `
                <svg viewBox="0 0 48 68" fill="none">
                    ${strPath}
                    <g class="ms-kite-bob">
                        <polygon points="24,2 44,24 24,48 4,24" fill="${palette.main}" stroke="${palette.border}" stroke-width="1.2"/>
                        <polygon points="24,2 44,24 24,24" fill="${palette.accent}" opacity="0.72"/>
                        <polygon points="4,24 24,24 24,48" fill="${palette.accent}" opacity="0.32"/>
                        <line x1="24" y1="2" x2="24" y2="48" stroke="#FFFBEB" stroke-width="1.2"/>
                        <path d="M5,24 Q24,14 43,24" fill="none" stroke="#FFFBEB" stroke-width="1.2"/>
                        <polygon points="24,48 16,59 32,59" fill="${palette.tail}"/>
                        <path class="ms-kite-tail" d="M24,59 Q30,63 23,67" fill="none" stroke="${palette.accent}" stroke-width="2" stroke-linecap="round"/>
                    </g>
                </svg>
            `;
        },

        buildSantaMarkup() {
            return `
            <div class="xmas-santa-layer" aria-hidden="true">
                <div class="xmas-santa-runner">
                    <div class="xmas-santa-sparkles"><span></span><span></span><span></span></div>
                    <svg class="xmas-santa-svg" viewBox="0 0 210 92" fill="none">
                        <path d="M22 76C34 84 148 84 176 74C185 71 191 63 187 56C184 52 179 54 179 59" stroke="#D6A64F" stroke-width="3.6" stroke-linecap="round"/>
                        <path d="M54 78V66M126 78V66" stroke="#D6A64F" stroke-width="3" stroke-linecap="round"/>
                        <path d="M36 44C40 62 56 68 84 68H146C160 68 170 60 172 48L154 44C144 50 130 50 116 46H74L48 34C40 32 35 37 36 44Z" fill="#B3262E" stroke="#D6A64F" stroke-width="2"/>
                        <circle cx="58" cy="40" r="11" fill="#174C36"/>
                        <rect x="65" y="34" width="14" height="12" rx="2" fill="#D6A64F"/>
                        <ellipse cx="105" cy="42" rx="14" ry="13" fill="#B3262E"/>
                        <rect x="92" y="42" width="26" height="4" fill="#26221F"/>
                        <circle cx="106" cy="24" r="8.5" fill="#FCD6BA"/>
                        <path d="M98 25C98 32 103 37 107 37C112 37 115 32 115 25Z" fill="#FFFFFF"/>
                        <path d="M97 20C99 10 110 7 118 14L114 20H97Z" fill="#B3262E"/>
                        <rect x="96" y="18.5" width="20" height="4" rx="2" fill="#FFFFFF"/>
                        <circle cx="119" cy="14" r="3" fill="#FFFFFF"/>
                        <g class="xmas-santa-arm"><path d="M115 36L129 24" stroke="#B3262E" stroke-width="5.5" stroke-linecap="round"/><circle cx="131" cy="22" r="3.4" fill="#FFFFFF"/></g>
                        <path d="M150 54L174 48" stroke="#D6A64F" stroke-width="1.3" stroke-dasharray="3 2"/>
                        <g transform="translate(168 32)">
                            <ellipse cx="18" cy="22" rx="11" ry="6.5" fill="#8C532B"/>
                            <path d="M25 18L30 9L36 11L32 17Z" fill="#8C532B"/>
                            <circle cx="35.5" cy="10.5" r="2.1" fill="#B3262E"/>
                            <path d="M29 9L27 2M31 8L34 2" stroke="#D6A64F" stroke-width="1.4" stroke-linecap="round"/>
                            <path d="M11 27L8 37M16 28L15 37M23 27L26 37M26 26L31 35" stroke="#8C532B" stroke-width="2.2" stroke-linecap="round"/>
                        </g>
                    </svg>
                </div>
            </div>`;
        },

        spawnParticles(stage, count, glyphs, colors, speedScale, isDriftingLarge) {
            const frag = document.createDocumentFragment();
            const baseDuration = 11;

            for (let i = 0; i < count; i++) {
                const el = document.createElement('span');
                el.className = 'fest-particle';
                el.textContent = glyphs[i % glyphs.length];
                el.style.color = colors[i % colors.length];

                const dur = Math.max(4, (baseDuration + ((i * 3) % 6)) * speedScale);
                const del = -1 * ((i * 1.8) % dur);
                const sizePx = isDriftingLarge ? (14 + ((i * 5) % 9)) : (7 + ((i * 4) % 8));
                const drift = ((i % 2 === 0 ? 1 : -1) * (isDriftingLarge ? (28 + (i % 24)) : (14 + (i % 18)))) + 'px';
                const op = (0.48 + ((i % 5) * 0.1)).toFixed(2);

                el.style.left = (((i * 37) + 4) % 96) + '%';
                el.style.fontSize = sizePx + 'px';
                el.style.setProperty('--fp-dur', dur.toFixed(2) + 's');
                el.style.setProperty('--fp-del', del.toFixed(2) + 's');
                el.style.setProperty('--fp-drift', drift);
                el.style.setProperty('--fp-op', op);

                frag.appendChild(el);
            }

            stage.appendChild(frag);
        },

        apply(config, root) {
            const scope = root || document;
            const isDoc = scope === document;
            const targetRoot = isDoc ? document.documentElement : scope;
            const g = Object.assign({
                particle_density: 'very_low',
                animation_intensity: 'very_low',
                animation_speed: 'slow',
                show_decorations: true,
                decorative_motion: 'static',
                content_protection: true,
                allow_over_content: false,
                mobile_animation: 'minimal',
                reduce_motion_support: true
            }, (config && config.global_controls) || {});

            const sysReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const reduced = Boolean(g.reduce_motion_support && sysReduced);

            this.cleanup(scope);
            if (isDoc) {
                this.activeConfig = config;
            }

            if (!config || !config.enabled || config.preset_key === 'none') {
                return;
            }

            const allowOver = Boolean(g.allow_over_content);
            const protectContent = !allowOver || Boolean(g.content_protection);
            const density = ['very_low', 'low', 'medium'].includes(g.particle_density) ? g.particle_density : 'very_low';
            const intensity = ['very_low', 'low', 'medium'].includes(g.animation_intensity)
                ? g.animation_intensity
                : (g.animation_intensity === 'normal' ? 'low' : 'very_low');
            const speedMode = g.animation_speed === 'normal' ? 'normal' : 'slow';
            const showDecos = g.show_decorations !== false;
            const decoStatic = g.decorative_motion !== 'animated';

            targetRoot.setAttribute('data-fest-density', density);
            targetRoot.setAttribute('data-fest-intensity', intensity);

            if (isDoc) {
                document.body.classList.toggle('jisa-content-protection', protectContent);
                document.body.classList.toggle('jisa-allow-over-content', allowOver);
                document.body.classList.toggle('jisa-reduce-motion', reduced);
                document.body.classList.toggle('jisa-deco-hidden', !showDecos);
                document.body.classList.toggle('jisa-deco-static', decoStatic);
                if (g.mobile_animation === 'off') {
                    document.body.classList.add('jisa-fest-mobile-off');
                }
            }

            if (config.preset_key === 'makar_sankranti') {
                this.applySankranti(config, scope, targetRoot, isDoc, reduced);
            } else if (config.preset_key === 'vasant_panchami') {
                this.applyVasantPanchami(config, scope, targetRoot, isDoc, reduced);
            } else if (config.preset_key === 'maha_shivratri') {
                this.applyMahaShivratri(config, scope, targetRoot, isDoc, reduced);
            } else if (config.preset_key === 'holi') {
                this.applyHoli(config, scope, targetRoot, isDoc, reduced);
            } else if (config.preset_key === 'rath_yatra') {
                this.applyRathYatra(config, scope, targetRoot, isDoc, reduced);
            } else if (config.preset_key === 'raksha_bandhan') {
                this.applyRakshaBandhan(config, scope, targetRoot, isDoc, reduced);
            } else if (config.preset_key === 'krishna_janmashtami') {
                this.applyJanmashtami(config, scope, targetRoot, isDoc, reduced);
            } else if (config.preset_key === 'ganesh_chaturthi') {
                this.applyGaneshChaturthi(config, scope, targetRoot, isDoc, reduced);
            } else if (config.preset_key === 'navratri') {
                this.applyNavratri(config, scope, targetRoot, isDoc, reduced);
            } else if (config.preset_key === 'dussehra') {
                this.applyDussehra(config, scope, targetRoot, isDoc, reduced);
            } else if (config.preset_key === 'diwali') {
                this.applyDiwali(config, scope, targetRoot, isDoc, reduced);
            } else if (config.preset_key === 'bhai_dooj') {
                this.applyBhaiDooj(config, scope, targetRoot, isDoc, reduced);
            } else if (config.preset_key === 'tulsi_vivah') {
                this.applyTulsiVivah(config, scope, targetRoot, isDoc, reduced);
            } else if (config.preset_key === 'republic_day') {
                this.applyRepublicDay(config, scope, targetRoot, isDoc, reduced);
            } else if (config.preset_key === 'independence_day') {
                this.applyIndependenceDay(config, scope, targetRoot, isDoc, reduced);
            } else if (config.preset_key === 'new_year') {
                this.applyNewYear(config, scope, targetRoot, isDoc, reduced);
            } else {
                this.applyChristmas(config, scope, targetRoot, isDoc, reduced);
            }

            if (speedMode === 'slow') {
                targetRoot.setAttribute('data-fest-speed', 'slow');
            }
            this.enforceGlobalContentProtection(config, scope, targetRoot, isDoc, g, reduced);
            this.renderUnifiedHeroBadge(config, scope);
        },

        enforceGlobalContentProtection(config, scope, targetRoot, isDoc, g, reduced) {
            if (isDoc && g.mobile_animation === 'off') {
                document.body.classList.add('jisa-fest-mobile-off');
            }

            const stage = scope.querySelector('#jisaFestStage') || scope.querySelector('.jisa-fest-stage');
            if (!stage) return;

            const vw = isDoc ? window.innerWidth : 520;
            const isMobile = vw < 768;
            const isTablet = vw >= 768 && vw < 1024;

            if (reduced || (isDoc && isMobile && g.mobile_animation === 'off')) {
                stage.innerHTML = '';
                return;
            }

            const allowOver = Boolean(g.allow_over_content);
            const protectContent = !allowOver || Boolean(g.content_protection);
            const density = ['very_low', 'low', 'medium'].includes(g.particle_density) ? g.particle_density : 'very_low';
            const intensity = ['very_low', 'low', 'medium'].includes(g.animation_intensity)
                ? g.animation_intensity
                : (g.animation_intensity === 'normal' ? 'low' : 'very_low');
            const speedMode = g.animation_speed === 'normal' ? 'normal' : 'slow';
            const decoStatic = g.decorative_motion !== 'animated';

            const desktopBudget = { very_low: 5, low: 6, medium: 8 }[density] || 5;
            const tabletBudget = { very_low: 3, low: 4, medium: 5 }[density] || 3;
            const mobileBudget = { very_low: 2, low: 2, medium: 3 }[density] || 2;
            const budget = isDoc ? (isMobile ? mobileBudget : (isTablet ? tabletBudget : desktopBudget)) : Math.min(desktopBudget, 4);

            // Enforce static mode on edge kites / corner Rakhis under global static setting or content protection
            if (decoStatic || (protectContent && !allowOver)) {
                stage.querySelectorAll('.ms-kite-wrap--subtle').forEach((n) => {
                    n.classList.remove('ms-kite-wrap--subtle');
                    n.classList.add('ms-kite-wrap--static');
                });
                if (decoStatic) {
                    stage.querySelectorAll('.rb-rakhi-float--subtle').forEach((n) => {
                        n.classList.remove('rb-rakhi-float--subtle');
                        n.classList.add('rb-rakhi-float--static');
                    });
                }
            }

            // Remove heavy/large center clouds under content protection
            if (protectContent && !allowOver) {
                stage.querySelectorAll('.holi-powder-cloud').forEach((n) => n.remove());
            }

            // Round-robin keep a balanced representative sample up to `budget` across effect classes
            const children = Array.from(stage.children);
            if (children.length > budget) {
                const buckets = new Map();
                children.forEach((el) => {
                    const key = (el.classList && el.classList[0]) || 'particle';
                    if (!buckets.has(key)) buckets.set(key, []);
                    buckets.get(key).push(el);
                });

                const keepSet = new Set();
                const keys = Array.from(buckets.keys());
                let round = 0;
                while (keepSet.size < budget) {
                    let addedThisRound = false;
                    for (let k = 0; k < keys.length && keepSet.size < budget; k++) {
                        const list = buckets.get(keys[k]);
                        if (round < list.length) {
                            keepSet.add(list[round]);
                            addedThisRound = true;
                        }
                    }
                    if (!addedThisRound) break;
                    round++;
                }

                children.forEach((el) => {
                    if (!keepSet.has(el)) {
                        el.remove();
                    }
                });
            }

            const remaining = Array.from(stage.children);
            const intensityOpacity = { very_low: '0.42', low: '0.58', medium: '0.72' }[intensity] || '0.42';

            if (protectContent && !allowOver) {
                const edgeXSlots = isMobile
                    ? ['1.2%', '92.5%', '2.8%']
                    : (isTablet ? ['1.2%', '93%', '3.2%', '95.2%', '2%'] : ['1.5%', '93.5%', '3.6%', '95.4%', '5.2%', '91.6%', '2.4%', '96.6%']);
                const verticalEdgeSlots = ['12%', '76%', '24%', '84%', '16%', '68%', '32%', '80%'];

                remaining.forEach((el, idx) => {
                    const keepPos = el.dataset && el.dataset.festKeepPos === '1';
                    el.style.left = edgeXSlots[idx % edgeXSlots.length];
                    el.style.right = 'auto';
                    if (!keepPos && el.style.top && el.style.top !== 'auto' && !el.style.top.startsWith('-')) {
                        el.style.top = verticalEdgeSlots[idx % verticalEdgeSlots.length];
                    }
                    el.style.setProperty('--fp-drift', '6px');
                    el.style.setProperty('--vp-drift', '6px');
                    el.style.setProperty('--holi-drift', '6px');
                    el.style.setProperty('--ry-drift', '6px');
                    el.style.setProperty('--fp-op', intensityOpacity);

                    if (speedMode === 'slow') {
                        ['--fp-dur', '--vp-dur', '--vp-gdur', '--holi-pdur', '--holi-sdur', '--dw-ddur', '--msv-sdur', '--ry-sdur'].forEach((prop) => {
                            const cur = parseFloat(el.style.getPropertyValue(prop));
                            if (cur && cur < 12) {
                                el.style.setProperty(prop, Math.min(22, cur * 1.45).toFixed(2) + 's');
                            }
                        });
                    }
                });
            }
        },

        renderUnifiedHeroBadge(config, scope) {
            const heroBadge = scope.querySelector('#jisaFestHeroBadge');
            if (!heroBadge) return;

            const b = config.badge || {};
            if (b.enabled === false) {
                heroBadge.innerHTML = '';
                return;
            }

            const preset = config.preset_key || 'christmas';
            const theme = b.resolved_theme || (b.theme && b.theme !== 'auto' ? b.theme : preset);
            const fallbackName = (config.festival && config.festival.name) || preset.replace(/_/g, ' ');
            const rawText = (b.greeting_text || (config.festival && config.festival.greeting_badge) || (`HAPPY ${fallbackName.toUpperCase()}`)).trim();
            const label = b.display_name || fallbackName;

            // Preserve compact New Year countdown in hero ONLY if admin set message_position to hero/both and countdown is active
            const existingCountdown = preset === 'new_year'
                ? heroBadge.querySelector('.js-ny-countdown')
                : null;
            const countdownHtml = existingCountdown ? existingCountdown.outerHTML : '';

            heroBadge.innerHTML = `<div class="fest-badge-pill fest-badge-pill--unified fest-badge-theme--${this.escapeHtml(theme)}" role="status" aria-label="${this.escapeHtml(label)} - ${this.escapeHtml(rawText)}"><span class="fest-badge-star" aria-hidden="true">&#10022;</span><span class="fest-badge-text">${this.escapeHtml(rawText)}</span></div>${countdownHtml}`;
        },

        applyChristmas(config, scope, targetRoot, isDoc, reduced) {
            const s = config.settings || {};
            const ef = s.effects || {
                snowfall: true,
                santa: true,
                tree: true,
                lights: true,
                floating_snowflakes: true,
                golden_stars: true,
                gift_boxes: true,
                wreath: true,
                sparkles: true,
                decorative_elements: true
            };

            targetRoot.style.setProperty('--fest-primary', '#B3262E');
            targetRoot.style.setProperty('--fest-secondary', '#174C36');
            targetRoot.style.setProperty('--fest-accent', '#D6A64F');
            targetRoot.setAttribute('data-fest-speed', s.speed || 'medium');
            targetRoot.setAttribute('data-santa-speed', s.santa_speed || 'medium');
            targetRoot.setAttribute('data-lights-speed', s.lights_speed || 'medium');
            targetRoot.setAttribute('data-sparkle-intensity', s.sparkle_intensity || 'medium');
            targetRoot.setAttribute('data-fest-preset', ef.decorative_elements ? 'christmas' : 'christmas-minimal');

            if (isDoc) {
                document.body.classList.add('jisa-fest-active');
                if (ef.sparkles) document.body.classList.add('xmas-sparkles-on');
                if (s.desktop_enabled === false) document.body.classList.add('jisa-fest-desktop-off');
                if (s.mobile_enabled === false) document.body.classList.add('jisa-fest-mobile-off');
            }

            if (reduced) return;

            const isSmall = isDoc ? window.innerWidth < 768 : false;
            const baseCount = parseInt(s.particle_count, 10) || 26;
            const intensityFactor = s.intensity === 'high' ? 1.25 : (s.intensity === 'low' ? 0.55 : 1);
            const speedScale = s.speed === 'fast' ? 0.62 : (s.speed === 'slow' ? 1.45 : 1);
            const maxCap = isDoc ? (isSmall ? 18 : 65) : 28;
            const stage = scope.querySelector('#jisaFestStage') || scope.querySelector('.jisa-fest-stage');

            if (stage) {
                if (ef.snowfall) {
                    const snowCount = Math.max(4, Math.min(maxCap, Math.round(baseCount * intensityFactor)));
                    this.spawnParticles(stage, snowCount, ['\u2744', '\u2022', '\u2746'], ['#FFFFFF', '#FFFFFF', '#FFF8F1'], speedScale, false);
                }

                if (ef.floating_snowflakes) {
                    const floatCount = Math.max(3, Math.min(18, Math.round((baseCount * 0.35) * intensityFactor)));
                    this.spawnParticles(stage, floatCount, ['\u2745', '\u2744'], ['#FFFFFF'], speedScale * 1.35, true);
                }

                if (ef.golden_stars) {
                    const starScale = (s.sparkle_intensity === 'high' ? 1.4 : (s.sparkle_intensity === 'low' ? 0.55 : 1));
                    const starCount = Math.max(3, Math.min(20, Math.round(8 * starScale * intensityFactor)));
                    this.spawnParticles(stage, starCount, ['\u2726', '\u2727'], ['#D6A64F', '#FDE047'], speedScale * 1.15, false);
                }
            }

            const santaMount = scope.querySelector('#jisaFestSantaMount');
            if (santaMount && ef.santa) {
                santaMount.innerHTML = this.buildSantaMarkup();
            }

            if (ef.tree) {
                const heroRight = scope.querySelector('#jisaFestHeroCornerRight');
                if (heroRight) heroRight.innerHTML = XMAS_SVGS.tree;

                const footerLeft = scope.querySelector('#jisaFestFooterCornerLeft');
                if (footerLeft) footerLeft.innerHTML = XMAS_SVGS.tree;
            }

            if (ef.lights) {
                const navLights = scope.querySelector('#jisaFestNavLights');
                if (navLights) navLights.innerHTML = this.buildLightsBarHtml('navbar');

                const dividerLights = scope.querySelector('#jisaFestDividerLights');
                if (dividerLights) dividerLights.innerHTML = this.buildLightsBarHtml('divider');

                const footerLights = scope.querySelector('#jisaFestFooterLights');
                if (footerLights) footerLights.innerHTML = this.buildLightsBarHtml('footer');
            }

            if (ef.gift_boxes) {
                const heroLeft = scope.querySelector('#jisaFestHeroCornerLeft');
                if (heroLeft) heroLeft.innerHTML = XMAS_SVGS.gifts;

                const footerRight = scope.querySelector('#jisaFestFooterCornerRight');
                if (footerRight) footerRight.innerHTML = XMAS_SVGS.gifts;
            }

            if (ef.wreath) {
                const brandAccent = scope.querySelector('#jisaFestBrandAccent');
                if (brandAccent) brandAccent.innerHTML = XMAS_SVGS.wreath;
            }

            if (ef.sparkles) {
                const sparkFactor = s.sparkle_intensity || 'medium';
                const heroSparkles = scope.querySelector('#jisaFestHeroSparkles');
                if (heroSparkles) {
                    const count = sparkFactor === 'high' ? 4 : (sparkFactor === 'low' ? 2 : 3);
                    let html = '';
                    for (let i = 0; i < count; i++) {
                        html += `<span class="xmas-star-spark" style="--xmas-delay:${(i * 0.7).toFixed(1)}s;font-size:${12 + (i % 3) * 3}px;color:${i % 2 === 0 ? '#D6A64F' : '#B3262E'};">&#10022;</span>`;
                    }
                    heroSparkles.innerHTML = html;
                }
            }

            if (ef.decorative_elements) {
                const brandHat = scope.querySelector('#jisaFestBrandHat');
                if (brandHat) brandHat.innerHTML = XMAS_SVGS.santaHat;

                const heroBadge = scope.querySelector('#jisaFestHeroBadge');
                if (heroBadge) {
                    const badgeText = (config.festival && config.festival.greeting_badge) || 'MERRY CHRISTMAS';
                    heroBadge.innerHTML = `<div class="fest-badge-pill"><span>&#10022;</span><span>${this.escapeHtml(badgeText)}</span></div>`;
                }

                const footerGreeting = scope.querySelector('#jisaFestFooterGreeting');
                if (footerGreeting) {
                    const msg = (config.festival && config.festival.greeting_message) || 'May Your Home Shine with Joy, Warmth & Happiness. Merry Christmas from JISA DECOR!';
                    footerGreeting.innerHTML = `<div class="fest-footer-greeting"><span style="color:#D6A64F;margin:0 6px;">&#10022;</span>${this.escapeHtml(msg)}<span style="color:#D6A64F;margin:0 6px;">&#10022;</span></div>`;
                }
            }
        },

        applySankranti(config, scope, targetRoot, isDoc, reduced) {
            const ms = config.sankranti_settings || {};
            const size = ms.animation_size || 'medium';
            const speed = ms.speed || 'slow';
            const firkiSpeed = ms.firki_speed || 'slow';
            const kiteMode = ms.kite_mode === 'subtle' ? 'subtle' : 'static';
            const kiteMovement = Boolean(ms.kite_movement);
            const useSubtleMotion = !reduced && kiteMode === 'subtle' && kiteMovement;

            targetRoot.style.setProperty('--fest-primary', '#F59E0B');
            targetRoot.style.setProperty('--fest-secondary', '#0284C7');
            targetRoot.style.setProperty('--fest-accent', '#EF4444');
            targetRoot.style.setProperty('--ms-swing-deg', '3deg');
            targetRoot.setAttribute('data-fest-speed', speed);
            targetRoot.setAttribute('data-fest-preset', 'makar_sankranti');
            targetRoot.setAttribute('data-sankranti-size', size);
            targetRoot.setAttribute('data-firki-speed', firkiSpeed);

            if (isDoc) {
                document.body.classList.add('jisa-fest-active', 'jisa-sankranti-active');
                if (ms.sunlight_sky) document.body.classList.add('ms-sunlight-on');
                if (ms.desktop_enabled === false) document.body.classList.add('jisa-fest-desktop-off');
                if (ms.mobile_enabled === false) document.body.classList.add('jisa-fest-mobile-off');
            }

            if (!reduced) {
                const vw = isDoc ? window.innerWidth : 1280;
                const isMobile = vw < 768;
                const isTablet = vw >= 768 && vw < 1024;
                const stage = scope.querySelector('#jisaFestStage') || scope.querySelector('.jisa-fest-stage');

                if (stage && ms.flying_kites) {
                    const frag = document.createDocumentFragment();
                    const dQty = ['very_low', 'low', 'medium'].includes(ms.desktop_kite_quantity) ? ms.desktop_kite_quantity : 'low';
                    const mQty = ['very_low', 'low', 'medium'].includes(ms.mobile_kite_quantity) ? ms.mobile_kite_quantity : 'very_low';

                    let kiteCount;
                    if (isMobile) {
                        kiteCount = mQty === 'very_low' ? 1 : 2;
                    } else if (isTablet) {
                        kiteCount = dQty === 'very_low' ? 2 : 3;
                    } else {
                        kiteCount = dQty === 'very_low' ? 2 : (dQty === 'medium' ? 6 : 4);
                    }

                    // Fixed non-overlapping outer background edge slots (strictly behind .container content)
                    const outerSlots = isMobile
                        ? [
                            { left: '84%', top: '13%', tilt: '10deg', dir: 'rl', rightSide: true },
                            { left: '3%', top: '80%', tilt: '-10deg', dir: 'lr', rightSide: false },
                        ]
                        : [
                            { left: '1.2%', top: '16%', tilt: '-12deg', dir: 'lr', rightSide: false },
                            { left: '94.5%', top: '18%', tilt: '12deg', dir: 'rl', rightSide: true },
                            { left: '1.5%', top: '52%', tilt: '-8deg', dir: 'lr', rightSide: false },
                            { left: '94%', top: '54%', tilt: '9deg', dir: 'rl', rightSide: true },
                            { left: '1.5%', top: '76%', tilt: '-10deg', dir: 'lr', rightSide: false },
                            { left: '94.2%', top: '78%', tilt: '11deg', dir: 'rl', rightSide: true },
                        ];

                    // Keep movement OFF on mobile by default & during static mode
                    const applyMotionClass = (!isMobile && useSubtleMotion) ? 'ms-kite-wrap--subtle' : 'ms-kite-wrap--static';

                    for (let k = 0; k < kiteCount; k++) {
                        const slot = outerSlots[k % outerSlots.length];
                        const palette = SANKRANTI_PALETTES[k % SANKRANTI_PALETTES.length];
                        const wrap = document.createElement('div');
                        wrap.className = `ms-kite-wrap ${applyMotionClass}`;
                        wrap.innerHTML = this.buildPatangSvg(palette, ms.kite_strings !== false, !slot.rightSide);
                        wrap.style.left = slot.left;
                        wrap.style.top = slot.top;
                        wrap.style.setProperty('--ms-tilt', slot.tilt);
                        if (applyMotionClass === 'ms-kite-wrap--subtle') {
                            wrap.style.setProperty('--ms-dur', (6.5 + (k % 3) * 1.2) + 's');
                            wrap.style.setProperty('--ms-del', (k * 0.6).toFixed(1) + 's');
                            wrap.style.setProperty('--ms-bob-dur', (4.4 + (k % 2) * 0.8) + 's');
                        }
                        frag.appendChild(wrap);
                    }

                    stage.appendChild(frag);
                }

                // Keep Firki near the footer decoration with slow subtle rotation
                if (ms.rotating_firki) {
                    const footerLeft = scope.querySelector('#jisaFestFooterCornerLeft');
                    if (footerLeft) footerLeft.innerHTML = SANKRANTI_SVGS.firkiCorner;
                }

                // Subtle Badge in Hero (never blocking headings)
                if (ms.festival_decorations) {
                    const heroBadge = scope.querySelector('#jisaFestHeroBadge');
                    if (heroBadge) {
                        heroBadge.innerHTML = '<div class="fest-badge-pill fest-badge-pill--sankranti"><span>&#129665;</span><span>HAPPY MAKAR SANKRANTI</span></div>';
                    }
                }

                // Sunlight & Sky Effects behind hero background
                if (ms.sunlight_sky) {
                    const heroSparkles = scope.querySelector('#jisaFestHeroSparkles');
                    if (heroSparkles) {
                        heroSparkles.innerHTML = '<span class="ms-hero-sun" aria-hidden="true"></span>';
                    }
                }
            }

            // Special Rooftop Boy & Firki Footer Scene (away from footer contact links & text)
            if (ms.footer_decoration || ms.rooftop_boy) {
                const mount = scope.querySelector('#jisaFestFooterScene');
                const tpl = scope.querySelector('#tplMakarSankrantiFooter') || document.getElementById('tplMakarSankrantiFooter');
                if (mount && tpl) {
                    mount.innerHTML = '';
                    mount.appendChild(tpl.content.cloneNode(true));
                    const scene = mount.querySelector('.ms-footer-scene');
                    if (scene) {
                        if (!ms.sunlight_sky) scene.classList.add('ms-no-sun');
                        if (!ms.floating_clouds) scene.classList.add('ms-no-clouds');
                        if (!ms.flying_birds) scene.classList.add('ms-no-birds');
                        if (!ms.flying_kites) scene.classList.add('ms-no-kites');
                        if (!ms.rooftop_boy) scene.classList.add('ms-no-boy');
                        if (!ms.rotating_firki) scene.classList.add('ms-no-firki');
                        if (!ms.kite_strings) scene.classList.add('ms-no-strings');
                        if (!ms.festival_decorations) scene.classList.add('ms-no-deco');
                        if (!ms.footer_decoration) scene.classList.add('ms-boy-only');
                    }
                }
            }

            // Footer Greeting Strip
            if (ms.show_footer_message !== false) {
                const footerGreeting = scope.querySelector('#jisaFestFooterGreeting');
                if (footerGreeting) {
                    const msg = ms.footer_message || 'Fly High, Celebrate Joy – Happy Makar Sankranti!';
                    footerGreeting.innerHTML = `<div class="fest-footer-greeting fest-footer-greeting--sankranti"><span style="color:#EA580C;margin:0 6px;">&#129665;</span>${this.escapeHtml(msg)}<span style="color:#0284C7;margin:0 6px;">&#10022;</span></div>`;
                }
            }
        },

        buildVpGarlandHtml(count) {
            const colors = ['#FACC15', '#FFFFFF', '#F59E0B', '#FEF08A'];
            let nodes = '';
            for (let i = 0; i < count; i++) {
                nodes += `<span class="vp-toran-flower" style="--vp-fl-c:${colors[i % colors.length]};"></span>`;
            }
            return `<div class="vp-garland-strip" aria-hidden="true">${nodes}</div>`;
        },

        applyVasantPanchami(config, scope, targetRoot, isDoc, reduced) {
            const vp = config.vasant_panchami_settings || {};
            if (vp.enabled === false) {
                return;
            }

            const speed = vp.speed || 'medium';
            const density = vp.petal_density || 'medium';
            const intensity = vp.intensity || 'medium';

            targetRoot.style.setProperty('--fest-primary', '#EAB308');
            targetRoot.style.setProperty('--fest-secondary', '#FFFDF5');
            targetRoot.style.setProperty('--fest-accent', '#D97706');
            targetRoot.setAttribute('data-fest-speed', speed);
            targetRoot.setAttribute('data-fest-preset', 'vasant_panchami');
            targetRoot.setAttribute('data-vp-intensity', intensity);

            if (isDoc) {
                document.body.classList.add('jisa-fest-active', 'jisa-vasant-active');
                if (vp.golden_particles !== false) document.body.classList.add('vp-glow-on');
                if (vp.desktop_enabled === false) document.body.classList.add('jisa-fest-desktop-off');
                if (vp.mobile_enabled === false) document.body.classList.add('jisa-fest-mobile-off');
            }

            if (!reduced) {
                const isSmall = isDoc ? window.innerWidth < 768 : false;
                const speedScale = speed === 'fast' ? 0.65 : (speed === 'slow' ? 1.48 : 1);
                const intensityFactor = intensity === 'high' ? 1.3 : (intensity === 'low' ? 0.6 : 1);
                const basePetals = density === 'high' ? 28 : (density === 'low' ? 12 : 20);
                const stage = scope.querySelector('#jisaFestStage') || scope.querySelector('.jisa-fest-stage');

                if (stage) {
                    const frag = document.createDocumentFragment();

                    // 1. Floating Yellow Marigold Petals & Yellow/White Flowers
                    if (vp.falling_petals !== false) {
                        const maxCap = isDoc ? (isSmall ? 12 : 36) : 16;
                        const total = Math.max(4, Math.min(maxCap, Math.round(basePetals * intensityFactor)));
                        const petalColors = ['#FACC15', '#F59E0B', '#FDE047', '#FFFFFF'];

                        for (let i = 0; i < total; i++) {
                            const isBloom = i % 4 === 0;
                            const el = document.createElement('span');
                            el.className = isBloom ? 'vp-flower' : 'vp-petal';
                            const color = petalColors[i % petalColors.length];
                            const template = isBloom ? VASANT_SVGS.flower : VASANT_SVGS.petal;
                            el.innerHTML = template.replaceAll('CURRENT_FILL', color);

                            const dur = Math.max(5.5, (11 + ((i * 2.3) % 6)) * speedScale);
                            const del = -1 * ((i * 1.9) % dur);
                            const sizePx = isBloom ? (15 + ((i * 3) % 7)) : (12 + ((i * 3) % 6));
                            const drift = ((i % 2 === 0 ? 1 : -1) * (20 + (i % 22))) + 'px';

                            el.style.left = (((i * 31) + 5) % 94) + '%';
                            el.style.width = sizePx + 'px';
                            el.style.setProperty('--vp-dur', dur.toFixed(2) + 's');
                            el.style.setProperty('--vp-del', del.toFixed(2) + 's');
                            el.style.setProperty('--vp-drift', drift);
                            el.style.setProperty('--vp-op', (0.68 + ((i % 4) * 0.08)).toFixed(2));
                            frag.appendChild(el);
                        }
                    }

                    // 2. Gentle Golden Glowing Particles
                    if (vp.golden_particles !== false) {
                        const pCount = isDoc ? (isSmall ? 8 : Math.round(18 * intensityFactor)) : 10;
                        for (let p = 0; p < pCount; p++) {
                            const orb = document.createElement('span');
                            orb.className = 'vp-gold-particle';
                            const sz = 6 + ((p * 3) % 9);
                            const gd = (4 + (p % 4) * 1.1) * speedScale;
                            orb.style.width = sz + 'px';
                            orb.style.height = sz + 'px';
                            orb.style.left = (((p * 23) + 6) % 92) + '%';
                            orb.style.top = (((p * 19) + 8) % 86) + '%';
                            orb.style.setProperty('--vp-gdur', gd.toFixed(2) + 's');
                            orb.style.setProperty('--vp-gdel', (-1 * ((p * 0.8) % gd)).toFixed(2) + 's');
                            frag.appendChild(orb);
                        }
                    }

                    // 3. Subtle Animated Butterflies
                    if (vp.butterflies !== false) {
                        const bCount = isDoc ? (isSmall ? 2 : (intensity === 'high' ? 5 : 3)) : 2;
                        const bfColors = ['#FDE047', '#FACC15', '#FFFDF5'];
                        for (let b = 0; b < bCount; b++) {
                            const bf = document.createElement('div');
                            bf.className = 'vp-butterfly ' + (b % 2 === 0 ? 'vp-butterfly--lr' : 'vp-butterfly--rl');
                            bf.innerHTML = VASANT_SVGS.butterfly.replaceAll('CURRENT_FILL', bfColors[b % bfColors.length]);
                            const bdur = (18 + b * 4) * speedScale;
                            bf.style.top = (14 + ((b * 18) % 56)) + '%';
                            bf.style.setProperty('--vp-bdur', bdur.toFixed(1) + 's');
                            bf.style.setProperty('--vp-bdel', (-1 * ((b * 4.5) % bdur)).toFixed(1) + 's');
                            frag.appendChild(bf);
                        }
                    }

                    stage.appendChild(frag);
                }

                // Soft Yellow Glow & Decorative Floral Accents
                if (vp.golden_particles !== false) {
                    const brandAccent = scope.querySelector('#jisaFestBrandAccent');
                    if (brandAccent) brandAccent.innerHTML = VASANT_SVGS.lotusIcon;

                    const heroSparkles = scope.querySelector('#jisaFestHeroSparkles');
                    if (heroSparkles) heroSparkles.innerHTML = '<span class="vp-hero-glow" aria-hidden="true"></span>';

                    const navLights = scope.querySelector('#jisaFestNavLights');
                    if (navLights) navLights.innerHTML = this.buildVpGarlandHtml(isDoc ? 26 : 14);

                    const dividerLights = scope.querySelector('#jisaFestDividerLights');
                    if (dividerLights) dividerLights.innerHTML = this.buildVpGarlandHtml(22);

                    const footerLights = scope.querySelector('#jisaFestFooterLights');
                    if (footerLights) footerLights.innerHTML = this.buildVpGarlandHtml(26);
                }

                if (vp.footer_decoration !== false) {
                    const heroLeft = scope.querySelector('#jisaFestHeroCornerLeft');
                    if (heroLeft) heroLeft.innerHTML = VASANT_SVGS.cornerLotus;

                    const heroRight = scope.querySelector('#jisaFestHeroCornerRight');
                    if (heroRight) heroRight.innerHTML = VASANT_SVGS.cornerLotus;

                    const footerLeft = scope.querySelector('#jisaFestFooterCornerLeft');
                    if (footerLeft) footerLeft.innerHTML = VASANT_SVGS.cornerLotus;
                }
            }

            // 4. Special Saraswati Puja Footer Scene
            if (vp.footer_animation !== false) {
                const mount = scope.querySelector('#jisaFestFooterScene');
                const tpl = scope.querySelector('#tplVasantPanchamiFooter') || document.getElementById('tplVasantPanchamiFooter');
                if (mount && tpl) {
                    mount.innerHTML = '';
                    mount.appendChild(tpl.content.cloneNode(true));
                    const scene = mount.querySelector('.vp-footer-scene');
                    if (scene) {
                        if (vp.falling_petals === false) scene.classList.add('vp-no-petals');
                        if (vp.golden_particles === false) scene.classList.add('vp-no-particles');
                        if (vp.footer_decoration === false) scene.classList.add('vp-no-deco');
                    }
                }
            }

            // 5. Optional Festive Message (Hero / Footer / Both)
            if (vp.show_message !== false) {
                const pos = vp.message_position || 'footer';
                const title = this.escapeHtml(vp.message_title || 'Happy Vasant Panchami');
                const subtitle = this.escapeHtml(vp.message_subtitle || 'Celebrating Knowledge, Wisdom & New Beginnings');

                if (pos === 'hero' || pos === 'both') {
                    const heroBadge = scope.querySelector('#jisaFestHeroBadge');
                    if (heroBadge) {
                        heroBadge.innerHTML = `<div class="fest-badge-pill fest-badge-pill--vasant"><span>&#10022; ${title}</span><span class="vp-msg-sub">${subtitle}</span></div>`;
                    }
                }

                if (pos === 'footer' || pos === 'both') {
                    const footerGreeting = scope.querySelector('#jisaFestFooterGreeting');
                    if (footerGreeting) {
                        footerGreeting.innerHTML = `<div class="fest-footer-greeting fest-footer-greeting--vasant"><span style="color:#D97706;margin-right:6px;">&#10022;</span><span class="vp-greet-title">${title}</span><span class="vp-greet-sub">&mdash; ${subtitle}</span><span style="color:#D97706;margin-left:6px;">&#10022;</span></div>`;
                    }
                }
            }
        },

        buildMsvNavStarsHtml(count) {
            const colors = ['#F59E0B', '#FEF08A', '#A78BFA', '#FFFDF7'];
            let stars = '';
            for (let i = 0; i < count; i++) {
                stars += `<span class="msv-nav-dot" style="--msv-dot-c:${colors[i % colors.length]};">&#10022;</span>`;
            }
            return `<div class="msv-nav-stars" aria-hidden="true">${stars}</div>`;
        },

        applyMahaShivratri(config, scope, targetRoot, isDoc, reduced) {
            const msv = config.maha_shivratri_settings || {};
            if (msv.enabled === false) {
                return;
            }

            const speed = msv.speed || 'medium';
            const density = msv.particle_density || 'medium';
            const intensity = msv.intensity || 'medium';

            targetRoot.style.setProperty('--fest-primary', '#0F172A');
            targetRoot.style.setProperty('--fest-secondary', '#312E81');
            targetRoot.style.setProperty('--fest-accent', '#F59E0B');
            targetRoot.setAttribute('data-fest-speed', speed);
            targetRoot.setAttribute('data-fest-preset', 'maha_shivratri');
            targetRoot.setAttribute('data-msv-intensity', intensity);

            if (isDoc) {
                document.body.classList.add('jisa-fest-active', 'jisa-shivratri-active');
                if (msv.divine_aura !== false) document.body.classList.add('msv-aura-on');
                if (msv.desktop_enabled === false) document.body.classList.add('jisa-fest-desktop-off');
                if (msv.mobile_enabled === false) document.body.classList.add('jisa-fest-mobile-off');
            }

            if (!reduced) {
                const isSmall = isDoc ? window.innerWidth < 768 : false;
                const speedScale = speed === 'fast' ? 0.65 : (speed === 'slow' ? 1.5 : 1);
                const intensityFactor = intensity === 'high' ? 1.3 : (intensity === 'low' ? 0.6 : 1);
                const baseDensity = density === 'high' ? 24 : (density === 'low' ? 10 : 16);
                const stage = scope.querySelector('#jisaFestStage') || scope.querySelector('.jisa-fest-stage');

                if (stage) {
                    const frag = document.createDocumentFragment();

                    // Peaceful White & Saffron Flower Petals
                    if (msv.falling_petals !== false) {
                        const maxCap = isDoc ? (isSmall ? 10 : 30) : 14;
                        const count = Math.max(4, Math.min(maxCap, Math.round(baseDensity * intensityFactor)));
                        const colors = ['#FFFDF7', '#FDE047', '#F59E0B', '#DDD6FE'];
                        for (let i = 0; i < count; i++) {
                            const el = document.createElement('span');
                            el.className = 'msv-petal';
                            el.innerHTML = SHIVRATRI_SVGS.petal.replaceAll('CURRENT_FILL', colors[i % colors.length]);
                            const dur = Math.max(6, (12 + ((i * 2.1) % 6)) * speedScale);
                            el.style.left = (((i * 29) + 5) % 94) + '%';
                            el.style.width = (12 + ((i * 3) % 6)) + 'px';
                            el.style.setProperty('--msv-dur', dur.toFixed(2) + 's');
                            el.style.setProperty('--msv-del', (-1 * ((i * 2) % dur)).toFixed(2) + 's');
                            el.style.setProperty('--vp-drift', (((i % 2 === 0 ? 1 : -1) * (16 + (i % 18))) + 'px'));
                            frag.appendChild(el);
                        }
                    }

                    // Subtle Golden Particles & Celestial Stars
                    if (msv.golden_particles !== false) {
                        const starCount = isDoc ? (isSmall ? 8 : Math.round(20 * intensityFactor)) : 12;
                        for (let s = 0; s < starCount; s++) {
                            const star = document.createElement('span');
                            star.className = 'msv-star';
                            const sz = 5 + ((s * 3) % 8);
                            const sd = (4.2 + (s % 4) * 1.1) * speedScale;
                            star.style.width = sz + 'px';
                            star.style.height = sz + 'px';
                            star.style.left = (((s * 23) + 4) % 94) + '%';
                            star.style.top = (((s * 17) + 6) % 88) + '%';
                            star.style.setProperty('--msv-sdur', sd.toFixed(2) + 's');
                            star.style.setProperty('--msv-sdel', (-1 * ((s * 0.9) % sd)).toFixed(2) + 's');
                            frag.appendChild(star);
                        }
                    }

                    stage.appendChild(frag);
                }

                // Soft Divine Aura & Celestial Navbar Dots
                if (msv.divine_aura !== false) {
                    const heroSparkles = scope.querySelector('#jisaFestHeroSparkles');
                    if (heroSparkles) heroSparkles.innerHTML = '<span class="msv-hero-aura" aria-hidden="true"></span>';

                    const navLights = scope.querySelector('#jisaFestNavLights');
                    if (navLights) navLights.innerHTML = this.buildMsvNavStarsHtml(isDoc ? 22 : 12);
                }

                // Crescent Logo Accent & Trishul Corners
                if (msv.trishul_deco !== false) {
                    const brandAccent = scope.querySelector('#jisaFestBrandAccent');
                    if (brandAccent) brandAccent.innerHTML = SHIVRATRI_SVGS.crescentIcon;

                    const heroRight = scope.querySelector('#jisaFestHeroCornerRight');
                    if (heroRight) heroRight.innerHTML = SHIVRATRI_SVGS.cornerTrishul;

                    const footerLeft = scope.querySelector('#jisaFestFooterCornerLeft');
                    if (footerLeft) footerLeft.innerHTML = SHIVRATRI_SVGS.cornerTrishul;
                }
            }

            // Dedicated Himalayan Lord Shiva Footer Scene
            if (msv.footer_animation !== false) {
                const mount = scope.querySelector('#jisaFestFooterScene');
                const tpl = scope.querySelector('#tplMahaShivratriFooter') || document.getElementById('tplMahaShivratriFooter');
                if (mount && tpl) {
                    mount.innerHTML = '';
                    mount.appendChild(tpl.content.cloneNode(true));
                    const scene = mount.querySelector('.msv-footer-scene');
                    if (scene) {
                        if (msv.lord_shiva === false) scene.classList.add('msv-no-shiva');
                        if (msv.divine_aura === false) scene.classList.add('msv-no-aura');
                        if (msv.mountain_bg === false) scene.classList.add('msv-no-mountains');
                        if (msv.flowing_river === false) scene.classList.add('msv-no-river');
                        if (msv.trishul_deco === false) scene.classList.add('msv-no-trishul');
                        if (msv.falling_petals === false) scene.classList.add('msv-no-petals');
                        if (msv.golden_particles === false) scene.classList.add('msv-no-particles');
                    }
                }
            }

            // Editable Maha Shivratri Message (Hero / Footer / Both)
            if (msv.show_message !== false) {
                const pos = msv.message_position || 'footer';
                const mantra = this.escapeHtml(msv.message_mantra || 'ॐ नमः शिवाय');
                const title = this.escapeHtml(msv.message_title || 'Happy Maha Shivratri');
                const subtitle = this.escapeHtml(msv.message_subtitle || 'May Lord Shiva Bless You With Peace, Strength & Prosperity');

                if (pos === 'hero' || pos === 'both') {
                    const heroBadge = scope.querySelector('#jisaFestHeroBadge');
                    if (heroBadge) {
                        heroBadge.innerHTML = `<div class="fest-badge-pill fest-badge-pill--shivratri"><span class="msv-msg-mantra">${mantra}</span><span>${title}</span><span class="msv-msg-sub">${subtitle}</span></div>`;
                    }
                }

                if (pos === 'footer' || pos === 'both') {
                    const footerGreeting = scope.querySelector('#jisaFestFooterGreeting');
                    if (footerGreeting) {
                        footerGreeting.innerHTML = `<div class="fest-footer-greeting fest-footer-greeting--shivratri"><span class="msv-greet-mantra">${mantra}</span><span class="msv-greet-title">${title}</span><span class="msv-greet-sub">&mdash; ${subtitle}</span></div>`;
                    }
                }
            }
        },

        buildHoliNavGarlandHtml(count) {
            let dots = '';
            for (let i = 0; i < count; i++) {
                dots += `<span class="holi-nav-dot" style="background:${HOLI_COLORS[i % HOLI_COLORS.length]};"></span>`;
            }
            return `<div class="holi-nav-garland" aria-hidden="true">${dots}</div>`;
        },

        applyHoli(config, scope, targetRoot, isDoc, reduced) {
            const holi = config.holi_settings || {};
            if (holi.enabled === false) {
                return;
            }

            const speed = holi.speed || 'medium';
            const density = holi.particle_density || 'medium';
            const colorIntensity = holi.color_intensity || 'medium';
            const cloudSize = holi.cloud_size || 'medium';
            const splashFreq = holi.splash_frequency || 'medium';

            targetRoot.style.setProperty('--fest-primary', '#EC4899');
            targetRoot.style.setProperty('--fest-secondary', '#8B5CF6');
            targetRoot.style.setProperty('--fest-accent', '#FACC15');
            targetRoot.setAttribute('data-fest-speed', speed);
            targetRoot.setAttribute('data-fest-preset', 'holi');
            targetRoot.setAttribute('data-holi-intensity', colorIntensity);
            targetRoot.setAttribute('data-holi-cloud-size', cloudSize);

            if (isDoc) {
                document.body.classList.add('jisa-fest-active', 'jisa-holi-active');
                if (holi.powder_clouds !== false) document.body.classList.add('holi-rainbow-on');
                if (holi.desktop_enabled === false) document.body.classList.add('jisa-fest-desktop-off');
                if (holi.mobile_enabled === false) document.body.classList.add('jisa-fest-mobile-off');
            }

            if (!reduced) {
                const isSmall = isDoc ? window.innerWidth < 768 : false;
                const speedScale = speed === 'fast' ? 0.65 : (speed === 'slow' ? 1.48 : 1);
                const baseCount = density === 'high' ? 28 : (density === 'low' ? 12 : 20);
                const stage = scope.querySelector('#jisaFestStage') || scope.querySelector('.jisa-fest-stage');

                if (stage) {
                    const frag = document.createDocumentFragment();

                    // 1. Colored Powder Clouds
                    if (holi.powder_clouds !== false) {
                        const cloudCount = isDoc ? (isSmall ? 2 : 5) : 3;
                        for (let c = 0; c < cloudCount; c++) {
                            const cl = document.createElement('div');
                            const col = HOLI_COLORS[c % HOLI_COLORS.length];
                            cl.className = 'holi-powder-cloud';
                            cl.style.background = `radial-gradient(circle, ${col} 0%, rgba(255,255,255,0) 72%)`;
                            cl.style.left = (((c * 22) + 4) % 82) + '%';
                            cl.style.top = (((c * 17) + 6) % 72) + '%';
                            const dur = (14 + c * 3) * speedScale;
                            cl.style.setProperty('--holi-cdur', dur.toFixed(1) + 's');
                            cl.style.setProperty('--holi-cdel', (-1 * ((c * 3.5) % dur)).toFixed(1) + 's');
                            frag.appendChild(cl);
                        }
                    }

                    // 2. Occasional Watercolor Color Splashes (edges & margins, non-blocking)
                    if (holi.color_splash !== false) {
                        const splashCount = isDoc ? (isSmall ? 2 : (splashFreq === 'high' ? 6 : (splashFreq === 'low' ? 2 : 4))) : 3;
                        const sDurBase = splashFreq === 'high' ? 5.2 : (splashFreq === 'low' ? 10.5 : 7.5);
                        for (let sp = 0; sp < splashCount; sp++) {
                            const el = document.createElement('div');
                            const col = HOLI_COLORS[(sp * 2) % HOLI_COLORS.length];
                            el.className = 'holi-splash-burst';
                            el.innerHTML = HOLI_SVGS.splash.replaceAll('CURRENT_FILL', col);
                            el.style.left = (sp % 2 === 0 ? (4 + ((sp * 7) % 18)) : (76 + ((sp * 5) % 16))) + '%';
                            el.style.top = (14 + ((sp * 21) % 68)) + '%';
                            const sd = sDurBase * speedScale;
                            el.style.setProperty('--holi-sdur', sd.toFixed(2) + 's');
                            el.style.setProperty('--holi-sdel', (-1 * ((sp * 2.1) % sd)).toFixed(2) + 's');
                            frag.appendChild(el);
                        }
                    }

                    // 3. Floating Gulal Particles
                    if (holi.gulal_particles !== false) {
                        const gCount = isDoc ? (isSmall ? 10 : baseCount) : 14;
                        for (let g = 0; g < gCount; g++) {
                            const dot = document.createElement('span');
                            dot.className = 'holi-gulal-particle';
                            dot.style.background = HOLI_COLORS[g % HOLI_COLORS.length];
                            const sz = 5 + ((g * 3) % 7);
                            const pd = (9 + ((g * 2) % 6)) * speedScale;
                            dot.style.width = sz + 'px';
                            dot.style.height = sz + 'px';
                            dot.style.left = (((g * 27) + 4) % 94) + '%';
                            dot.style.top = (((g * 19) + 12) % 84) + '%';
                            dot.style.setProperty('--holi-pdur', pd.toFixed(2) + 's');
                            dot.style.setProperty('--holi-pdel', (-1 * ((g * 1.4) % pd)).toFixed(2) + 's');
                            dot.style.setProperty('--holi-drift', (((g % 2 === 0 ? 1 : -1) * (18 + (g % 22))) + 'px'));
                            frag.appendChild(dot);
                        }
                    }

                    // 4. Colorful Confetti + Floating Color Bubbles
                    if (holi.confetti !== false) {
                        const cCount = isDoc ? (isSmall ? 8 : Math.round(baseCount * 0.75)) : 10;
                        for (let i = 0; i < cCount; i++) {
                            const cf = document.createElement('span');
                            cf.className = 'holi-confetti';
                            cf.style.background = HOLI_COLORS[i % HOLI_COLORS.length];
                            cf.style.width = (5 + (i % 4)) + 'px';
                            cf.style.height = (9 + (i % 5)) + 'px';
                            cf.style.left = (((i * 33) + 5) % 94) + '%';
                            const dur = (8.5 + (i % 5)) * speedScale;
                            cf.style.setProperty('--vp-dur', dur.toFixed(2) + 's');
                            cf.style.setProperty('--vp-del', (-1 * ((i * 1.6) % dur)).toFixed(2) + 's');
                            cf.style.setProperty('--vp-drift', (((i % 2 === 0 ? 1 : -1) * (20 + (i % 18))) + 'px'));
                            frag.appendChild(cf);
                        }

                        const bCount = isDoc ? (isSmall ? 4 : 8) : 4;
                        for (let b = 0; b < bCount; b++) {
                            const bb = document.createElement('span');
                            const col = HOLI_COLORS[b % HOLI_COLORS.length];
                            bb.className = 'holi-bubble';
                            bb.style.background = `radial-gradient(circle at 30% 30%, rgba(255,255,255,0.65), ${col}55)`;
                            const sz = 12 + ((b * 4) % 12);
                            const bd = (11 + (b % 5)) * speedScale;
                            bb.style.width = sz + 'px';
                            bb.style.height = sz + 'px';
                            bb.style.left = (((b * 29) + 7) % 90) + '%';
                            bb.style.setProperty('--holi-bdur', bd.toFixed(2) + 's');
                            bb.style.setProperty('--holi-bdel', (-1 * ((b * 2.2) % bd)).toFixed(2) + 's');
                            bb.style.setProperty('--holi-drift', (((b % 2 === 0 ? 1 : -1) * 24) + 'px'));
                            frag.appendChild(bb);
                        }
                    }

                    // 5. Floating Colorful Flower Petals
                    if (holi.flower_petals !== false) {
                        const pCount = isDoc ? (isSmall ? 6 : 14) : 8;
                        for (let p = 0; p < pCount; p++) {
                            const pt = document.createElement('span');
                            pt.className = 'holi-petal';
                            pt.innerHTML = HOLI_SVGS.petal.replaceAll('CURRENT_FILL', HOLI_COLORS[p % HOLI_COLORS.length]);
                            pt.style.left = (((p * 31) + 6) % 92) + '%';
                            pt.style.width = (13 + (p % 5)) + 'px';
                            const dur = (10 + (p % 6)) * speedScale;
                            pt.style.setProperty('--vp-dur', dur.toFixed(2) + 's');
                            pt.style.setProperty('--vp-del', (-1 * ((p * 1.9) % dur)).toFixed(2) + 's');
                            pt.style.setProperty('--vp-drift', (((p % 2 === 0 ? 1 : -1) * 20) + 'px'));
                            frag.appendChild(pt);
                        }
                    }

                    stage.appendChild(frag);
                }

                // Rainbow Hero Light & Balloon Garland
                if (holi.powder_clouds !== false) {
                    const heroSparkles = scope.querySelector('#jisaFestHeroSparkles');
                    if (heroSparkles) heroSparkles.innerHTML = '<span class="holi-hero-rainbow" aria-hidden="true"></span>';
                }

                if (holi.water_balloons !== false) {
                    const navLights = scope.querySelector('#jisaFestNavLights');
                    if (navLights) navLights.innerHTML = this.buildHoliNavGarlandHtml(isDoc ? 24 : 14);
                }

                // Pichkari Brand Icon & Corner Color Splashes
                if (holi.pichkari_deco !== false) {
                    const brandAccent = scope.querySelector('#jisaFestBrandAccent');
                    if (brandAccent) brandAccent.innerHTML = HOLI_SVGS.pichkariIcon;
                }

                if (holi.footer_decoration !== false) {
                    const heroLeft = scope.querySelector('#jisaFestHeroCornerLeft');
                    if (heroLeft) heroLeft.innerHTML = HOLI_SVGS.cornerSplash;

                    const heroRight = scope.querySelector('#jisaFestHeroCornerRight');
                    if (heroRight) heroRight.innerHTML = HOLI_SVGS.cornerSplash;
                }
            }

            // 6. Special Holi Footer Scene
            if (holi.footer_animation !== false) {
                const mount = scope.querySelector('#jisaFestFooterScene');
                const tpl = scope.querySelector('#tplHoliFooter') || document.getElementById('tplHoliFooter');
                if (mount && tpl) {
                    mount.innerHTML = '';
                    mount.appendChild(tpl.content.cloneNode(true));
                    const scene = mount.querySelector('.holi-footer-scene');
                    if (scene) {
                        if (holi.powder_clouds === false) scene.classList.add('holi-no-clouds');
                        if (holi.color_splash === false) scene.classList.add('holi-no-splash');
                        if (holi.water_balloons === false) scene.classList.add('holi-no-balloons');
                        if (holi.pichkari_deco === false) scene.classList.add('holi-no-pichkari');
                        if (holi.flower_petals === false) scene.classList.add('holi-no-petals');
                        if (holi.gulal_particles === false) scene.classList.add('holi-no-particles');
                        if (holi.footer_decoration === false) scene.classList.add('holi-no-deco');
                    }
                }
            }

            // 7. Editable Holi Festive Message
            if (holi.show_message !== false) {
                const pos = holi.message_position || 'footer';
                const title = this.escapeHtml(holi.message_title || 'Happy Holi!');
                const subtitle = this.escapeHtml(holi.message_subtitle || 'Celebrate the Festival of Colors, Happiness & Togetherness');
                const hindiHtml = (holi.show_hindi !== false && holi.message_hindi)
                    ? `<span class="holi-msg-hindi">${this.escapeHtml(holi.message_hindi)}</span>`
                    : '';
                const footerHindi = (holi.show_hindi !== false && holi.message_hindi)
                    ? `<span class="holi-greet-hindi">${this.escapeHtml(holi.message_hindi)}</span>`
                    : '';

                if (pos === 'hero' || pos === 'both') {
                    const heroBadge = scope.querySelector('#jisaFestHeroBadge');
                    if (heroBadge) {
                        heroBadge.innerHTML = `<div class="fest-badge-pill fest-badge-pill--holi"><span>&#127912; ${title}</span>${hindiHtml}<span class="holi-msg-sub">${subtitle}</span></div>`;
                    }
                }

                if (pos === 'footer' || pos === 'both') {
                    const footerGreeting = scope.querySelector('#jisaFestFooterGreeting');
                    if (footerGreeting) {
                        footerGreeting.innerHTML = `<div class="fest-footer-greeting fest-footer-greeting--holi"><span class="holi-greet-title">${title}</span>${footerHindi}<span class="holi-greet-sub">&mdash; ${subtitle}</span></div>`;
                    }
                }
            }
        },

        buildRyNavFlagsHtml(count) {
            const colors = ['#EA580C', '#FACC15', '#B91C1C', '#1D4ED8', '#FFFFFF'];
            let html = '';
            for (let i = 0; i < count; i++) {
                html += `<span class="ry-nav-pennant" style="--ry-fl-c:${colors[i % colors.length]};"></span>`;
            }
            return `<div class="ry-nav-flags" aria-hidden="true">${html}</div>`;
        },

        applyRathYatra(config, scope, targetRoot, isDoc, reduced) {
            const ry = config.rath_yatra_settings || {};
            if (ry.enabled === false) {
                return;
            }

            const speed = ry.speed || 'medium';
            const rathSpeed = ry.rath_speed || 'medium';
            const density = ry.petal_density || 'medium';
            const intensity = ry.particle_intensity || 'medium';

            targetRoot.style.setProperty('--fest-primary', '#B91C1C');
            targetRoot.style.setProperty('--fest-secondary', '#1D4ED8');
            targetRoot.style.setProperty('--fest-accent', '#FACC15');
            targetRoot.setAttribute('data-fest-speed', speed);
            targetRoot.setAttribute('data-fest-preset', 'rath_yatra');
            targetRoot.setAttribute('data-ry-speed', rathSpeed);

            if (isDoc) {
                document.body.classList.add('jisa-fest-active', 'jisa-rathyatra-active');
                if (ry.divine_light !== false) document.body.classList.add('ry-divine-on');
                if (ry.desktop_enabled === false) document.body.classList.add('jisa-fest-desktop-off');
                if (ry.mobile_enabled === false) document.body.classList.add('jisa-fest-mobile-off');
            }

            if (!reduced) {
                const isSmall = isDoc ? window.innerWidth < 768 : false;
                const speedScale = speed === 'fast' ? 0.65 : (speed === 'slow' ? 1.48 : 1);
                const intensityFactor = intensity === 'high' ? 1.3 : (intensity === 'low' ? 0.6 : 1);
                const basePetals = density === 'high' ? 28 : (density === 'low' ? 12 : 20);
                const stage = scope.querySelector('#jisaFestStage') || scope.querySelector('.jisa-fest-stage');

                if (stage) {
                    const frag = document.createDocumentFragment();

                    if (ry.flower_petals !== false) {
                        const maxCap = isDoc ? (isSmall ? 12 : 34) : 16;
                        const total = Math.max(4, Math.min(maxCap, basePetals));
                        const colors = ['#FACC15', '#EA580C', '#DC2626', '#FFFDF7'];
                        for (let i = 0; i < total; i++) {
                            const el = document.createElement('span');
                            el.className = 'ry-petal';
                            el.innerHTML = RATH_SVGS.petal.replaceAll('CURRENT_FILL', colors[i % colors.length]);
                            const dur = (10 + (i % 6)) * speedScale;
                            el.style.left = (((i * 31) + 5) % 94) + '%';
                            el.style.width = (12 + (i % 5)) + 'px';
                            el.style.setProperty('--vp-dur', dur.toFixed(2) + 's');
                            el.style.setProperty('--vp-del', (-1 * ((i * 1.8) % dur)).toFixed(2) + 's');
                            el.style.setProperty('--vp-drift', (((i % 2 === 0 ? 1 : -1) * 20) + 'px'));
                            frag.appendChild(el);
                        }
                    }

                    if (ry.golden_particles !== false) {
                        const pCount = isDoc ? (isSmall ? 8 : Math.round(18 * intensityFactor)) : 10;
                        for (let p = 0; p < pCount; p++) {
                            const orb = document.createElement('span');
                            orb.className = 'ry-gold-particle';
                            const sz = 6 + ((p * 3) % 8);
                            const gd = (4 + (p % 4) * 1.1) * speedScale;
                            orb.style.width = sz + 'px';
                            orb.style.height = sz + 'px';
                            orb.style.left = (((p * 23) + 6) % 92) + '%';
                            orb.style.top = (((p * 19) + 8) % 86) + '%';
                            orb.style.setProperty('--vp-gdur', gd.toFixed(2) + 's');
                            orb.style.setProperty('--vp-gdel', (-1 * ((p * 0.8) % gd)).toFixed(2) + 's');
                            frag.appendChild(orb);
                        }
                    }

                    stage.appendChild(frag);
                }

                if (ry.divine_light !== false) {
                    const heroSparkles = scope.querySelector('#jisaFestHeroSparkles');
                    if (heroSparkles) heroSparkles.innerHTML = '<span class="ry-hero-glow" aria-hidden="true"></span>';

                    const brandAccent = scope.querySelector('#jisaFestBrandAccent');
                    if (brandAccent) brandAccent.innerHTML = RATH_SVGS.chakraIcon;

                    const heroRight = scope.querySelector('#jisaFestHeroCornerRight');
                    if (heroRight) heroRight.innerHTML = RATH_SVGS.cornerChakra;

                    const footerLeft = scope.querySelector('#jisaFestFooterCornerLeft');
                    if (footerLeft) footerLeft.innerHTML = RATH_SVGS.cornerChakra;
                }

                if (ry.waving_flags !== false) {
                    const navLights = scope.querySelector('#jisaFestNavLights');
                    if (navLights) navLights.innerHTML = this.buildRyNavFlagsHtml(isDoc ? 26 : 14);
                }
            }

            if (ry.footer_animation !== false) {
                const mount = scope.querySelector('#jisaFestFooterScene');
                const tpl = scope.querySelector('#tplRathYatraFooter') || document.getElementById('tplRathYatraFooter');
                if (mount && tpl) {
                    mount.innerHTML = '';
                    mount.appendChild(tpl.content.cloneNode(true));
                    const scene = mount.querySelector('.ry-footer-scene');
                    if (scene) {
                        if (ry.moving_rath === false) scene.classList.add('ry-static-rath');
                        if (ry.wheel_rotation === false || ry.moving_rath === false) scene.classList.add('ry-no-wheel-spin');
                        if (ry.lord_jagannath === false) scene.classList.add('ry-no-deities');
                        if (ry.flower_petals === false) scene.classList.add('ry-no-petals');
                        if (ry.waving_flags === false) scene.classList.add('ry-no-flags');
                        if (ry.golden_particles === false) scene.classList.add('ry-no-particles');
                        if (ry.divine_light === false) scene.classList.add('ry-no-light');
                    }
                }
            }

            if (ry.show_message !== false) {
                const pos = ry.message_position || 'footer';
                const mantra = this.escapeHtml(ry.message_mantra || 'जय जगन्नाथ!');
                const title = this.escapeHtml(ry.message_title || 'Happy Rath Yatra');
                const subtitle = this.escapeHtml(ry.message_subtitle || 'May Lord Jagannath Bless Everyone With Happiness, Peace & Prosperity');

                if (pos === 'hero' || pos === 'both') {
                    const heroBadge = scope.querySelector('#jisaFestHeroBadge');
                    if (heroBadge) {
                        heroBadge.innerHTML = `<div class="fest-badge-pill fest-badge-pill--rathyatra"><span class="ry-msg-mantra">${mantra}</span><span>${title}</span><span class="ry-msg-sub">${subtitle}</span></div>`;
                    }
                }

                if (pos === 'footer' || pos === 'both') {
                    const footerGreeting = scope.querySelector('#jisaFestFooterGreeting');
                    if (footerGreeting) {
                        footerGreeting.innerHTML = `<div class="fest-footer-greeting fest-footer-greeting--rathyatra"><span class="ry-greet-mantra">${mantra}</span><span class="ry-greet-title">${title}</span><span class="ry-greet-sub">&mdash; ${subtitle}</span></div>`;
                    }
                }
            }
        },

        buildRbNavRibbonsHtml(count) {
            const colors = ['#B91C1C', '#EC4899', '#FACC15', '#9333EA'];
            let pearls = '';
            for (let i = 0; i < count; i++) {
                pearls += `<span class="rb-nav-pearl" style="background:${colors[i % colors.length]};"></span>`;
            }
            return `<div class="rb-nav-ribbons" aria-hidden="true">${pearls}</div>`;
        },

        applyRakshaBandhan(config, scope, targetRoot, isDoc, reduced) {
            const rb = config.raksha_bandhan_settings || {};
            if (rb.enabled === false) {
                return;
            }

            const speed = rb.speed || 'slow';
            const rakhiSize = ['small', 'medium', 'large'].includes(rb.rakhi_size) ? rb.rakhi_size : 'small';
            const rakhiQty = ['very_low', 'low', 'medium'].includes(rb.rakhi_quantity) ? rb.rakhi_quantity : 'low';
            const rakhiVis = rb.rakhi_visibility === 'balanced' ? 'balanced' : 'subtle';
            const rakhiDisplay = rb.rakhi_display === 'floating' ? 'floating' : 'static';
            const allowFlying = Boolean(rb.flying_rakhi_animation) && rakhiDisplay === 'floating';
            const rotSpeed = rb.rakhi_rotation_speed || 'slow';

            targetRoot.style.setProperty('--fest-primary', '#B91C1C');
            targetRoot.style.setProperty('--fest-secondary', '#EC4899');
            targetRoot.style.setProperty('--fest-accent', '#D97706');
            targetRoot.setAttribute('data-fest-speed', speed);
            targetRoot.setAttribute('data-fest-preset', 'raksha_bandhan');
            targetRoot.setAttribute('data-rb-rakhi-size', rakhiSize);
            targetRoot.setAttribute('data-rb-visibility', rakhiVis);
            targetRoot.setAttribute('data-rb-rot-speed', rotSpeed);
            targetRoot.setAttribute('data-rb-rotation', (!allowFlying || rb.rakhi_rotation === false) ? 'off' : 'on');

            if (isDoc) {
                document.body.classList.add('jisa-fest-active', 'jisa-rakhi-active');
                if (rb.golden_particles !== false) document.body.classList.add('rb-glow-on');
                if (rb.desktop_enabled === false) document.body.classList.add('jisa-fest-desktop-off');
                if (rb.mobile_enabled === false) document.body.classList.add('jisa-fest-mobile-off');
            }

            if (!reduced) {
                const vw = isDoc ? window.innerWidth : 1280;
                const isMobile = vw < 768;
                const isTablet = vw >= 768 && vw < 1024;
                const speedScale = speed === 'fast' ? 0.72 : (speed === 'slow' ? 1.45 : 1);
                const stage = scope.querySelector('#jisaFestStage') || scope.querySelector('.jisa-fest-stage');

                // Safe outer-edge coordinates so Rakhis & petals stay strictly away from headings, buttons & product cards
                const edgeSlotsX = [2, 93.5, 4, 91.5, 2.5, 95];

                if (stage) {
                    const frag = document.createDocumentFragment();

                    // Static (Default) Corner Rakhis: 2-4 Desktop, 2 Tablet, 1-2 Small Mobile
                    if (rb.floating_rakhi !== false) {
                        let rCount;
                        if (isMobile) {
                            rCount = rakhiQty === 'medium' ? 2 : 1;
                        } else if (isTablet) {
                            rCount = 2;
                        } else {
                            rCount = rakhiQty === 'very_low' ? 2 : (rakhiQty === 'medium' ? 4 : 3);
                        }

                        const rakhiSlots = isMobile
                            ? [
                                { left: '84%', top: '13%', tilt: '-8deg' },
                                { left: '3%', top: '80%', tilt: '8deg' },
                            ]
                            : [
                                { left: '1.5%', top: '18%', tilt: '-10deg' },
                                { left: '93.5%', top: '20%', tilt: '10deg' },
                                { left: '1.8%', top: '72%', tilt: '8deg' },
                                { left: '93.5%', top: '74%', tilt: '-8deg' },
                            ];

                        const motionClass = (!isMobile && allowFlying) ? 'rb-rakhi-float--subtle' : 'rb-rakhi-float--static';

                        for (let r = 0; r < rCount; r++) {
                            const slot = rakhiSlots[r % rakhiSlots.length];
                            const rk = document.createElement('div');
                            rk.className = `rb-rakhi-float ${motionClass}`;
                            rk.innerHTML = RAKHI_SVGS.rakhiFloat;
                            rk.style.left = slot.left;
                            rk.style.top = slot.top;
                            rk.style.setProperty('--rb-tilt', slot.tilt);
                            if (motionClass === 'rb-rakhi-float--subtle') {
                                const dur = (7.2 + r * 1.1) * speedScale;
                                rk.style.setProperty('--rb-fdur', dur.toFixed(1) + 's');
                                rk.style.setProperty('--rb-fdel', (r * 0.7).toFixed(1) + 's');
                            }
                            frag.appendChild(rk);
                        }
                    }

                    // Minimal Rose & Marigold Edge Petals
                    if (rb.flower_petals !== false) {
                        const pTotal = isMobile ? 2 : 5;
                        const colors = ['#EC4899', '#B91C1C', '#F59E0B'];
                        for (let i = 0; i < pTotal; i++) {
                            const pt = document.createElement('span');
                            pt.className = 'rb-petal';
                            pt.innerHTML = RAKHI_SVGS.petal.replaceAll('CURRENT_FILL', colors[i % colors.length]);
                            const dur = (14 + (i % 4) * 2) * speedScale;
                            pt.style.left = edgeSlotsX[i % edgeSlotsX.length] + '%';
                            pt.style.width = (8 + (i % 3) * 2) + 'px';
                            pt.style.opacity = '0.45';
                            pt.style.setProperty('--vp-dur', dur.toFixed(2) + 's');
                            pt.style.setProperty('--vp-del', (-1 * ((i * 2.4) % dur)).toFixed(2) + 's');
                            pt.style.setProperty('--vp-drift', (((i % 2 === 0 ? 1 : -1) * 12) + 'px'));
                            frag.appendChild(pt);
                        }
                    }

                    // Minimal Outer-Edge Golden Sparkles
                    if (rb.golden_particles !== false) {
                        const finalG = isMobile ? 3 : 5;
                        for (let g = 0; g < finalG; g++) {
                            const orb = document.createElement('span');
                            orb.className = 'rb-gold-particle';
                            const sz = 4 + (g % 3);
                            const gd = (6 + (g % 3) * 1.4) * speedScale;
                            orb.style.width = sz + 'px';
                            orb.style.height = sz + 'px';
                            orb.style.opacity = '0.38';
                            orb.style.left = edgeSlotsX[g % edgeSlotsX.length] + '%';
                            orb.style.top = (16 + ((g * 17) % 68)) + '%';
                            orb.style.setProperty('--vp-gdur', gd.toFixed(2) + 's');
                            orb.style.setProperty('--vp-gdel', (-1 * ((g * 1.1) % gd)).toFixed(2) + 's');
                            frag.appendChild(orb);
                        }
                    }

                    stage.appendChild(frag);
                }

                // Subtle Hero Glow
                if (rb.golden_particles !== false) {
                    const heroSparkles = scope.querySelector('#jisaFestHeroSparkles');
                    if (heroSparkles) heroSparkles.innerHTML = '<span class="rb-hero-glow" aria-hidden="true"></span>';
                }
            }

            // Dedicated Brother-Sister, Rakhi & Puja Thali Footer Scene
            if (rb.footer_animation !== false) {
                const mount = scope.querySelector('#jisaFestFooterScene');
                const tpl = scope.querySelector('#tplRakshaBandhanFooter') || document.getElementById('tplRakshaBandhanFooter');
                if (mount && tpl) {
                    mount.innerHTML = '';
                    mount.appendChild(tpl.content.cloneNode(true));
                    const scene = mount.querySelector('.rb-footer-scene');
                    if (scene) {
                        if (rb.brother_sister_scene === false) scene.classList.add('rb-no-siblings');
                        if (rb.puja_thali === false) scene.classList.add('rb-no-thali');
                        if (rb.floating_rakhi === false) scene.classList.add('rb-no-rakhi');
                        if (rb.rakhi_rotation === false) scene.classList.add('rb-no-rakhi-spin');
                        if (rb.flower_petals === false) scene.classList.add('rb-no-petals');
                        if (rb.golden_particles === false) scene.classList.add('rb-no-particles');
                        if (rb.gift_boxes === false) scene.classList.add('rb-no-gifts');
                        if (rb.decorative_ribbons === false) scene.classList.add('rb-no-ribbons');
                        if (rb.glowing_hearts === false) scene.classList.add('rb-no-hearts');
                    }
                }
            }

            // Editable Raksha Bandhan Message (Hero / Footer / Both)
            if (rb.show_message !== false) {
                const pos = rb.message_position || 'footer';
                const title = this.escapeHtml(rb.message_title || 'Happy Raksha Bandhan!');
                const subtitle = this.escapeHtml(rb.message_subtitle || 'Celebrating the Beautiful Bond of Love, Care & Protection');
                const hindiHtml = (rb.show_hindi !== false && rb.message_hindi)
                    ? `<span class="rb-msg-hindi">${this.escapeHtml(rb.message_hindi)}</span>`
                    : '';
                const footerHindi = (rb.show_hindi !== false && rb.message_hindi)
                    ? `<span class="rb-greet-hindi">${this.escapeHtml(rb.message_hindi)}</span>`
                    : '';

                if (pos === 'hero' || pos === 'both') {
                    const heroBadge = scope.querySelector('#jisaFestHeroBadge');
                    if (heroBadge) {
                        heroBadge.innerHTML = `<div class="fest-badge-pill fest-badge-pill--rakhi"><span>&#129525; ${title}</span>${hindiHtml}<span class="rb-msg-sub">${subtitle}</span></div>`;
                    }
                }

                if (pos === 'footer' || pos === 'both') {
                    const footerGreeting = scope.querySelector('#jisaFestFooterGreeting');
                    if (footerGreeting) {
                        footerGreeting.innerHTML = `<div class="fest-footer-greeting fest-footer-greeting--rakhi"><span class="rb-greet-title">${title}</span>${footerHindi}<span class="rb-greet-sub">&mdash; ${subtitle}</span></div>`;
                    }
                }
            }
        },

        buildKjNavToranHtml(count) {
            const colors = ['#0E7490', '#FACC15', '#047857', '#1D4ED8'];
            let beads = '';
            for (let i = 0; i < count; i++) {
                beads += `<span class="kj-nav-bead" style="background:${colors[i % colors.length]};"></span>`;
            }
            return `<div class="kj-nav-toran" aria-hidden="true">${beads}</div>`;
        },

        applyJanmashtami(config, scope, targetRoot, isDoc, reduced) {
            const kj = config.janmashtami_settings || {};
            if (kj.enabled === false) {
                return;
            }

            const speed = kj.speed || 'medium';
            const featherDensity = kj.feather_density || 'medium';
            const petalDensity = kj.petal_density || 'medium';
            const particleIntensity = kj.particle_intensity || 'medium';
            const krishnaSize = kj.bal_krishna_size || 'medium';

            targetRoot.style.setProperty('--fest-primary', '#0E7490');
            targetRoot.style.setProperty('--fest-secondary', '#1D4ED8');
            targetRoot.style.setProperty('--fest-accent', '#FACC15');
            targetRoot.setAttribute('data-fest-speed', speed);
            targetRoot.setAttribute('data-fest-preset', 'krishna_janmashtami');
            targetRoot.setAttribute('data-kj-size', krishnaSize);

            if (isDoc) {
                document.body.classList.add('jisa-fest-active', 'jisa-janmashtami-active');
                if (kj.divine_blue_aura !== false) document.body.classList.add('kj-aura-on');
                if (kj.desktop_enabled === false) document.body.classList.add('jisa-fest-desktop-off');
                if (kj.mobile_enabled === false) document.body.classList.add('jisa-fest-mobile-off');
            }

            if (!reduced) {
                const isSmall = isDoc ? window.innerWidth < 768 : false;
                const speedScale = speed === 'fast' ? 0.65 : (speed === 'slow' ? 1.48 : 1);
                const stage = scope.querySelector('#jisaFestStage') || scope.querySelector('.jisa-fest-stage');

                if (stage) {
                    const frag = document.createDocumentFragment();

                    // Floating Peacock Feathers
                    if (kj.peacock_feathers !== false) {
                        const fBase = featherDensity === 'high' ? 14 : (featherDensity === 'low' ? 6 : 10);
                        const fTotal = isDoc ? (isSmall ? 5 : fBase) : 7;
                        for (let f = 0; f < fTotal; f++) {
                            const ft = document.createElement('span');
                            ft.className = 'kj-feather-float';
                            ft.innerHTML = JANMASHTAMI_SVGS.feather;
                            const dur = (12 + (f % 6)) * speedScale;
                            ft.style.left = (((f * 27) + 6) % 92) + '%';
                            ft.style.width = (22 + (f % 4) * 4) + 'px';
                            ft.style.setProperty('--kj-fdur', dur.toFixed(2) + 's');
                            ft.style.setProperty('--kj-fdel', (-1 * ((f * 2.1) % dur)).toFixed(2) + 's');
                            ft.style.setProperty('--vp-drift', (((f % 2 === 0 ? 1 : -1) * 26) + 'px'));
                            frag.appendChild(ft);
                        }
                    }

                    // Gentle Falling Flower Petals (Lotus Pink, Marigold Gold, Saffron & Cream)
                    if (kj.flower_petals !== false) {
                        const pBase = petalDensity === 'high' ? 28 : (petalDensity === 'low' ? 12 : 20);
                        const pTotal = isDoc ? (isSmall ? 10 : pBase) : 14;
                        const colors = ['#FACC15', '#F472B6', '#EA580C', '#FFFDF7'];
                        for (let i = 0; i < pTotal; i++) {
                            const pt = document.createElement('span');
                            pt.className = 'kj-petal';
                            pt.innerHTML = JANMASHTAMI_SVGS.petal.replaceAll('CURRENT_FILL', colors[i % colors.length]);
                            const dur = (10 + (i % 6)) * speedScale;
                            pt.style.left = (((i * 29) + 5) % 94) + '%';
                            pt.style.width = (12 + (i % 5)) + 'px';
                            pt.style.setProperty('--vp-dur', dur.toFixed(2) + 's');
                            pt.style.setProperty('--vp-del', (-1 * ((i * 1.8) % dur)).toFixed(2) + 's');
                            pt.style.setProperty('--vp-drift', (((i % 2 === 0 ? 1 : -1) * 20) + 'px'));
                            frag.appendChild(pt);
                        }
                    }

                    // Floating Butter Decorations (Creamy Makhan Drops)
                    if (kj.floating_butter !== false) {
                        const bCount = isDoc ? (isSmall ? 4 : 9) : 5;
                        for (let b = 0; b < bCount; b++) {
                            const bt = document.createElement('span');
                            bt.className = 'kj-butter-float';
                            const bd = (11 + (b % 5)) * speedScale;
                            bt.style.left = (((b * 23) + 8) % 90) + '%';
                            bt.style.setProperty('--kj-bdur', bd.toFixed(2) + 's');
                            bt.style.setProperty('--kj-bdel', (-1 * ((b * 1.9) % bd)).toFixed(2) + 's');
                            frag.appendChild(bt);
                        }
                    }

                    // Golden Glowing Particles
                    if (kj.golden_particles !== false) {
                        const gCount = particleIntensity === 'high' ? 26 : (particleIntensity === 'low' ? 10 : 18);
                        const finalG = isDoc ? (isSmall ? 8 : gCount) : 10;
                        for (let g = 0; g < finalG; g++) {
                            const orb = document.createElement('span');
                            orb.className = 'kj-gold-particle';
                            const sz = 6 + ((g * 3) % 8);
                            const gd = (4 + (g % 4) * 1.1) * speedScale;
                            orb.style.width = sz + 'px';
                            orb.style.height = sz + 'px';
                            orb.style.left = (((g * 23) + 6) % 92) + '%';
                            orb.style.top = (((g * 19) + 8) % 86) + '%';
                            orb.style.setProperty('--vp-gdur', gd.toFixed(2) + 's');
                            orb.style.setProperty('--vp-gdel', (-1 * ((g * 0.9) % gd)).toFixed(2) + 's');
                            frag.appendChild(orb);
                        }
                    }

                    stage.appendChild(frag);
                }

                // Navbar Peacock Feather Brand Accent & Divine Toran
                if (kj.peacock_feathers !== false) {
                    const brandAccent = scope.querySelector('#jisaFestBrandAccent');
                    if (brandAccent) brandAccent.innerHTML = JANMASHTAMI_SVGS.brandFeather;

                    const navLights = scope.querySelector('#jisaFestNavLights');
                    if (navLights) navLights.innerHTML = this.buildKjNavToranHtml(isDoc ? 24 : 14);
                }

                // Divine Blue Aura Hero Glow
                if (kj.divine_blue_aura !== false) {
                    const heroSparkles = scope.querySelector('#jisaFestHeroSparkles');
                    if (heroSparkles) heroSparkles.innerHTML = '<span class="kj-hero-aura" aria-hidden="true"></span>';
                }

                // Hero Decorative Swinging Butter Pot (Matki) & Bansuri Flute
                if (kj.butter_pot !== false) {
                    const heroLeft = scope.querySelector('#jisaFestHeroCornerLeft');
                    if (heroLeft) heroLeft.innerHTML = JANMASHTAMI_SVGS.matkiCorner;
                }

                if (kj.flute_animation !== false) {
                    const heroRight = scope.querySelector('#jisaFestHeroCornerRight');
                    if (heroRight) heroRight.innerHTML = JANMASHTAMI_SVGS.fluteHero;
                }
            }

            // Dedicated Bal Krishna, Bansuri, Makhan Matki & Peacock Feathers Footer Scene
            if (kj.footer_animation !== false) {
                const mount = scope.querySelector('#jisaFestFooterScene');
                const tpl = scope.querySelector('#tplJanmashtamiFooter') || document.getElementById('tplJanmashtamiFooter');
                if (mount && tpl) {
                    mount.innerHTML = '';
                    mount.appendChild(tpl.content.cloneNode(true));
                    const scene = mount.querySelector('.kj-footer-scene');
                    if (scene) {
                        if (kj.bal_krishna_visual === false) scene.classList.add('kj-no-krishna');
                        if (kj.peacock_feathers === false) scene.classList.add('kj-no-feathers');
                        if (kj.flute_animation === false) scene.classList.add('kj-no-flute');
                        if (kj.butter_pot === false) scene.classList.add('kj-no-matki');
                        if (kj.floating_butter === false) scene.classList.add('kj-no-butter');
                        if (kj.flower_petals === false) scene.classList.add('kj-no-petals');
                        if (kj.golden_particles === false) scene.classList.add('kj-no-particles');
                        if (kj.divine_blue_aura === false) scene.classList.add('kj-no-aura');
                    }
                }
            }

            // Editable Janmashtami Greeting Message
            if (kj.show_message !== false) {
                const pos = kj.message_position || 'footer';
                const badge = this.escapeHtml(kj.message_badge || 'जय श्री कृष्ण!');
                const title = this.escapeHtml(kj.message_title || 'Happy Krishna Janmashtami');
                const subtitle = this.escapeHtml(kj.message_subtitle || 'May Lord Krishna Fill Your Life With Love, Happiness & Prosperity');
                const hindiBadge = (kj.show_hindi !== false && kj.message_hindi)
                    ? `<span class="kj-msg-hindi">${this.escapeHtml(kj.message_hindi)}</span>`
                    : '';
                const hindiFooter = (kj.show_hindi !== false && kj.message_hindi)
                    ? `<span class="kj-greet-hindi">${this.escapeHtml(kj.message_hindi)}</span>`
                    : '';

                if (pos === 'hero' || pos === 'both') {
                    const heroBadge = scope.querySelector('#jisaFestHeroBadge');
                    if (heroBadge) {
                        heroBadge.innerHTML = `<div class="fest-badge-pill fest-badge-pill--janmashtami"><span class="kj-msg-badge">&#129718; ${badge}</span><span>${title}</span>${hindiBadge}<span class="kj-msg-sub">${subtitle}</span></div>`;
                    }
                }

                if (pos === 'footer' || pos === 'both') {
                    const footerGreeting = scope.querySelector('#jisaFestFooterGreeting');
                    if (footerGreeting) {
                        footerGreeting.innerHTML = `<div class="fest-footer-greeting fest-footer-greeting--janmashtami"><span class="kj-greet-badge">${badge}</span><span class="kj-greet-title">${title}</span>${hindiFooter}<span class="kj-greet-sub">&mdash; ${subtitle}</span></div>`;
                    }
                }
            }
        },

        buildGcNavToranHtml(count) {
            const colors = ['#EA580C', '#FACC15', '#B91C1C', '#15803D'];
            let beads = '';
            for (let i = 0; i < count; i++) {
                beads += `<span class="gc-nav-marigold" style="background:${colors[i % colors.length]};"></span>`;
            }
            return `<div class="gc-nav-toran" aria-hidden="true">${beads}</div>`;
        },

        applyGaneshChaturthi(config, scope, targetRoot, isDoc, reduced) {
            const gc = config.ganesh_chaturthi_settings || {};
            if (gc.enabled === false) {
                return;
            }

            const speed = gc.speed || 'medium';
            const petalDensity = gc.petal_density || 'medium';
            const particleIntensity = gc.particle_intensity || 'medium';
            const ganeshaSize = gc.lord_ganesha_size || 'medium';

            targetRoot.style.setProperty('--fest-primary', '#EA580C');
            targetRoot.style.setProperty('--fest-secondary', '#B91C1C');
            targetRoot.style.setProperty('--fest-accent', '#FACC15');
            targetRoot.setAttribute('data-fest-speed', speed);
            targetRoot.setAttribute('data-fest-preset', 'ganesh_chaturthi');
            targetRoot.setAttribute('data-gc-size', ganeshaSize);

            if (isDoc) {
                document.body.classList.add('jisa-fest-active', 'jisa-ganesh-active');
                if (gc.divine_light !== false) document.body.classList.add('gc-light-on');
                if (gc.desktop_enabled === false) document.body.classList.add('jisa-fest-desktop-off');
                if (gc.mobile_enabled === false) document.body.classList.add('jisa-fest-mobile-off');
            }

            if (!reduced) {
                const isSmall = isDoc ? window.innerWidth < 768 : false;
                const speedScale = speed === 'fast' ? 0.65 : (speed === 'slow' ? 1.48 : 1);
                const stage = scope.querySelector('#jisaFestStage') || scope.querySelector('.jisa-fest-stage');

                if (stage) {
                    const frag = document.createDocumentFragment();

                    // Floating Orange, Pink, Gold & White Flower Petals
                    if (gc.flower_petals !== false) {
                        const pBase = petalDensity === 'high' ? 28 : (petalDensity === 'low' ? 12 : 20);
                        const pTotal = isDoc ? (isSmall ? 10 : pBase) : 14;
                        const colors = ['#EA580C', '#F472B6', '#FACC15', '#FFFDF7'];
                        for (let i = 0; i < pTotal; i++) {
                            const pt = document.createElement('span');
                            pt.className = 'gc-petal';
                            pt.innerHTML = GANESHA_SVGS.petal.replaceAll('CURRENT_FILL', colors[i % colors.length]);
                            const dur = (10 + (i % 6)) * speedScale;
                            pt.style.left = (((i * 29) + 5) % 94) + '%';
                            pt.style.width = (12 + (i % 5)) + 'px';
                            pt.style.setProperty('--vp-dur', dur.toFixed(2) + 's');
                            pt.style.setProperty('--vp-del', (-1 * ((i * 1.8) % dur)).toFixed(2) + 's');
                            pt.style.setProperty('--vp-drift', (((i % 2 === 0 ? 1 : -1) * 20) + 'px'));
                            frag.appendChild(pt);
                        }
                    }

                    // Floating Marigold Flowers
                    if (gc.marigold_decorations !== false) {
                        const mCount = isDoc ? (isSmall ? 4 : 8) : 5;
                        for (let m = 0; m < mCount; m++) {
                            const fl = document.createElement('span');
                            fl.className = 'gc-marigold-float';
                            fl.innerHTML = GANESHA_SVGS.marigold;
                            const dur = (13 + (m % 5)) * speedScale;
                            fl.style.left = (((m * 31) + 7) % 91) + '%';
                            fl.style.width = (18 + (m % 3) * 4) + 'px';
                            fl.style.setProperty('--gc-mdur', dur.toFixed(2) + 's');
                            fl.style.setProperty('--gc-mdel', (-1 * ((m * 2.2) % dur)).toFixed(2) + 's');
                            fl.style.setProperty('--vp-drift', (((m % 2 === 0 ? 1 : -1) * 24) + 'px'));
                            frag.appendChild(fl);
                        }
                    }

                    // Animated Floating Modak Decorations
                    if (gc.modak_decoration !== false) {
                        const kCount = isDoc ? (isSmall ? 3 : 7) : 4;
                        for (let k = 0; k < kCount; k++) {
                            const mk = document.createElement('span');
                            mk.className = 'gc-modak-float';
                            mk.innerHTML = GANESHA_SVGS.modak;
                            const kd = (12 + (k % 5)) * speedScale;
                            mk.style.left = (((k * 26) + 9) % 88) + '%';
                            mk.style.setProperty('--gc-kdur', kd.toFixed(2) + 's');
                            mk.style.setProperty('--gc-kdel', (-1 * ((k * 2.1) % kd)).toFixed(2) + 's');
                            frag.appendChild(mk);
                        }
                    }

                    // Golden Glowing Particles
                    if (gc.golden_particles !== false) {
                        const gCount = particleIntensity === 'high' ? 26 : (particleIntensity === 'low' ? 10 : 18);
                        const finalG = isDoc ? (isSmall ? 8 : gCount) : 10;
                        for (let g = 0; g < finalG; g++) {
                            const orb = document.createElement('span');
                            orb.className = 'gc-gold-particle';
                            const sz = 6 + ((g * 3) % 8);
                            const gd = (4 + (g % 4) * 1.1) * speedScale;
                            orb.style.width = sz + 'px';
                            orb.style.height = sz + 'px';
                            orb.style.left = (((g * 23) + 6) % 92) + '%';
                            orb.style.top = (((g * 19) + 8) % 86) + '%';
                            orb.style.setProperty('--vp-gdur', gd.toFixed(2) + 's');
                            orb.style.setProperty('--vp-gdel', (-1 * ((g * 0.9) % gd)).toFixed(2) + 's');
                            frag.appendChild(orb);
                        }
                    }

                    stage.appendChild(frag);
                }

                // Navbar Marigold Toran & Brand Modak/Ganesha Emblem
                if (gc.marigold_decorations !== false) {
                    const navLights = scope.querySelector('#jisaFestNavLights');
                    if (navLights) navLights.innerHTML = this.buildGcNavToranHtml(isDoc ? 24 : 14);
                }

                if (gc.modak_decoration !== false) {
                    const brandAccent = scope.querySelector('#jisaFestBrandAccent');
                    if (brandAccent) brandAccent.innerHTML = GANESHA_SVGS.brandIcon;

                    const heroLeft = scope.querySelector('#jisaFestHeroCornerLeft');
                    if (heroLeft) heroLeft.innerHTML = GANESHA_SVGS.modakCorner;
                }

                if (gc.diya_animation !== false) {
                    const heroRight = scope.querySelector('#jisaFestHeroCornerRight');
                    if (heroRight) heroRight.innerHTML = GANESHA_SVGS.diyaCorner;
                }

                if (gc.rangoli_decoration !== false) {
                    const footerLeft = scope.querySelector('#jisaFestFooterCornerLeft');
                    if (footerLeft) footerLeft.innerHTML = GANESHA_SVGS.rangoliCorner;
                }

                if (gc.divine_light !== false) {
                    const heroSparkles = scope.querySelector('#jisaFestHeroSparkles');
                    if (heroSparkles) heroSparkles.innerHTML = '<span class="gc-hero-rays" aria-hidden="true"></span>';
                }
            }

            // Dedicated Lord Ganesha, Mandap, Rangoli, Modak & Mushak Footer Scene
            if (gc.footer_animation !== false) {
                const mount = scope.querySelector('#jisaFestFooterScene');
                const tpl = scope.querySelector('#tplGaneshChaturthiFooter') || document.getElementById('tplGaneshChaturthiFooter');
                if (mount && tpl) {
                    mount.innerHTML = '';
                    mount.appendChild(tpl.content.cloneNode(true));
                    const scene = mount.querySelector('.gc-footer-scene');
                    if (scene) {
                        if (gc.lord_ganesha_visual === false) scene.classList.add('gc-no-ganesha');
                        if (gc.flower_petals === false) scene.classList.add('gc-no-petals');
                        if (gc.marigold_decorations === false) scene.classList.add('gc-no-marigold');
                        if (gc.golden_particles === false) scene.classList.add('gc-no-particles');
                        if (gc.divine_light === false) scene.classList.add('gc-no-light');
                        if (gc.diya_animation === false) scene.classList.add('gc-no-diya');
                        if (gc.rangoli_decoration === false) scene.classList.add('gc-no-rangoli');
                        if (gc.modak_decoration === false) scene.classList.add('gc-no-modak');
                        if (gc.mushak_decoration === false) scene.classList.add('gc-no-mushak');
                    }
                }
            }

            // Editable Ganesh Chaturthi Greeting Message
            if (gc.show_message !== false) {
                const pos = gc.message_position || 'footer';
                const badge = this.escapeHtml(gc.message_badge || 'गणपति बाप्पा मोरया!');
                const title = this.escapeHtml(gc.message_title || 'Happy Ganesh Chaturthi');
                const subtitle = this.escapeHtml(gc.message_subtitle || 'May Lord Ganesha Bless Your Life With Happiness, Wisdom & Prosperity');

                if (pos === 'hero' || pos === 'both') {
                    const heroBadge = scope.querySelector('#jisaFestHeroBadge');
                    if (heroBadge) {
                        heroBadge.innerHTML = `<div class="fest-badge-pill fest-badge-pill--ganesha"><span class="gc-msg-badge">&#129694; ${badge}</span><span>${title}</span><span class="gc-msg-sub">${subtitle}</span></div>`;
                    }
                }

                if (pos === 'footer' || pos === 'both') {
                    const footerGreeting = scope.querySelector('#jisaFestFooterGreeting');
                    if (footerGreeting) {
                        footerGreeting.innerHTML = `<div class="fest-footer-greeting fest-footer-greeting--ganesha"><span class="gc-greet-badge">${badge}</span><span class="gc-greet-title">${title}</span><span class="gc-greet-sub">&mdash; ${subtitle}</span></div>`;
                    }
                }
            }
        },

        buildNvNavLightsHtml(count) {
            const colors = ['#DB2777', '#FACC15', '#EA580C', '#6D28D9', '#047857', '#1D4ED8'];
            let bulbs = '';
            for (let i = 0; i < count; i++) {
                const c = colors[i % colors.length];
                bulbs += `<span class="nv-nav-bulb" style="background:${c};color:${c};animation-delay:${((i % 5) * 0.25).toFixed(2)}s;"></span>`;
            }
            return `<div class="nv-nav-lights" aria-hidden="true">${bulbs}</div>`;
        },

        applyNavratri(config, scope, targetRoot, isDoc, reduced) {
            const nv = config.navratri_settings || {};
            if (nv.enabled === false) {
                return;
            }

            const speed = nv.speed || 'medium';
            const dancerCount = Math.max(1, Math.min(12, Number(nv.dancer_count || 6)));
            const moveIntensity = nv.movement_intensity || 'medium';
            const dandiyaSpeed = nv.dandiya_speed || 'medium';
            const particleDensity = nv.particle_density || 'medium';
            const lightIntensity = nv.light_intensity || 'medium';

            targetRoot.style.setProperty('--fest-primary', '#DB2777');
            targetRoot.style.setProperty('--fest-secondary', '#6D28D9');
            targetRoot.style.setProperty('--fest-accent', '#FACC15');
            targetRoot.setAttribute('data-fest-speed', speed);
            targetRoot.setAttribute('data-fest-preset', 'navratri');
            targetRoot.setAttribute('data-nv-dandiya-speed', dandiyaSpeed);
            targetRoot.setAttribute('data-nv-move', moveIntensity);
            targetRoot.setAttribute('data-nv-light', lightIntensity);

            if (isDoc) {
                document.body.classList.add('jisa-fest-active', 'jisa-navratri-active');
                if (nv.festive_lights !== false) document.body.classList.add('nv-lights-on');
                if (nv.desktop_enabled === false) document.body.classList.add('jisa-fest-desktop-off');
                if (nv.mobile_enabled === false) document.body.classList.add('jisa-fest-mobile-off');
            }

            if (!reduced) {
                const isSmall = isDoc ? window.innerWidth < 768 : false;
                const speedScale = speed === 'fast' ? 0.65 : (speed === 'slow' ? 1.48 : 1);
                const stage = scope.querySelector('#jisaFestStage') || scope.querySelector('.jisa-fest-stage');

                if (stage) {
                    const frag = document.createDocumentFragment();

                    // Floating Garba Dancers Medallions (Scaled by dancer_count)
                    if (nv.garba_dancers !== false) {
                        const dTotal = isDoc ? (isSmall ? Math.min(4, dancerCount) : dancerCount) : Math.min(5, dancerCount);
                        const dColors = ['#B91C1C', '#DB2777', '#047857', '#EA580C', '#6D28D9', '#1D4ED8'];
                        for (let d = 0; d < dTotal; d++) {
                            const orb = document.createElement('div');
                            orb.className = 'nv-garba-orb';
                            orb.innerHTML = NAVRATRI_SVGS.garbaDancerOrb.replaceAll('CURRENT_FILL', dColors[d % dColors.length]);
                            const dur = (13 + (d % 5) * 1.4) * speedScale;
                            orb.style.left = (((d * 19) + 5) % 88) + '%';
                            orb.style.top = (16 + ((d * 14) % 58)) + '%';
                            orb.style.setProperty('--nv-gdur', dur.toFixed(2) + 's');
                            orb.style.setProperty('--nv-gdel', (-1 * ((d * 2.1) % dur)).toFixed(2) + 's');
                            frag.appendChild(orb);
                        }
                    }

                    // Colorful Floating Flower Petals
                    if (nv.flower_petals !== false) {
                        const pBase = particleDensity === 'high' ? 28 : (particleDensity === 'low' ? 12 : 20);
                        const pTotal = isDoc ? (isSmall ? 10 : pBase) : 14;
                        const colors = ['#DB2777', '#FACC15', '#EA580C', '#6D28D9', '#047857'];
                        for (let i = 0; i < pTotal; i++) {
                            const pt = document.createElement('span');
                            pt.className = 'nv-petal';
                            pt.innerHTML = NAVRATRI_SVGS.petal.replaceAll('CURRENT_FILL', colors[i % colors.length]);
                            const dur = (10 + (i % 6)) * speedScale;
                            pt.style.left = (((i * 29) + 5) % 94) + '%';
                            pt.style.width = (12 + (i % 5)) + 'px';
                            pt.style.setProperty('--vp-dur', dur.toFixed(2) + 's');
                            pt.style.setProperty('--vp-del', (-1 * ((i * 1.8) % dur)).toFixed(2) + 's');
                            pt.style.setProperty('--vp-drift', (((i % 2 === 0 ? 1 : -1) * 20) + 'px'));
                            frag.appendChild(pt);
                        }
                    }

                    // Golden Glowing Particles
                    if (nv.golden_particles !== false) {
                        const gCount = particleDensity === 'high' ? 26 : (particleDensity === 'low' ? 10 : 18);
                        const finalG = isDoc ? (isSmall ? 8 : gCount) : 10;
                        for (let g = 0; g < finalG; g++) {
                            const orb = document.createElement('span');
                            orb.className = 'nv-gold-particle';
                            const sz = 6 + ((g * 3) % 8);
                            const gd = (4 + (g % 4) * 1.1) * speedScale;
                            orb.style.width = sz + 'px';
                            orb.style.height = sz + 'px';
                            orb.style.left = (((g * 23) + 6) % 92) + '%';
                            orb.style.top = (((g * 19) + 8) % 86) + '%';
                            orb.style.setProperty('--vp-gdur', gd.toFixed(2) + 's');
                            orb.style.setProperty('--vp-gdel', (-1 * ((g * 0.9) % gd)).toFixed(2) + 's');
                            frag.appendChild(orb);
                        }
                    }

                    stage.appendChild(frag);
                }

                // Navbar Festive String Lights & Dandiya Brand Accent
                if (nv.festive_lights !== false) {
                    const navLights = scope.querySelector('#jisaFestNavLights');
                    if (navLights) navLights.innerHTML = this.buildNvNavLightsHtml(isDoc ? 26 : 14);

                    const heroSparkles = scope.querySelector('#jisaFestHeroSparkles');
                    if (heroSparkles) heroSparkles.innerHTML = '<span class="nv-hero-lights" aria-hidden="true"></span>';
                }

                if (nv.dandiya_animation !== false) {
                    const brandAccent = scope.querySelector('#jisaFestBrandAccent');
                    if (brandAccent) brandAccent.innerHTML = NAVRATRI_SVGS.brandDandiya;

                    const heroRight = scope.querySelector('#jisaFestHeroCornerRight');
                    if (heroRight) heroRight.innerHTML = NAVRATRI_SVGS.dandiyaCorner;
                }

                if (nv.traditional_patterns !== false) {
                    const heroLeft = scope.querySelector('#jisaFestHeroCornerLeft');
                    if (heroLeft) heroLeft.innerHTML = NAVRATRI_SVGS.bandhaniCorner;
                }

                if (nv.decorative_diyas !== false) {
                    const footerLeft = scope.querySelector('#jisaFestFooterCornerLeft');
                    if (footerLeft) footerLeft.innerHTML = NAVRATRI_SVGS.diyaCorner;
                }
            }

            // Dedicated Gujarati Garba, Dandiya & Mataji Footer Scene
            if (nv.footer_animation !== false) {
                const mount = scope.querySelector('#jisaFestFooterScene');
                const tpl = scope.querySelector('#tplNavratriFooter') || document.getElementById('tplNavratriFooter');
                if (mount && tpl) {
                    mount.innerHTML = '';
                    mount.appendChild(tpl.content.cloneNode(true));
                    const scene = mount.querySelector('.nv-footer-scene');
                    if (scene) {
                        if (nv.garba_dancers === false) scene.classList.add('nv-no-garba');
                        if (nv.dandiya_animation === false) scene.classList.add('nv-no-dandiya');
                        if (nv.mataji_visual === false) scene.classList.add('nv-no-mataji');
                        if (nv.festive_lights === false) scene.classList.add('nv-no-lights');
                        if (nv.flower_petals === false) scene.classList.add('nv-no-petals');
                        if (nv.golden_particles === false) scene.classList.add('nv-no-particles');
                        if (nv.decorative_diyas === false) scene.classList.add('nv-no-diyas');
                        if (nv.traditional_patterns === false) scene.classList.add('nv-no-patterns');
                    }
                }
            }

            // Editable Navratri Greeting Message
            if (nv.show_message !== false) {
                const pos = nv.message_position || 'footer';
                const badge = this.escapeHtml(nv.message_badge || 'જય માતાજી!');
                const title = this.escapeHtml(nv.message_title || 'Happy Navratri');
                const subtitle = this.escapeHtml(nv.message_subtitle || 'Celebrate the Colors of Tradition, Devotion & Garba');
                const gujHero = (nv.show_gujarati !== false && nv.message_gujarati)
                    ? `<span class="nv-msg-guj">${this.escapeHtml(nv.message_gujarati)}</span>`
                    : '';
                const gujFooter = (nv.show_gujarati !== false && nv.message_gujarati)
                    ? `<span class="nv-greet-guj">${this.escapeHtml(nv.message_gujarati)}</span>`
                    : '';

                if (pos === 'hero' || pos === 'both') {
                    const heroBadge = scope.querySelector('#jisaFestHeroBadge');
                    if (heroBadge) {
                        heroBadge.innerHTML = `<div class="fest-badge-pill fest-badge-pill--navratri"><span class="nv-msg-badge">&#127988; ${badge}</span><span>${title}</span>${gujHero}<span class="nv-msg-sub">${subtitle}</span></div>`;
                    }
                }

                if (pos === 'footer' || pos === 'both') {
                    const footerGreeting = scope.querySelector('#jisaFestFooterGreeting');
                    if (footerGreeting) {
                        footerGreeting.innerHTML = `<div class="fest-footer-greeting fest-footer-greeting--navratri"><span class="nv-greet-badge">${badge}</span><span class="nv-greet-title">${title}</span>${gujFooter}<span class="nv-greet-sub">&mdash; ${subtitle}</span></div>`;
                    }
                }
            }
        },

        buildDsNavFlagsHtml(count) {
            const colors = ['#EA580C', '#FACC15', '#991B1B'];
            let flags = '';
            for (let i = 0; i < count; i++) {
                flags += `<span class="ds-nav-pennant" style="--ds-fc:${colors[i % colors.length]};"></span>`;
            }
            return `<div class="ds-nav-flags" aria-hidden="true">${flags}</div>`;
        },

        applyDussehra(config, scope, targetRoot, isDoc, reduced) {
            const ds = config.dussehra_settings || {};
            if (ds.enabled === false) {
                return;
            }

            const speed = ds.speed || 'medium';
            const density = ds.particle_density || 'medium';
            const fireIntensity = ds.fire_intensity || 'medium';
            const fwFreq = ds.fireworks_frequency || 'medium';
            const ravanSize = ds.ravan_size || 'medium';
            const playMode = ds.play_mode || 'loop';
            const durationSec = Math.max(8, Math.min(24, Number(ds.animation_duration || 14)));

            targetRoot.style.setProperty('--fest-primary', '#EA580C');
            targetRoot.style.setProperty('--fest-secondary', '#991B1B');
            targetRoot.style.setProperty('--fest-accent', '#FACC15');
            targetRoot.style.setProperty('--ds-dahan-dur', durationSec + 's');
            targetRoot.setAttribute('data-fest-speed', speed);
            targetRoot.setAttribute('data-fest-preset', 'dussehra');
            targetRoot.setAttribute('data-ds-ravan-size', ravanSize);
            targetRoot.setAttribute('data-ds-fire', fireIntensity);
            targetRoot.setAttribute('data-ds-fw', fwFreq);
            targetRoot.setAttribute('data-ds-play', playMode);

            if (isDoc) {
                document.body.classList.add('jisa-fest-active', 'jisa-dussehra-active');
                if (ds.golden_particles !== false) document.body.classList.add('ds-glow-on');
                if (ds.desktop_enabled === false) document.body.classList.add('jisa-fest-desktop-off');
                if (ds.mobile_enabled === false) document.body.classList.add('jisa-fest-mobile-off');
            }

            if (!reduced) {
                const isSmall = isDoc ? window.innerWidth < 768 : false;
                const speedScale = speed === 'fast' ? 0.65 : (speed === 'slow' ? 1.48 : 1);
                const stage = scope.querySelector('#jisaFestStage') || scope.querySelector('.jisa-fest-stage');

                if (stage) {
                    const frag = document.createDocumentFragment();

                    // Marigold Petals
                    if (ds.flower_petals !== false) {
                        const pBase = density === 'high' ? 28 : (density === 'low' ? 12 : 20);
                        const pTotal = isDoc ? (isSmall ? 10 : pBase) : 14;
                        const colors = ['#EA580C', '#FACC15', '#991B1B', '#F59E0B'];
                        for (let i = 0; i < pTotal; i++) {
                            const pt = document.createElement('span');
                            pt.className = 'ds-petal';
                            pt.innerHTML = DUSSEHRA_SVGS.petal.replaceAll('CURRENT_FILL', colors[i % colors.length]);
                            const dur = (10 + (i % 6)) * speedScale;
                            pt.style.left = (((i * 29) + 5) % 94) + '%';
                            pt.style.width = (12 + (i % 5)) + 'px';
                            pt.style.setProperty('--vp-dur', dur.toFixed(2) + 's');
                            pt.style.setProperty('--vp-del', (-1 * ((i * 1.8) % dur)).toFixed(2) + 's');
                            pt.style.setProperty('--vp-drift', (((i % 2 === 0 ? 1 : -1) * 20) + 'px'));
                            frag.appendChild(pt);
                        }
                    }

                    // Golden Glowing Particles
                    if (ds.golden_particles !== false) {
                        const gCount = density === 'high' ? 26 : (density === 'low' ? 10 : 18);
                        const finalG = isDoc ? (isSmall ? 8 : gCount) : 10;
                        for (let g = 0; g < finalG; g++) {
                            const orb = document.createElement('span');
                            orb.className = 'ds-gold-particle';
                            const sz = 6 + ((g * 3) % 8);
                            const gd = (4 + (g % 4) * 1.1) * speedScale;
                            orb.style.width = sz + 'px';
                            orb.style.height = sz + 'px';
                            orb.style.left = (((g * 23) + 6) % 92) + '%';
                            orb.style.top = (((g * 19) + 8) % 86) + '%';
                            orb.style.setProperty('--vp-gdur', gd.toFixed(2) + 's');
                            orb.style.setProperty('--vp-gdel', (-1 * ((g * 0.9) % gd)).toFixed(2) + 's');
                            frag.appendChild(orb);
                        }
                    }

                    // Rising Golden Sparks & Glowing Embers
                    if (ds.golden_sparks !== false) {
                        const sCount = density === 'high' ? 18 : (density === 'low' ? 6 : 12);
                        const finalS = isDoc ? (isSmall ? 5 : sCount) : 7;
                        for (let s = 0; s < finalS; s++) {
                            const sp = document.createElement('span');
                            sp.className = 'ds-spark-orb';
                            const sd = (9 + (s % 5)) * speedScale;
                            sp.style.left = (((s * 21) + 12) % 84) + '%';
                            sp.style.setProperty('--ds-sdur', sd.toFixed(2) + 's');
                            sp.style.setProperty('--ds-sdel', (-1 * ((s * 1.6) % sd)).toFixed(2) + 's');
                            frag.appendChild(sp);
                        }
                    }

                    // Celebratory Fireworks Bursts
                    if (ds.fireworks !== false) {
                        const fwCount = fwFreq === 'high' ? 5 : (fwFreq === 'low' ? 2 : 3);
                        const finalFw = isDoc ? (isSmall ? 2 : fwCount) : 2;
                        for (let f = 0; f < finalFw; f++) {
                            const fw = document.createElement('div');
                            fw.className = 'ds-firework-stage';
                            fw.innerHTML = DUSSEHRA_SVGS.firework;
                            fw.style.left = (16 + ((f * 27) % 68)) + '%';
                            fw.style.top = (12 + ((f * 13) % 34)) + '%';
                            fw.style.setProperty('--ds-fwdel', (f * 1.1).toFixed(1) + 's');
                            frag.appendChild(fw);
                        }
                    }

                    stage.appendChild(frag);
                }

                // Navbar Saffron Flags & Ceremonial Dhanush Accent
                if (ds.saffron_flags !== false) {
                    const navLights = scope.querySelector('#jisaFestNavLights');
                    if (navLights) navLights.innerHTML = this.buildDsNavFlagsHtml(isDoc ? 26 : 14);
                }

                if (ds.ravan_effigy !== false || ds.golden_particles !== false) {
                    const brandAccent = scope.querySelector('#jisaFestBrandAccent');
                    if (brandAccent) brandAccent.innerHTML = DUSSEHRA_SVGS.brandDhanush;

                    const heroLeft = scope.querySelector('#jisaFestHeroCornerLeft');
                    if (heroLeft) heroLeft.innerHTML = DUSSEHRA_SVGS.dhanushCorner;

                    const heroSparkles = scope.querySelector('#jisaFestHeroSparkles');
                    if (heroSparkles) heroSparkles.innerHTML = '<span class="ds-hero-rays" aria-hidden="true"></span>';
                }

                if (ds.diya_decorations !== false) {
                    const heroRight = scope.querySelector('#jisaFestHeroCornerRight');
                    if (heroRight) heroRight.innerHTML = DUSSEHRA_SVGS.diyaCorner;

                    const footerLeft = scope.querySelector('#jisaFestFooterCornerLeft');
                    if (footerLeft) footerLeft.innerHTML = DUSSEHRA_SVGS.diyaCorner;
                }
            }

            // Dedicated Dussehra Sunset, Ravan Effigy & Ravan Dahan Footer Scene
            if (ds.footer_animation !== false) {
                const mount = scope.querySelector('#jisaFestFooterScene');
                const tpl = scope.querySelector('#tplDussehraFooter') || document.getElementById('tplDussehraFooter');
                if (mount && tpl) {
                    mount.innerHTML = '';
                    mount.appendChild(tpl.content.cloneNode(true));
                    const scene = mount.querySelector('.ds-footer-scene');
                    if (scene) {
                        if (ds.ravan_effigy === false) scene.classList.add('ds-no-ravan');
                        if (ds.ten_head_visual === false) scene.classList.add('ds-no-tenheads');
                        if (ds.ravan_dahan === false) scene.classList.add('ds-no-dahan');
                        if (ds.golden_sparks === false) scene.classList.add('ds-no-sparks');
                        if (ds.fireworks === false) scene.classList.add('ds-no-fireworks');
                        if (ds.flower_petals === false) scene.classList.add('ds-no-petals');
                        if (ds.saffron_flags === false) scene.classList.add('ds-no-flags');
                        if (ds.diya_decorations === false) scene.classList.add('ds-no-diyas');
                        if (ds.golden_particles === false) scene.classList.add('ds-no-particles');
                    }
                }
            }

            // Editable Dussehra Greeting Message
            if (ds.show_message !== false) {
                const pos = ds.message_position || 'footer';
                const badge = this.escapeHtml(ds.message_badge || 'जय श्री राम!');
                const title = this.escapeHtml(ds.message_title || 'Happy Dussehra');
                const subtitle = this.escapeHtml(ds.message_subtitle || 'Celebrating the Victory of Good Over Evil');
                const gujHero = (ds.show_gujarati !== false && ds.message_gujarati)
                    ? `<span class="ds-msg-guj">${this.escapeHtml(ds.message_gujarati)}</span>`
                    : '';
                const gujFooter = (ds.show_gujarati !== false && ds.message_gujarati)
                    ? `<span class="ds-greet-guj">${this.escapeHtml(ds.message_gujarati)}</span>`
                    : '';

                if (pos === 'hero' || pos === 'both') {
                    const heroBadge = scope.querySelector('#jisaFestHeroBadge');
                    if (heroBadge) {
                        heroBadge.innerHTML = `<div class="fest-badge-pill fest-badge-pill--dussehra"><span class="ds-msg-badge">&#127993; ${badge}</span><span>${title}</span>${gujHero}<span class="ds-msg-sub">${subtitle}</span></div>`;
                    }
                }

                if (pos === 'footer' || pos === 'both') {
                    const footerGreeting = scope.querySelector('#jisaFestFooterGreeting');
                    if (footerGreeting) {
                        footerGreeting.innerHTML = `<div class="fest-footer-greeting fest-footer-greeting--dussehra"><span class="ds-greet-badge">${badge}</span><span class="ds-greet-title">${title}</span>${gujFooter}<span class="ds-greet-sub">&mdash; ${subtitle}</span></div>`;
                    }
                }
            }
        },

        buildDwNavFairyHtml(count) {
            const colors = ['#FEF08A', '#FACC15', '#EA580C', '#B91C1C', '#FFFBEB'];
            let bulbs = '';
            for (let i = 0; i < count; i++) {
                const c = colors[i % colors.length];
                bulbs += `<span class="dw-fairy-bulb" style="background:${c};color:${c};animation-delay:${((i % 5) * 0.24).toFixed(2)}s;"></span>`;
            }
            return `<div class="dw-nav-fairy" aria-hidden="true">${bulbs}</div>`;
        },

        applyDiwali(config, scope, targetRoot, isDoc, reduced) {
            const dw = config.diwali_settings || {};
            if (dw.enabled === false) {
                return;
            }

            const speed = dw.speed || 'medium';
            const diyaQty = dw.diya_quantity || 'medium';
            const fwFreq = dw.fireworks_frequency || 'medium';
            const particleDensity = dw.particle_density || 'medium';
            const lightIntensity = dw.light_intensity || 'medium';
            const rangoliSize = dw.rangoli_size || 'medium';

            targetRoot.style.setProperty('--fest-primary', '#D97706');
            targetRoot.style.setProperty('--fest-secondary', '#881337');
            targetRoot.style.setProperty('--fest-accent', '#FACC15');
            targetRoot.setAttribute('data-fest-speed', speed);
            targetRoot.setAttribute('data-fest-preset', 'diwali');
            targetRoot.setAttribute('data-dw-flame', dw.diya_flame === false ? 'off' : 'on');
            targetRoot.setAttribute('data-dw-light', lightIntensity);
            targetRoot.setAttribute('data-dw-rangoli-size', rangoliSize);
            targetRoot.setAttribute('data-dw-fw', fwFreq);

            if (isDoc) {
                document.body.classList.add('jisa-fest-active', 'jisa-diwali-active');
                if (dw.fairy_lights !== false || dw.golden_particles !== false) {
                    document.body.classList.add('dw-light-on');
                }
                if (dw.desktop_enabled === false) document.body.classList.add('jisa-fest-desktop-off');
                if (dw.mobile_enabled === false) document.body.classList.add('jisa-fest-mobile-off');
            }

            if (!reduced) {
                const isSmall = isDoc ? window.innerWidth < 768 : false;
                const speedScale = speed === 'fast' ? 0.65 : (speed === 'slow' ? 1.48 : 1);
                const stage = scope.querySelector('#jisaFestStage') || scope.querySelector('.jisa-fest-stage');

                if (stage) {
                    const frag = document.createDocumentFragment();

                    // Floating Glowing Clay Diyas
                    if (dw.floating_diyas !== false) {
                        const dBase = diyaQty === 'high' ? 8 : (diyaQty === 'low' ? 3 : 5);
                        const dTotal = isDoc ? (isSmall ? 3 : dBase) : Math.min(4, dBase);
                        for (let d = 0; d < dTotal; d++) {
                            const dy = document.createElement('div');
                            dy.className = 'dw-diya-float';
                            dy.innerHTML = DIWALI_SVGS.floatingDiya;
                            const dur = (12 + d * 2.5) * speedScale;
                            dy.style.width = (28 + (d % 3) * 8) + 'px';
                            dy.style.left = (((d * 21) + 7) % 88) + '%';
                            dy.style.top = (16 + ((d * 17) % 60)) + '%';
                            dy.style.setProperty('--dw-ddur', dur.toFixed(1) + 's');
                            dy.style.setProperty('--dw-ddel', (-1 * ((d * 2.2) % dur)).toFixed(1) + 's');
                            frag.appendChild(dy);
                        }
                    }

                    // Occasional Colorful Sky Fireworks (Gold, Orange, Red, Purple)
                    if (dw.fireworks !== false) {
                        const fwCount = fwFreq === 'high' ? 5 : (fwFreq === 'low' ? 2 : 3);
                        const finalFw = isDoc ? (isSmall ? 2 : fwCount) : 2;
                        const palettes = [
                            ['#FACC15', '#EA580C'],
                            ['#B91C1C', '#9333EA'],
                            ['#FACC15', '#9333EA']
                        ];
                        for (let f = 0; f < finalFw; f++) {
                            const fw = document.createElement('div');
                            fw.className = 'dw-fw-stage';
                            const pair = palettes[f % palettes.length];
                            fw.innerHTML = DIWALI_SVGS.firework
                                .replace('CURRENT_STROKE1', pair[0])
                                .replace('CURRENT_STROKE2', pair[1]);
                            fw.style.left = (14 + ((f * 27) % 70)) + '%';
                            fw.style.top = (10 + ((f * 13) % 34)) + '%';
                            fw.style.setProperty('--dw-fwdel', (f * 1.2).toFixed(1) + 's');
                            frag.appendChild(fw);
                        }
                    }

                    // Falling Flower Petals
                    if (dw.flower_petals !== false) {
                        const pBase = particleDensity === 'high' ? 28 : (particleDensity === 'low' ? 12 : 20);
                        const pTotal = isDoc ? (isSmall ? 10 : pBase) : 14;
                        const colors = ['#FACC15', '#EA580C', '#B91C1C', '#FFFBEB'];
                        for (let i = 0; i < pTotal; i++) {
                            const pt = document.createElement('span');
                            pt.className = 'dw-petal';
                            pt.innerHTML = DIWALI_SVGS.petal.replaceAll('CURRENT_FILL', colors[i % colors.length]);
                            const dur = (10 + (i % 6)) * speedScale;
                            pt.style.left = (((i * 29) + 5) % 94) + '%';
                            pt.style.width = (12 + (i % 5)) + 'px';
                            pt.style.setProperty('--vp-dur', dur.toFixed(2) + 's');
                            pt.style.setProperty('--vp-del', (-1 * ((i * 1.8) % dur)).toFixed(2) + 's');
                            pt.style.setProperty('--vp-drift', (((i % 2 === 0 ? 1 : -1) * 20) + 'px'));
                            frag.appendChild(pt);
                        }
                    }

                    // Golden Sparkle Particles
                    if (dw.golden_particles !== false) {
                        const gCount = particleDensity === 'high' ? 28 : (particleDensity === 'low' ? 10 : 18);
                        const finalG = isDoc ? (isSmall ? 8 : gCount) : 10;
                        for (let g = 0; g < finalG; g++) {
                            const orb = document.createElement('span');
                            orb.className = 'dw-gold-particle';
                            const sz = 6 + ((g * 3) % 8);
                            const gd = (4 + (g % 4) * 1.1) * speedScale;
                            orb.style.width = sz + 'px';
                            orb.style.height = sz + 'px';
                            orb.style.left = (((g * 23) + 6) % 92) + '%';
                            orb.style.top = (((g * 19) + 8) % 86) + '%';
                            orb.style.setProperty('--vp-gdur', gd.toFixed(2) + 's');
                            orb.style.setProperty('--vp-gdel', (-1 * ((g * 0.9) % gd)).toFixed(2) + 's');
                            frag.appendChild(orb);
                        }
                    }

                    stage.appendChild(frag);
                }

                // Navbar Warm Fairy Lights & Diya Brand Icon
                if (dw.fairy_lights !== false) {
                    const navLights = scope.querySelector('#jisaFestNavLights');
                    if (navLights) navLights.innerHTML = this.buildDwNavFairyHtml(isDoc ? 26 : 14);
                }

                if (dw.floating_diyas !== false) {
                    const brandAccent = scope.querySelector('#jisaFestBrandAccent');
                    if (brandAccent) brandAccent.innerHTML = DIWALI_SVGS.brandDiya;
                }

                if (dw.golden_particles !== false || dw.fairy_lights !== false) {
                    const heroSparkles = scope.querySelector('#jisaFestHeroSparkles');
                    if (heroSparkles) heroSparkles.innerHTML = '<span class="dw-hero-rays" aria-hidden="true"></span>';
                }

                if (dw.decorative_lanterns !== false) {
                    const heroRight = scope.querySelector('#jisaFestHeroCornerRight');
                    if (heroRight) heroRight.innerHTML = DIWALI_SVGS.lanternCorner;
                }

                if (dw.rangoli_animation !== false) {
                    const heroLeft = scope.querySelector('#jisaFestHeroCornerLeft');
                    if (heroLeft) heroLeft.innerHTML = DIWALI_SVGS.rangoliCorner;

                    const footerLeft = scope.querySelector('#jisaFestFooterCornerLeft');
                    if (footerLeft) footerLeft.innerHTML = DIWALI_SVGS.rangoliCorner;
                }
            }

            // Dedicated Diwali House Entrance, Rangoli, Rows of Diyas & Lanterns Footer Scene
            if (dw.footer_animation !== false) {
                const mount = scope.querySelector('#jisaFestFooterScene');
                const tpl = scope.querySelector('#tplDiwaliFooter') || document.getElementById('tplDiwaliFooter');
                if (mount && tpl) {
                    mount.innerHTML = '';
                    mount.appendChild(tpl.content.cloneNode(true));
                    const scene = mount.querySelector('.dw-footer-scene');
                    if (scene) {
                        if (dw.floating_diyas === false) scene.classList.add('dw-no-diyas');
                        if (dw.fireworks === false) scene.classList.add('dw-no-fireworks');
                        if (dw.golden_particles === false) scene.classList.add('dw-no-particles');
                        if (dw.flower_petals === false) scene.classList.add('dw-no-petals');
                        if (dw.rangoli_animation === false) scene.classList.add('dw-no-rangoli');
                        if (dw.decorative_lanterns === false) scene.classList.add('dw-no-lanterns');
                        if (dw.fairy_lights === false) scene.classList.add('dw-no-fairy');
                        if (dw.toran_decorations === false) scene.classList.add('dw-no-toran');
                    }
                }
            }

            // Editable Diwali Greeting Message
            if (dw.show_message !== false) {
                const pos = dw.message_position || 'footer';
                const badge = this.escapeHtml(dw.message_badge || 'शुभ दीपावली!');
                const title = this.escapeHtml(dw.message_title || 'Happy Diwali');
                const subtitle = this.escapeHtml(dw.message_subtitle || 'May the Festival of Lights Bring Happiness, Prosperity & New Beginnings');
                const gujHero = (dw.show_gujarati !== false && dw.message_gujarati)
                    ? `<span class="dw-msg-guj">${this.escapeHtml(dw.message_gujarati)}</span>`
                    : '';
                const gujFooter = (dw.show_gujarati !== false && dw.message_gujarati)
                    ? `<span class="dw-greet-guj">${this.escapeHtml(dw.message_gujarati)}</span>`
                    : '';

                if (pos === 'hero' || pos === 'both') {
                    const heroBadge = scope.querySelector('#jisaFestHeroBadge');
                    if (heroBadge) {
                        heroBadge.innerHTML = `<div class="fest-badge-pill fest-badge-pill--diwali"><span class="dw-msg-badge">&#129684; ${badge}</span><span>${title}</span>${gujHero}<span class="dw-msg-sub">${subtitle}</span></div>`;
                    }
                }

                if (pos === 'footer' || pos === 'both') {
                    const footerGreeting = scope.querySelector('#jisaFestFooterGreeting');
                    if (footerGreeting) {
                        footerGreeting.innerHTML = `<div class="fest-footer-greeting fest-footer-greeting--diwali"><span class="dw-greet-badge">${badge}</span><span class="dw-greet-title">${title}</span>${gujFooter}<span class="dw-greet-sub">&mdash; ${subtitle}</span></div>`;
                    }
                }
            }
        },

        buildBdNavRibbonsHtml(count) {
            const colors = ['#B91C1C', '#FACC15', '#EC4899', '#EA580C', '#FFFBEB'];
            let bulbs = '';
            for (let i = 0; i < count; i++) {
                const c = colors[i % colors.length];
                bulbs += `<span class="bd-ribbon-node" style="background:${c};color:${c};animation-delay:${((i % 5) * 0.22).toFixed(2)}s;"></span>`;
            }
            return `<div class="bd-nav-ribbons" aria-hidden="true">${bulbs}</div>`;
        },

        applyBhaiDooj(config, scope, targetRoot, isDoc, reduced) {
            const bd = config.bhai_dooj_settings || {};
            if (bd.enabled === false) {
                return;
            }

            const speed = bd.speed || 'medium';
            const petalDensity = bd.petal_density || 'medium';
            const particleIntensity = bd.particle_intensity || 'medium';
            const thaliSize = bd.puja_thali_size || 'medium';
            const sceneSize = bd.human_scene_size || 'medium';

            targetRoot.style.setProperty('--fest-primary', '#B91C1C');
            targetRoot.style.setProperty('--fest-secondary', '#9F1239');
            targetRoot.style.setProperty('--fest-accent', '#FACC15');
            targetRoot.setAttribute('data-fest-speed', speed);
            targetRoot.setAttribute('data-fest-preset', 'bhai_dooj');
            targetRoot.setAttribute('data-bd-thali-size', thaliSize);
            targetRoot.setAttribute('data-bd-scene-size', sceneSize);
            targetRoot.setAttribute('data-bd-particle', particleIntensity);

            if (isDoc) {
                document.body.classList.add('jisa-fest-active', 'jisa-bhaidooj-active', 'bd-light-on');
                if (bd.desktop_enabled === false) document.body.classList.add('jisa-fest-desktop-off');
                if (bd.mobile_enabled === false) document.body.classList.add('jisa-fest-mobile-off');
            }

            if (!reduced) {
                const isSmall = isDoc ? window.innerWidth < 768 : false;
                const speedScale = speed === 'fast' ? 0.65 : (speed === 'slow' ? 1.48 : 1);
                const stage = scope.querySelector('#jisaFestStage') || scope.querySelector('.jisa-fest-stage');

                if (stage) {
                    const frag = document.createDocumentFragment();

                    // Floating Sacred Tilak Motifs
                    if (bd.tilak_ceremony !== false) {
                        const tCount = isDoc ? (isSmall ? 2 : 4) : 3;
                        for (let t = 0; t < tCount; t++) {
                            const tk = document.createElement('div');
                            tk.className = 'bd-tilak-float';
                            tk.innerHTML = BHAI_DOOJ_SVGS.tilakOrb;
                            tk.style.width = (34 + (t % 2) * 8) + 'px';
                            tk.style.left = (((t * 25) + 9) % 86) + '%';
                            tk.style.top = (18 + ((t * 17) % 52)) + '%';
                            tk.style.setProperty('--bd-tdur', (4.2 * speedScale).toFixed(1) + 's');
                            tk.style.setProperty('--bd-tdel', (t * 0.7).toFixed(1) + 's');
                            frag.appendChild(tk);
                        }
                    }

                    // Small Floating Illuminated Diyas
                    if (bd.diya_animation !== false) {
                        const dTotal = isDoc ? (isSmall ? 2 : 4) : 3;
                        for (let d = 0; d < dTotal; d++) {
                            const dy = document.createElement('div');
                            dy.className = 'bd-diya-float';
                            dy.innerHTML = BHAI_DOOJ_SVGS.floatingDiya;
                            const dur = (11 + d * 2.2) * speedScale;
                            dy.style.width = (28 + (d % 2) * 6) + 'px';
                            dy.style.left = (((d * 27) + 12) % 84) + '%';
                            dy.style.top = (28 + ((d * 19) % 50)) + '%';
                            dy.style.setProperty('--bd-ddur', dur.toFixed(1) + 's');
                            dy.style.setProperty('--bd-ddel', (-1 * (d * 2.1)).toFixed(1) + 's');
                            frag.appendChild(dy);
                        }
                    }

                    // Floating Festive Gift Boxes
                    if (bd.gift_boxes !== false) {
                        const gColors = ['#B91C1C', '#DB2777', '#9F1239'];
                        const gfTotal = isDoc ? (isSmall ? 2 : 3) : 2;
                        for (let gb = 0; gb < gfTotal; gb++) {
                            const gf = document.createElement('div');
                            gf.className = 'bd-gift-float';
                            gf.innerHTML = BHAI_DOOJ_SVGS.giftBox.replaceAll('CURRENT_FILL', gColors[gb % gColors.length]);
                            gf.style.width = (26 + (gb % 2) * 6) + 'px';
                            gf.style.left = (12 + ((gb * 34) % 76)) + '%';
                            gf.style.top = (62 + ((gb * 11) % 24)) + '%';
                            gf.style.setProperty('--bd-gdur', (4.8 * speedScale).toFixed(1) + 's');
                            gf.style.setProperty('--bd-gdel', (gb * 0.8).toFixed(1) + 's');
                            frag.appendChild(gf);
                        }
                    }

                    // Subtle Glowing Hearts (Sibling Bond)
                    if (bd.decorative_hearts !== false) {
                        const hColors = ['#EC4899', '#B91C1C', '#F43F5E'];
                        const hTotal = isDoc ? (isSmall ? 3 : 5) : 3;
                        for (let h = 0; h < hTotal; h++) {
                            const ht = document.createElement('div');
                            ht.className = 'bd-heart-float';
                            ht.innerHTML = BHAI_DOOJ_SVGS.glowHeart.replaceAll('CURRENT_FILL', hColors[h % hColors.length]);
                            ht.style.width = (18 + (h % 3) * 4) + 'px';
                            ht.style.left = (10 + ((h * 21) % 80)) + '%';
                            ht.style.top = (36 + ((h * 13) % 44)) + '%';
                            ht.style.setProperty('--bd-hdur', (5.6 * speedScale).toFixed(1) + 's');
                            ht.style.setProperty('--bd-hdel', (h * 0.9).toFixed(1) + 's');
                            frag.appendChild(ht);
                        }
                    }

                    // Floating Rose & Marigold Petals
                    if (bd.flower_petals !== false) {
                        const pBase = petalDensity === 'high' ? 28 : (petalDensity === 'low' ? 12 : 20);
                        const pTotal = isDoc ? (isSmall ? 10 : pBase) : 14;
                        const colors = ['#EC4899', '#F97316', '#DC2626', '#FACC15'];
                        for (let i = 0; i < pTotal; i++) {
                            const pt = document.createElement('span');
                            pt.className = 'bd-petal';
                            pt.innerHTML = BHAI_DOOJ_SVGS.petal.replaceAll('CURRENT_FILL', colors[i % colors.length]);
                            const dur = (10 + (i % 6)) * speedScale;
                            pt.style.left = (((i * 29) + 5) % 94) + '%';
                            pt.style.width = (12 + (i % 5)) + 'px';
                            pt.style.setProperty('--vp-dur', dur.toFixed(2) + 's');
                            pt.style.setProperty('--vp-del', (-1 * ((i * 1.8) % dur)).toFixed(2) + 's');
                            pt.style.setProperty('--vp-drift', (((i % 2 === 0 ? 1 : -1) * 20) + 'px'));
                            frag.appendChild(pt);
                        }
                    }

                    // Golden Glowing Particles
                    if (bd.golden_particles !== false) {
                        const gCount = particleIntensity === 'high' ? 28 : (particleIntensity === 'low' ? 10 : 18);
                        const finalG = isDoc ? (isSmall ? 8 : gCount) : 10;
                        for (let g = 0; g < finalG; g++) {
                            const orb = document.createElement('span');
                            orb.className = 'bd-gold-particle';
                            const sz = 6 + ((g * 3) % 8);
                            const gd = (4 + (g % 4) * 1.1) * speedScale;
                            orb.style.width = sz + 'px';
                            orb.style.height = sz + 'px';
                            orb.style.left = (((g * 23) + 6) % 92) + '%';
                            orb.style.top = (((g * 19) + 8) % 86) + '%';
                            orb.style.setProperty('--vp-gdur', gd.toFixed(2) + 's');
                            orb.style.setProperty('--vp-gdel', (-1 * ((g * 0.9) % gd)).toFixed(2) + 's');
                            frag.appendChild(orb);
                        }
                    }

                    stage.appendChild(frag);
                }

                // Navbar Ribbons & Brand Tilak Emblem
                if (bd.tilak_ceremony !== false) {
                    const brandAccent = scope.querySelector('#jisaFestBrandAccent');
                    if (brandAccent) brandAccent.innerHTML = BHAI_DOOJ_SVGS.brandTilak;
                }

                if (bd.golden_particles !== false || bd.tilak_ceremony !== false) {
                    const navLights = scope.querySelector('#jisaFestNavLights');
                    if (navLights) navLights.innerHTML = this.buildBdNavRibbonsHtml(isDoc ? 22 : 12);

                    const heroSparkles = scope.querySelector('#jisaFestHeroSparkles');
                    if (heroSparkles) heroSparkles.innerHTML = '<span class="bd-hero-rays" aria-hidden="true"></span>';
                }

                // Corner Ornate Puja Thali & Tilak Motif
                if (bd.puja_thali !== false) {
                    const heroLeft = scope.querySelector('#jisaFestHeroCornerLeft');
                    if (heroLeft) heroLeft.innerHTML = BHAI_DOOJ_SVGS.pujaThaliCorner;

                    const footerLeft = scope.querySelector('#jisaFestFooterCornerLeft');
                    if (footerLeft) footerLeft.innerHTML = BHAI_DOOJ_SVGS.pujaThaliCorner;
                }

                if (bd.tilak_ceremony !== false) {
                    const heroRight = scope.querySelector('#jisaFestHeroCornerRight');
                    if (heroRight) heroRight.innerHTML = BHAI_DOOJ_SVGS.tilakOrb;
                }
            }

            // Dedicated Bhai Dooj Brother-Sister, Tilak Ceremony & Puja Thali Footer Scene
            if (bd.footer_animation !== false) {
                const mount = scope.querySelector('#jisaFestFooterScene');
                const tpl = scope.querySelector('#tplBhaiDoojFooter') || document.getElementById('tplBhaiDoojFooter');
                if (mount && tpl) {
                    mount.innerHTML = '';
                    mount.appendChild(tpl.content.cloneNode(true));
                    const scene = mount.querySelector('.bd-footer-scene');
                    if (scene) {
                        if (bd.brother_sister_scene === false) scene.classList.add('bd-no-siblings');
                        if (bd.tilak_ceremony === false) scene.classList.add('bd-no-tilak');
                        if (bd.puja_thali === false) scene.classList.add('bd-no-thali');
                        if (bd.diya_animation === false) scene.classList.add('bd-no-diyas');
                        if (bd.flower_petals === false) scene.classList.add('bd-no-petals');
                        if (bd.golden_particles === false) scene.classList.add('bd-no-particles');
                        if (bd.gift_boxes === false) scene.classList.add('bd-no-gifts');
                        if (bd.decorative_hearts === false) scene.classList.add('bd-no-hearts');
                    }
                }
            }

            // Editable Bhai Dooj Greeting Message
            if (bd.show_message !== false) {
                const pos = bd.message_position || 'footer';
                const title = this.escapeHtml(bd.message_title || 'Happy Bhai Dooj!');
                const subtitle = this.escapeHtml(bd.message_subtitle || 'Celebrating the Beautiful Bond of Love Between Brothers & Sisters');
                const hiHero = (bd.show_hindi !== false && bd.message_hindi)
                    ? `<span class="bd-msg-hindi">${this.escapeHtml(bd.message_hindi)}</span>`
                    : '';
                const hiFooter = (bd.show_hindi !== false && bd.message_hindi)
                    ? `<span class="bd-greet-hindi">${this.escapeHtml(bd.message_hindi)}</span>`
                    : '';
                const gujHero = (bd.show_gujarati !== false && bd.message_gujarati)
                    ? `<span class="bd-msg-guj">${this.escapeHtml(bd.message_gujarati)}</span>`
                    : '';
                const gujFooter = (bd.show_gujarati !== false && bd.message_gujarati)
                    ? `<span class="bd-greet-guj">${this.escapeHtml(bd.message_gujarati)}</span>`
                    : '';

                if (pos === 'hero' || pos === 'both') {
                    const heroBadge = scope.querySelector('#jisaFestHeroBadge');
                    if (heroBadge) {
                        heroBadge.innerHTML = `<div class="fest-badge-pill fest-badge-pill--bhaidooj"><span class="bd-msg-badge">&#129684; ${title}</span>${hiHero}${gujHero}<span class="bd-msg-sub">${subtitle}</span></div>`;
                    }
                }

                if (pos === 'footer' || pos === 'both') {
                    const footerGreeting = scope.querySelector('#jisaFestFooterGreeting');
                    if (footerGreeting) {
                        footerGreeting.innerHTML = `<div class="fest-footer-greeting fest-footer-greeting--bhaidooj"><span class="bd-greet-title">&#129684; ${title}</span>${hiFooter}${gujFooter}<span class="bd-greet-sub">&mdash; ${subtitle}</span></div>`;
                    }
                }
            }
        },

        buildTvNavToranHtml(count) {
            const colors = ['#15803D', '#EA580C', '#FACC15', '#B91C1C', '#F9A8D4'];
            let beads = '';
            for (let i = 0; i < count; i++) {
                const c = colors[i % colors.length];
                beads += `<span class="tv-toran-bead" style="background:${c};color:${c};animation-delay:${((i % 5) * 0.22).toFixed(2)}s;"></span>`;
            }
            return `<div class="tv-nav-toran" aria-hidden="true">${beads}</div>`;
        },

        applyTulsiVivah(config, scope, targetRoot, isDoc, reduced) {
            const tv = config.tulsi_vivah_settings || {};
            if (tv.enabled === false) {
                return;
            }

            const speed = tv.speed || 'medium';
            const petalDensity = tv.petal_density || 'medium';
            const particleIntensity = tv.particle_intensity || 'medium';
            const tulsiSize = tv.tulsi_size || 'medium';
            const mandapIntensity = tv.mandap_intensity || 'medium';

            targetRoot.style.setProperty('--fest-primary', '#15803D');
            targetRoot.style.setProperty('--fest-secondary', '#B91C1C');
            targetRoot.style.setProperty('--fest-accent', '#FACC15');
            targetRoot.setAttribute('data-fest-speed', speed);
            targetRoot.setAttribute('data-fest-preset', 'tulsi_vivah');
            targetRoot.setAttribute('data-tv-size', tulsiSize);
            targetRoot.setAttribute('data-tv-mandap', mandapIntensity);
            targetRoot.setAttribute('data-tv-particle', particleIntensity);

            if (isDoc) {
                document.body.classList.add('jisa-fest-active', 'jisa-tulsi-active', 'tv-glow-on');
                if (tv.desktop_enabled === false) document.body.classList.add('jisa-fest-desktop-off');
                if (tv.mobile_enabled === false) document.body.classList.add('jisa-fest-mobile-off');
            }

            if (!reduced) {
                const isSmall = isDoc ? window.innerWidth < 768 : false;
                const speedScale = speed === 'fast' ? 0.65 : (speed === 'slow' ? 1.48 : 1);
                const stage = scope.querySelector('#jisaFestStage') || scope.querySelector('.jisa-fest-stage');

                if (stage) {
                    const frag = document.createDocumentFragment();

                    // Floating Green Tulsi Leaves
                    if (tv.tulsi_leaves !== false) {
                        const lTotal = isDoc ? (isSmall ? 6 : 12) : 8;
                        const leafColors = ['#15803D', '#22C55E', '#16A34A'];
                        for (let l = 0; l < lTotal; l++) {
                            const lf = document.createElement('span');
                            lf.className = 'tv-leaf-float';
                            lf.innerHTML = TULSI_VIVAH_SVGS.tulsiLeaf.replaceAll('CURRENT_FILL', leafColors[l % leafColors.length]);
                            const dur = (11 + (l % 5)) * speedScale;
                            lf.style.left = (((l * 23) + 6) % 92) + '%';
                            lf.style.width = (15 + (l % 4)) + 'px';
                            lf.style.setProperty('--vp-dur', dur.toFixed(2) + 's');
                            lf.style.setProperty('--vp-del', (-1 * ((l * 1.9) % dur)).toFixed(2) + 's');
                            lf.style.setProperty('--vp-drift', (((l % 2 === 0 ? 1 : -1) * 22) + 'px'));
                            frag.appendChild(lf);
                        }
                    }

                    // Small Floating Illuminated Diyas
                    if (tv.diya_animation !== false) {
                        const dTotal = isDoc ? (isSmall ? 2 : 4) : 3;
                        for (let d = 0; d < dTotal; d++) {
                            const dy = document.createElement('div');
                            dy.className = 'tv-diya-float';
                            dy.innerHTML = TULSI_VIVAH_SVGS.floatingDiya;
                            const dur = (11 + d * 2.2) * speedScale;
                            dy.style.width = (28 + (d % 2) * 6) + 'px';
                            dy.style.left = (((d * 27) + 12) % 84) + '%';
                            dy.style.top = (28 + ((d * 19) % 50)) + '%';
                            dy.style.setProperty('--tv-ddur', dur.toFixed(1) + 's');
                            dy.style.setProperty('--tv-ddel', (-1 * (d * 2.1)).toFixed(1) + 's');
                            frag.appendChild(dy);
                        }
                    }

                    // Falling Marigold & Rose Petals
                    if (tv.flower_petals !== false) {
                        const pBase = petalDensity === 'high' ? 28 : (petalDensity === 'low' ? 12 : 20);
                        const pTotal = isDoc ? (isSmall ? 10 : pBase) : 14;
                        const colors = ['#EA580C', '#F9A8D4', '#FACC15', '#B91C1C'];
                        for (let i = 0; i < pTotal; i++) {
                            const pt = document.createElement('span');
                            pt.className = 'tv-petal';
                            pt.innerHTML = TULSI_VIVAH_SVGS.petal.replaceAll('CURRENT_FILL', colors[i % colors.length]);
                            const dur = (10 + (i % 6)) * speedScale;
                            pt.style.left = (((i * 29) + 5) % 94) + '%';
                            pt.style.width = (12 + (i % 5)) + 'px';
                            pt.style.setProperty('--vp-dur', dur.toFixed(2) + 's');
                            pt.style.setProperty('--vp-del', (-1 * ((i * 1.8) % dur)).toFixed(2) + 's');
                            pt.style.setProperty('--vp-drift', (((i % 2 === 0 ? 1 : -1) * 20) + 'px'));
                            frag.appendChild(pt);
                        }
                    }

                    // Golden Sparkle Particles
                    if (tv.golden_particles !== false) {
                        const gCount = particleIntensity === 'high' ? 28 : (particleIntensity === 'low' ? 10 : 18);
                        const finalG = isDoc ? (isSmall ? 8 : gCount) : 10;
                        for (let g = 0; g < finalG; g++) {
                            const orb = document.createElement('span');
                            orb.className = 'tv-gold-particle';
                            const sz = 6 + ((g * 3) % 8);
                            const gd = (4 + (g % 4) * 1.1) * speedScale;
                            orb.style.width = sz + 'px';
                            orb.style.height = sz + 'px';
                            orb.style.left = (((g * 23) + 6) % 92) + '%';
                            orb.style.top = (((g * 19) + 8) % 86) + '%';
                            orb.style.setProperty('--vp-gdur', gd.toFixed(2) + 's');
                            orb.style.setProperty('--vp-gdel', (-1 * ((g * 0.9) % gd)).toFixed(2) + 's');
                            frag.appendChild(orb);
                        }
                    }

                    stage.appendChild(frag);
                }

                // Navbar Marigold & Leaf Toran Lights + Brand Emblem
                if (tv.tulsi_plant !== false || tv.tulsi_leaves !== false) {
                    const brandAccent = scope.querySelector('#jisaFestBrandAccent');
                    if (brandAccent) brandAccent.innerHTML = TULSI_VIVAH_SVGS.brandTulsi;
                }

                if (tv.flower_garlands !== false || tv.golden_particles !== false) {
                    const navLights = scope.querySelector('#jisaFestNavLights');
                    if (navLights) navLights.innerHTML = this.buildTvNavToranHtml(isDoc ? 22 : 12);

                    const heroSparkles = scope.querySelector('#jisaFestHeroSparkles');
                    if (heroSparkles) heroSparkles.innerHTML = '<span class="tv-hero-rays" aria-hidden="true"></span>';
                }

                // Hero & Footer Corner Tulsi Vrindavan & Shaligram Accents
                if (tv.tulsi_plant !== false) {
                    const heroLeft = scope.querySelector('#jisaFestHeroCornerLeft');
                    if (heroLeft) heroLeft.innerHTML = TULSI_VIVAH_SVGS.vrindavanCorner;

                    const footerLeft = scope.querySelector('#jisaFestFooterCornerLeft');
                    if (footerLeft) footerLeft.innerHTML = TULSI_VIVAH_SVGS.vrindavanCorner;
                }

                if (tv.shaligram_decoration !== false) {
                    const heroRight = scope.querySelector('#jisaFestHeroCornerRight');
                    if (heroRight) heroRight.innerHTML = TULSI_VIVAH_SVGS.shaligramCorner;
                }
            }

            // Dedicated Tulsi Vrindavan, Mandap, Shaligram, Garlands & Diyas Footer Scene
            if (tv.footer_animation !== false) {
                const mount = scope.querySelector('#jisaFestFooterScene');
                const tpl = scope.querySelector('#tplTulsiVivahFooter') || document.getElementById('tplTulsiVivahFooter');
                if (mount && tpl) {
                    mount.innerHTML = '';
                    mount.appendChild(tpl.content.cloneNode(true));
                    const scene = mount.querySelector('.tv-footer-scene');
                    if (scene) {
                        if (tv.tulsi_plant === false) scene.classList.add('tv-no-vrindavan');
                        if (tv.tulsi_leaves === false) scene.classList.add('tv-no-leaves');
                        if (tv.shaligram_decoration === false) scene.classList.add('tv-no-shaligram');
                        if (tv.wedding_mandap === false) scene.classList.add('tv-no-mandap');
                        if (tv.flower_garlands === false) scene.classList.add('tv-no-garlands');
                        if (tv.flower_petals === false) scene.classList.add('tv-no-petals');
                        if (tv.diya_animation === false) scene.classList.add('tv-no-diyas');
                        if (tv.golden_particles === false) scene.classList.add('tv-no-particles');
                        if (tv.rangoli_decoration === false) scene.classList.add('tv-no-rangoli');
                    }
                }
            }

            // Editable Tulsi Vivah Greeting Message
            if (tv.show_message !== false) {
                const pos = tv.message_position || 'footer';
                const badge = this.escapeHtml(tv.message_badge || 'शुभ तुलसी विवाह!');
                const title = this.escapeHtml(tv.message_title || 'Happy Tulsi Vivah');
                const subtitle = this.escapeHtml(tv.message_subtitle || 'Celebrating the Sacred Union of Tulsi Mata & Lord Vishnu');
                const gujHero = (tv.show_gujarati !== false && tv.message_gujarati)
                    ? `<span class="tv-msg-guj">${this.escapeHtml(tv.message_gujarati)}</span>`
                    : '';
                const gujFooter = (tv.show_gujarati !== false && tv.message_gujarati)
                    ? `<span class="tv-greet-guj">${this.escapeHtml(tv.message_gujarati)}</span>`
                    : '';

                if (pos === 'hero' || pos === 'both') {
                    const heroBadge = scope.querySelector('#jisaFestHeroBadge');
                    if (heroBadge) {
                        heroBadge.innerHTML = `<div class="fest-badge-pill fest-badge-pill--tulsivivah"><span class="tv-msg-badge">&#127807; ${badge}</span><span>${title}</span>${gujHero}<span class="tv-msg-sub">${subtitle}</span></div>`;
                    }
                }

                if (pos === 'footer' || pos === 'both') {
                    const footerGreeting = scope.querySelector('#jisaFestFooterGreeting');
                    if (footerGreeting) {
                        footerGreeting.innerHTML = `<div class="fest-footer-greeting fest-footer-greeting--tulsivivah"><span class="tv-greet-badge">${badge}</span><span class="tv-greet-title">${title}</span>${gujFooter}<span class="tv-greet-sub">&mdash; ${subtitle}</span></div>`;
                    }
                }
            }
        },

        buildPatNavRibbonsHtml(count) {
            const colors = ['#FF9933', '#FFFFFF', '#138808'];
            let nodes = '';
            for (let i = 0; i < count; i++) {
                const c = colors[i % colors.length];
                nodes += `<span class="pat-ribbon-dot" style="background:${c};color:${c};animation-delay:${((i % 3) * 0.25).toFixed(2)}s;"></span>`;
            }
            return `<div class="pat-nav-ribbons" aria-hidden="true">${nodes}</div>`;
        },

        renderPatrioticGreeting(scope, cfg, defaultTitle, defaultSub, defaultHindi, defaultGuj) {
            if (cfg.show_message === false) return;
            const pos = cfg.message_position || 'footer';
            const title = this.escapeHtml(cfg.message_title || defaultTitle);
            const subtitle = this.escapeHtml(cfg.message_subtitle || defaultSub);
            const hiHero = (cfg.show_hindi !== false && cfg.message_hindi)
                ? `<span class="pat-msg-hindi">${this.escapeHtml(cfg.message_hindi || defaultHindi)}</span>`
                : '';
            const hiFooter = (cfg.show_hindi !== false && cfg.message_hindi)
                ? `<span class="pat-greet-hindi">${this.escapeHtml(cfg.message_hindi || defaultHindi)}</span>`
                : '';
            const gujHero = (cfg.show_gujarati !== false && cfg.message_gujarati)
                ? `<span class="pat-msg-guj">${this.escapeHtml(cfg.message_gujarati || defaultGuj)}</span>`
                : '';
            const gujFooter = (cfg.show_gujarati !== false && cfg.message_gujarati)
                ? `<span class="pat-greet-guj">${this.escapeHtml(cfg.message_gujarati || defaultGuj)}</span>`
                : '';

            if (pos === 'hero' || pos === 'both') {
                const heroBadge = scope.querySelector('#jisaFestHeroBadge');
                if (heroBadge) {
                    heroBadge.innerHTML = `<div class="fest-badge-pill fest-badge-pill--patriotic"><span class="pat-msg-title">&#127470;&#127475; ${title}</span>${hiHero}${gujHero}<span class="pat-msg-sub">${subtitle}</span></div>`;
                }
            }

            if (pos === 'footer' || pos === 'both') {
                const footerGreeting = scope.querySelector('#jisaFestFooterGreeting');
                if (footerGreeting) {
                    footerGreeting.innerHTML = `<div class="fest-footer-greeting fest-footer-greeting--patriotic"><span class="pat-greet-title">&#127470;&#127475; ${title}</span>${hiFooter}${gujFooter}<span class="pat-greet-sub">&mdash; ${subtitle}</span></div>`;
                }
            }
        },

        applyRepublicDay(config, scope, targetRoot, isDoc, reduced) {
            const rd = config.republic_day_settings || {};
            if (rd.enabled === false) {
                return;
            }

            const speed = rd.speed || 'medium';
            const particleDensity = rd.particle_density || 'medium';
            const flagIntensity = rd.flag_intensity || 'medium';
            const ribbonSpeed = rd.ribbon_speed || 'medium';
            const bgSize = rd.background_size || 'medium';

            targetRoot.style.setProperty('--fest-primary', '#FF9933');
            targetRoot.style.setProperty('--fest-secondary', '#138808');
            targetRoot.style.setProperty('--fest-accent', '#000080');
            targetRoot.setAttribute('data-fest-speed', speed);
            targetRoot.setAttribute('data-fest-preset', 'republic_day');
            targetRoot.setAttribute('data-pat-flag', flagIntensity);
            targetRoot.setAttribute('data-pat-ribbon', ribbonSpeed);
            targetRoot.setAttribute('data-pat-bg', bgSize);

            if (isDoc) {
                document.body.classList.add('jisa-fest-active', 'jisa-republic-active');
                if (rd.patriotic_background !== false) document.body.classList.add('pat-glow-on');
                if (rd.desktop_enabled === false) document.body.classList.add('jisa-fest-desktop-off');
                if (rd.mobile_enabled === false) document.body.classList.add('jisa-fest-mobile-off');
            }

            if (!reduced) {
                const isSmall = isDoc ? window.innerWidth < 768 : false;
                const speedScale = speed === 'fast' ? 0.65 : (speed === 'slow' ? 1.48 : 1);
                const stage = scope.querySelector('#jisaFestStage') || scope.querySelector('.jisa-fest-stage');

                if (stage) {
                    const frag = document.createDocumentFragment();

                    if (rd.tricolor_particles !== false) {
                        const tCount = particleDensity === 'high' ? 28 : (particleDensity === 'low' ? 10 : 18);
                        const finalT = isDoc ? (isSmall ? 9 : tCount) : 10;
                        const tColors = ['#FF9933', '#FFFFFF', '#138808', '#FACC15'];
                        for (let i = 0; i < finalT; i++) {
                            const orb = document.createElement('span');
                            orb.className = 'pat-particle';
                            const sz = 6 + ((i * 3) % 8);
                            const gd = (4 + (i % 4) * 1.1) * speedScale;
                            orb.style.width = sz + 'px';
                            orb.style.height = sz + 'px';
                            orb.style.background = tColors[i % tColors.length];
                            orb.style.boxShadow = `0 0 10px ${tColors[i % tColors.length]}`;
                            orb.style.left = (((i * 23) + 6) % 92) + '%';
                            orb.style.top = (((i * 19) + 8) % 86) + '%';
                            orb.style.setProperty('--vp-gdur', gd.toFixed(2) + 's');
                            orb.style.setProperty('--vp-gdel', (-1 * ((i * 0.9) % gd)).toFixed(2) + 's');
                            frag.appendChild(orb);
                        }
                    }

                    if (rd.tricolor_ribbons !== false) {
                        const rTotal = isDoc ? (isSmall ? 2 : 4) : 2;
                        for (let r = 0; r < rTotal; r++) {
                            const rb = document.createElement('div');
                            rb.className = 'pat-ribbon-float';
                            rb.innerHTML = PATRIOTIC_SVGS.ribbon;
                            rb.style.width = (42 + (r % 2) * 10) + 'px';
                            rb.style.left = (((r * 26) + 10) % 82) + '%';
                            rb.style.top = (20 + ((r * 21) % 54)) + '%';
                            rb.style.setProperty('--pat-rdel', (r * 0.8).toFixed(1) + 's');
                            frag.appendChild(rb);
                        }
                    }

                    if (rd.flower_petals !== false) {
                        const pBase = particleDensity === 'high' ? 28 : (particleDensity === 'low' ? 12 : 20);
                        const pTotal = isDoc ? (isSmall ? 10 : pBase) : 14;
                        const pColors = ['#FF9933', '#FFFFFF', '#138808'];
                        for (let i = 0; i < pTotal; i++) {
                            const pt = document.createElement('span');
                            pt.className = 'pat-petal';
                            pt.innerHTML = PATRIOTIC_SVGS.petal.replaceAll('CURRENT_FILL', pColors[i % pColors.length]);
                            const dur = (10 + (i % 6)) * speedScale;
                            pt.style.left = (((i * 29) + 5) % 94) + '%';
                            pt.style.width = (12 + (i % 5)) + 'px';
                            pt.style.setProperty('--vp-dur', dur.toFixed(2) + 's');
                            pt.style.setProperty('--vp-del', (-1 * ((i * 1.8) % dur)).toFixed(2) + 's');
                            pt.style.setProperty('--vp-drift', (((i % 2 === 0 ? 1 : -1) * 20) + 'px'));
                            frag.appendChild(pt);
                        }
                    }

                    stage.appendChild(frag);
                }

                if (rd.waving_flag !== false) {
                    const brandAccent = scope.querySelector('#jisaFestBrandAccent');
                    if (brandAccent) brandAccent.innerHTML = PATRIOTIC_SVGS.brandFlag;

                    const heroRight = scope.querySelector('#jisaFestHeroCornerRight');
                    if (heroRight) heroRight.innerHTML = PATRIOTIC_SVGS.flagCorner;
                }

                if (rd.ashoka_chakra !== false) {
                    const heroLeft = scope.querySelector('#jisaFestHeroCornerLeft');
                    if (heroLeft) heroLeft.innerHTML = PATRIOTIC_SVGS.chakraCorner;

                    const footerLeft = scope.querySelector('#jisaFestFooterCornerLeft');
                    if (footerLeft) footerLeft.innerHTML = PATRIOTIC_SVGS.chakraCorner;
                }

                if (rd.tricolor_ribbons !== false || rd.patriotic_background !== false) {
                    const navLights = scope.querySelector('#jisaFestNavLights');
                    if (navLights) navLights.innerHTML = this.buildPatNavRibbonsHtml(isDoc ? 21 : 12);

                    const heroSparkles = scope.querySelector('#jisaFestHeroSparkles');
                    if (heroSparkles) heroSparkles.innerHTML = '<span class="pat-hero-rays" aria-hidden="true"></span>';
                }
            }

            if (rd.footer_animation !== false) {
                const mount = scope.querySelector('#jisaFestFooterScene');
                const tpl = scope.querySelector('#tplRepublicDayFooter') || document.getElementById('tplRepublicDayFooter');
                if (mount && tpl) {
                    mount.innerHTML = '';
                    mount.appendChild(tpl.content.cloneNode(true));
                    const scene = mount.querySelector('.rd-footer-scene');
                    if (scene) {
                        if (rd.waving_flag === false) scene.classList.add('rd-no-flag');
                        if (rd.ashoka_chakra === false) scene.classList.add('rd-no-chakra');
                        if (rd.tricolor_particles === false) scene.classList.add('rd-no-particles');
                        if (rd.tricolor_ribbons === false) scene.classList.add('rd-no-ribbons');
                        if (rd.flower_petals === false) scene.classList.add('rd-no-petals');
                        if (rd.patriotic_background === false) scene.classList.add('rd-no-bg');
                    }
                }
            }

            this.renderPatrioticGreeting(
                scope,
                rd,
                'Happy Republic Day',
                'Celebrating Our Constitution, Unity & Freedom',
                'गणतंत्र दिवस की हार्दिक शुभकामनाएं!',
                'પ્રજાસત્તાક દિવસની હાર્દિક શુભકામનાઓ!'
            );
        },

        applyIndependenceDay(config, scope, targetRoot, isDoc, reduced) {
            const idf = config.independence_day_settings || {};
            if (idf.enabled === false) {
                return;
            }

            const speed = idf.speed || 'medium';
            const particleDensity = idf.particle_density || 'medium';
            const flagIntensity = idf.flag_intensity || 'medium';
            const balloonQty = idf.balloon_quantity || 'medium';
            const ribbonSpeed = idf.ribbon_speed || 'medium';
            const bgSize = idf.background_size || 'medium';

            targetRoot.style.setProperty('--fest-primary', '#FF9933');
            targetRoot.style.setProperty('--fest-secondary', '#138808');
            targetRoot.style.setProperty('--fest-accent', '#000080');
            targetRoot.setAttribute('data-fest-speed', speed);
            targetRoot.setAttribute('data-fest-preset', 'independence_day');
            targetRoot.setAttribute('data-pat-flag', flagIntensity);
            targetRoot.setAttribute('data-pat-ribbon', ribbonSpeed);
            targetRoot.setAttribute('data-pat-bg', bgSize);

            if (isDoc) {
                document.body.classList.add('jisa-fest-active', 'jisa-independence-active');
                if (idf.patriotic_background !== false) document.body.classList.add('pat-glow-on');
                if (idf.desktop_enabled === false) document.body.classList.add('jisa-fest-desktop-off');
                if (idf.mobile_enabled === false) document.body.classList.add('jisa-fest-mobile-off');
            }

            if (!reduced) {
                const isSmall = isDoc ? window.innerWidth < 768 : false;
                const speedScale = speed === 'fast' ? 0.65 : (speed === 'slow' ? 1.48 : 1);
                const stage = scope.querySelector('#jisaFestStage') || scope.querySelector('.jisa-fest-stage');

                if (stage) {
                    const frag = document.createDocumentFragment();

                    // Floating Tricolor Balloons
                    if (idf.floating_balloons !== false) {
                        const bBase = balloonQty === 'high' ? 12 : (balloonQty === 'low' ? 4 : 8);
                        const bTotal = isDoc ? (isSmall ? 4 : bBase) : Math.min(5, bBase);
                        const bColors = ['#FF9933', '#FFFFFF', '#138808'];
                        for (let b = 0; b < bTotal; b++) {
                            const bl = document.createElement('div');
                            bl.className = 'pat-balloon-float';
                            bl.innerHTML = PATRIOTIC_SVGS.balloon.replaceAll('CURRENT_FILL', bColors[b % bColors.length]);
                            const dur = (11 + (b % 5) * 1.4) * speedScale;
                            bl.style.width = (24 + (b % 3) * 5) + 'px';
                            bl.style.left = (((b * 19) + 7) % 88) + '%';
                            bl.style.setProperty('--pat-bdur', dur.toFixed(1) + 's');
                            bl.style.setProperty('--pat-bdel', (-1 * ((b * 1.7) % dur)).toFixed(1) + 's');
                            bl.style.setProperty('--pat-drift', (((b % 2 === 0 ? 1 : -1) * 18) + 'px'));
                            frag.appendChild(bl);
                        }
                    }

                    // Flying Birds in Background
                    if (idf.flying_birds !== false) {
                        const fTotal = isDoc ? (isSmall ? 2 : 4) : 2;
                        for (let w = 0; w < fTotal; w++) {
                            const bd = document.createElement('div');
                            bd.className = 'pat-bird-float';
                            bd.innerHTML = PATRIOTIC_SVGS.bird;
                            const dur = (13 + w * 2) * speedScale;
                            bd.style.width = (26 + (w % 2) * 6) + 'px';
                            bd.style.top = (14 + ((w * 11) % 34)) + '%';
                            bd.style.setProperty('--pat-wfdur', dur.toFixed(1) + 's');
                            bd.style.setProperty('--pat-wfdel', (-1 * (w * 3.1)).toFixed(1) + 's');
                            frag.appendChild(bd);
                        }
                    }

                    // Flowing Tricolor Ribbons
                    if (idf.tricolor_ribbons !== false) {
                        const rTotal = isDoc ? (isSmall ? 2 : 4) : 2;
                        for (let r = 0; r < rTotal; r++) {
                            const rb = document.createElement('div');
                            rb.className = 'pat-ribbon-float';
                            rb.innerHTML = PATRIOTIC_SVGS.ribbon;
                            rb.style.width = (42 + (r % 2) * 10) + 'px';
                            rb.style.left = (((r * 26) + 12) % 82) + '%';
                            rb.style.top = (22 + ((r * 20) % 50)) + '%';
                            rb.style.setProperty('--pat-rdel', (r * 0.8).toFixed(1) + 's');
                            frag.appendChild(rb);
                        }
                    }

                    // Celebratory Tricolor Confetti
                    if (idf.tricolor_confetti !== false) {
                        const cBase = particleDensity === 'high' ? 28 : (particleDensity === 'low' ? 12 : 20);
                        const cTotal = isDoc ? (isSmall ? 10 : cBase) : 14;
                        const cColors = ['#FF9933', '#FFFFFF', '#138808', '#FACC15'];
                        for (let c = 0; c < cTotal; c++) {
                            const cf = document.createElement('span');
                            cf.className = 'pat-confetti-float';
                            cf.innerHTML = PATRIOTIC_SVGS.confetti.replaceAll('CURRENT_FILL', cColors[c % cColors.length]);
                            const dur = (10 + (c % 6)) * speedScale;
                            cf.style.left = (((c * 29) + 5) % 94) + '%';
                            cf.style.width = (12 + (c % 5)) + 'px';
                            cf.style.setProperty('--vp-dur', dur.toFixed(2) + 's');
                            cf.style.setProperty('--vp-del', (-1 * ((c * 1.8) % dur)).toFixed(2) + 's');
                            cf.style.setProperty('--vp-drift', (((c % 2 === 0 ? 1 : -1) * 20) + 'px'));
                            frag.appendChild(cf);
                        }
                    }

                    stage.appendChild(frag);
                }

                if (idf.waving_flag !== false) {
                    const brandAccent = scope.querySelector('#jisaFestBrandAccent');
                    if (brandAccent) brandAccent.innerHTML = PATRIOTIC_SVGS.brandFlag;

                    const heroRight = scope.querySelector('#jisaFestHeroCornerRight');
                    if (heroRight) heroRight.innerHTML = PATRIOTIC_SVGS.flagCorner;
                }

                if (idf.ashoka_chakra !== false) {
                    const heroLeft = scope.querySelector('#jisaFestHeroCornerLeft');
                    if (heroLeft) heroLeft.innerHTML = PATRIOTIC_SVGS.chakraCorner;

                    const footerLeft = scope.querySelector('#jisaFestFooterCornerLeft');
                    if (footerLeft) footerLeft.innerHTML = PATRIOTIC_SVGS.chakraCorner;
                }

                if (idf.tricolor_ribbons !== false || idf.patriotic_background !== false) {
                    const navLights = scope.querySelector('#jisaFestNavLights');
                    if (navLights) navLights.innerHTML = this.buildPatNavRibbonsHtml(isDoc ? 21 : 12);

                    const heroSparkles = scope.querySelector('#jisaFestHeroSparkles');
                    if (heroSparkles) heroSparkles.innerHTML = '<span class="pat-hero-rays" aria-hidden="true"></span>';
                }
            }

            if (idf.footer_animation !== false) {
                const mount = scope.querySelector('#jisaFestFooterScene');
                const tpl = scope.querySelector('#tplIndependenceDayFooter') || document.getElementById('tplIndependenceDayFooter');
                if (mount && tpl) {
                    mount.innerHTML = '';
                    mount.appendChild(tpl.content.cloneNode(true));
                    const scene = mount.querySelector('.id-footer-scene');
                    if (scene) {
                        if (idf.waving_flag === false) scene.classList.add('id-no-flag');
                        if (idf.floating_balloons === false) scene.classList.add('id-no-balloons');
                        if (idf.ashoka_chakra === false) scene.classList.add('id-no-chakra');
                        if (idf.flying_birds === false) scene.classList.add('id-no-birds');
                        if (idf.tricolor_ribbons === false) scene.classList.add('id-no-ribbons');
                        if (idf.tricolor_confetti === false) scene.classList.add('id-no-confetti');
                        if (idf.patriotic_background === false) scene.classList.add('id-no-bg');
                    }
                }
            }

            this.renderPatrioticGreeting(
                scope,
                idf,
                'Happy Independence Day',
                'Celebrating Freedom, Unity & Pride',
                'स्वतंत्रता दिवस की हार्दिक शुभकामनाएं!',
                'સ્વાતંત્ર્ય દિવસની હાર્દિક શુભકામનાઓ!'
            );
        },

        buildNyNavLightsHtml() {
            const positions = ['2%', '5.5%', '94.5%', '97.5%'];
            const nodes = positions.map((pos, idx) => (
                `<span class="ny-header-sparkle" style="left:${pos};animation-delay:${(idx * 1.1).toFixed(1)}s;">${NEW_YEAR_SVGS.star.replaceAll('CURRENT_FILL', idx % 2 === 0 ? '#D4AF37' : '#F7E7CE')}</span>`
            )).join('');
            return `<div class="ny-nav-lights" aria-hidden="true">${nodes}</div>`;
        },

        resolveNewYearTargetMs(ny) {
            if (ny.countdown_target_iso) {
                const ms = Date.parse(ny.countdown_target_iso);
                if (!Number.isNaN(ms)) return ms;
            }
            if (ny.countdown_target) {
                const raw = String(ny.countdown_target).trim();
                const ms = Date.parse(raw.includes('+') || raw.endsWith('Z') ? raw : `${raw}:00+05:30`);
                if (!Number.isNaN(ms)) return ms;
            }
            const now = new Date();
            return Date.UTC(now.getUTCFullYear() + 1, 0, 1, 0, 0, 0) - (5.5 * 3600 * 1000);
        },

        renderNewYearCountdownHtml(diffMs) {
            if (diffMs <= 0) {
                return '<div class="ny-countdown-wrap"><span class="ny-celebrate-banner">&#127881; HAPPY NEW YEAR! &#127881;</span></div>';
            }
            const totalSec = Math.ceil(diffMs / 1000);
            if (totalSec <= 10) {
                return `<div class="ny-countdown-wrap"><span class="ny-countdown-num ny-countdown-num--dramatic">${totalSec}</span></div>`;
            }
            const days = Math.floor(totalSec / 86400);
            const hours = Math.floor((totalSec % 86400) / 3600);
            const mins = Math.floor((totalSec % 3600) / 60);
            const secs = totalSec % 60;
            const pad = (n) => String(n).padStart(2, '0');
            return `<div class="ny-countdown-wrap">
                <span class="ny-countdown-tile"><span class="ny-countdown-num">${pad(days)}</span><span class="ny-countdown-lbl">Days</span></span>
                <span class="ny-countdown-tile"><span class="ny-countdown-num">${pad(hours)}</span><span class="ny-countdown-lbl">Hrs</span></span>
                <span class="ny-countdown-tile"><span class="ny-countdown-num">${pad(mins)}</span><span class="ny-countdown-lbl">Min</span></span>
                <span class="ny-countdown-tile"><span class="ny-countdown-num">${pad(secs)}</span><span class="ny-countdown-lbl">Sec</span></span>
            </div>`;
        },

        applyNewYear(config, scope, targetRoot, isDoc, reduced) {
            const ny = config.new_year_settings || {};
            if (ny.enabled === false) {
                return;
            }

            const speed = ny.speed === 'medium' ? 'medium' : 'slow';
            const fwIntensity = ['very_low', 'low', 'medium'].includes(ny.fireworks_intensity) ? ny.fireworks_intensity : 'very_low';
            const rawFwFreq = String(ny.fireworks_frequency || 'occasional');
            const fwFreq = ['occasional', 'normal'].includes(rawFwFreq)
                ? rawFwFreq
                : ((rawFwFreq === 'low' || rawFwFreq === 'medium') ? 'normal' : 'occasional');
            const particleQty = ['very_low', 'low', 'medium'].includes(ny.particle_quantity)
                ? ny.particle_quantity
                : (['very_low', 'low', 'medium'].includes(ny.particle_intensity) ? ny.particle_intensity : 'very_low');
            const stageOpacity = Math.min(1, Math.max(0.15, Number(ny.animation_opacity ?? 0.45) || 0.45));
            const textColor = /^#[0-9A-Fa-f]{3,8}$/.test(String(ny.text_color || '')) ? ny.text_color : '#D4AF37';
            const sideDecoOn = ny.side_decorations !== false;
            const leftDecoOn = sideDecoOn && (ny.left_decorations !== false);
            const rightDecoOn = sideDecoOn && (ny.right_decorations !== false);
            const partySymbolsOn = ny.party_symbols !== false;
            const mobileDecoOff = ny.mobile_decorations === 'off';

            targetRoot.style.setProperty('--fest-primary', '#D4AF37');
            targetRoot.style.setProperty('--fest-secondary', '#49240F');
            targetRoot.style.setProperty('--fest-accent', '#F7E7CE');
            targetRoot.style.setProperty('--ny-stage-op', stageOpacity.toFixed(2));
            targetRoot.style.setProperty('--ny-text-color', textColor);
            targetRoot.setAttribute('data-fest-speed', speed);
            targetRoot.setAttribute('data-fest-preset', 'new_year');
            targetRoot.setAttribute('data-ny-particle', particleQty);
            targetRoot.setAttribute('data-ny-fw', fwFreq);
            targetRoot.setAttribute('data-ny-fw-intensity', fwIntensity);

            if (isDoc) {
                document.body.classList.add('jisa-fest-active', 'jisa-newyear-active', 'ny-glow-on');
                if (ny.desktop_enabled === false) document.body.classList.add('jisa-fest-desktop-off');
                if (ny.mobile_enabled === false) document.body.classList.add('jisa-fest-mobile-off');
                if (mobileDecoOff) document.body.classList.add('jisa-ny-mobile-off');
            }

            // Separate Fixed Left & Right Side Party Decoration Containers (Static & Champagne-Free)
            const sideLeftEl = scope.querySelector('#jisaFestSideLeft');
            const sideRightEl = scope.querySelector('#jisaFestSideRight');
            if (sideLeftEl && leftDecoOn && partySymbolsOn) {
                sideLeftEl.innerHTML = `
                    <div class="ny-side-item">${NEW_YEAR_SVGS.partyPopper}</div>
                    <div class="ny-side-item ny-side-item--sm ny-side-item--hide-mobile">${NEW_YEAR_SVGS.goldStarsDuo}</div>
                    <div class="ny-side-item ny-side-item--hide-mobile">${NEW_YEAR_SVGS.partyBalloons}</div>
                    <div class="ny-side-item ny-side-item--sm ny-side-item--hide-mobile">${NEW_YEAR_SVGS.miniConfetti}</div>
                `;
            }
            if (sideRightEl && rightDecoOn && partySymbolsOn) {
                sideRightEl.innerHTML = `
                    <div class="ny-side-item">${NEW_YEAR_SVGS.partyHat}</div>
                    <div class="ny-side-item ny-side-item--hide-mobile">${NEW_YEAR_SVGS.goldGiftBox}</div>
                    <div class="ny-side-item ny-side-item--sm ny-side-item--hide-mobile">${NEW_YEAR_SVGS.goldStarsDuo}</div>
                    <div class="ny-side-item ny-side-item--sparkle ny-side-item--hide-mobile">${NEW_YEAR_SVGS.miniSparkles}</div>
                `;
            }

            if (!reduced) {
                const isSmall = isDoc ? window.innerWidth < 768 : false;
                const speedScale = speed === 'medium' ? 0.92 : 1.38;
                const stage = scope.querySelector('#jisaFestStage') || scope.querySelector('.jisa-fest-stage');

                // Outer-margin safe slots so furniture cards, images, headings & buttons remain unobstructed
                const edgeSlotsX = [2, 5, 93, 96, 3.5, 94.5, 7, 91, 4.5, 95.5];

                if (stage) {
                    const frag = document.createDocumentFragment();

                    // Occasional Subtle Golden & Champagne Upper-Corner Fireworks (left & right outer corners)
                    if (ny.fireworks !== false) {
                        const finalFw = isSmall ? 1 : 2;
                        const fwPositions = isSmall
                            ? [{ left: '91%', top: '11%' }]
                            : [
                                { left: '2.5%', top: '12%' },
                                { left: '94%', top: '14%' }
                            ];
                        const palettes = [
                            ['#D4AF37', '#F7E7CE'],
                            ['#F7E7CE', '#FFF8F1']
                        ];

                        for (let f = 0; f < finalFw; f++) {
                            const fw = document.createElement('div');
                            fw.className = 'ny-fw-stage';
                            fw.dataset.festKeepPos = '1';
                            const pair = palettes[f % palettes.length];
                            fw.innerHTML = NEW_YEAR_SVGS.firework
                                .replaceAll('CURRENT_STROKE1', pair[0])
                                .replaceAll('CURRENT_STROKE2', pair[1]);
                            fw.style.left = fwPositions[f].left;
                            fw.style.top = fwPositions[f].top;
                            fw.style.setProperty('--ny-fwdel', (f * 5.2).toFixed(1) + 's');
                            frag.appendChild(fw);
                        }
                    }

                    // Minimal Floating Golden Particles (Very Low by default, Outer Background Edges Only)
                    if (ny.golden_particles !== false) {
                        const desktopParticles = particleQty === 'medium' ? 6 : (particleQty === 'low' ? 4 : 3);
                        const mobileParticles = particleQty === 'very_low' ? 1 : 2;
                        const finalG = isDoc ? (isSmall ? mobileParticles : desktopParticles) : 3;
                        const gColors = ['#D4AF37', '#F7E7CE', '#FFF8F1'];
                        for (let g = 0; g < finalG; g++) {
                            const orb = document.createElement('span');
                            orb.className = 'ny-gold-particle';
                            const sz = 3 + (g % 3);
                            const gd = (6.5 + (g % 4) * 1.4) * speedScale;
                            const col = gColors[g % gColors.length];
                            orb.style.width = sz + 'px';
                            orb.style.height = sz + 'px';
                            orb.style.background = col;
                            orb.style.boxShadow = `0 0 6px ${col}`;
                            orb.style.left = edgeSlotsX[g % edgeSlotsX.length] + '%';
                            orb.style.top = (18 + ((g * 22) % 66)) + '%';
                            orb.style.setProperty('--vp-gdur', gd.toFixed(2) + 's');
                            orb.style.setProperty('--vp-gdel', (-1 * ((g * 1.3) % gd)).toFixed(2) + 's');
                            frag.appendChild(orb);
                        }
                    }

                    stage.appendChild(frag);
                }

                // Very subtle header & hero background lighting (never blocking content)
                const navLights = scope.querySelector('#jisaFestNavLights');
                if (navLights && ny.golden_particles !== false) {
                    navLights.innerHTML = this.buildNyNavLightsHtml();
                }

                if (ny.golden_particles !== false) {
                    const heroSparkles = scope.querySelector('#jisaFestHeroSparkles');
                    if (heroSparkles) heroSparkles.innerHTML = '<span class="ny-hero-rays" aria-hidden="true"></span>';

                    const heroLeft = scope.querySelector('#jisaFestHeroCornerLeft');
                    if (heroLeft) heroLeft.innerHTML = NEW_YEAR_SVGS.champagneCorner;

                    const heroRight = scope.querySelector('#jisaFestHeroCornerRight');
                    if (heroRight) heroRight.innerHTML = NEW_YEAR_SVGS.starCorner;
                }
            }

            // Dedicated Minimal New Year Footer Scene
            if (ny.footer_animation !== false) {
                const mount = scope.querySelector('#jisaFestFooterScene');
                const tpl = scope.querySelector('#tplNewYearFooter') || document.getElementById('tplNewYearFooter');
                if (mount && tpl) {
                    mount.innerHTML = '';
                    mount.appendChild(tpl.content.cloneNode(true));
                    const scene = mount.querySelector('.ny-footer-scene');
                    if (scene) {
                        if (ny.fireworks === false) scene.classList.add('ny-no-fireworks');
                        if (ny.confetti === false) scene.classList.add('ny-no-confetti');
                        if (ny.golden_particles === false) scene.classList.add('ny-no-stars');
                    }
                }
            }

            // Editable New Year Greeting Message & Live Non-Expiring Countdown (Asia/Kolkata)
            const pos = ['hero', 'footer', 'both'].includes(ny.message_position) ? ny.message_position : 'footer';
            const title = this.escapeHtml(ny.message_title || 'HAPPY NEW YEAR!');
            const subtitle = this.escapeHtml(ny.message_subtitle || 'Wishing You Happiness, Success & New Beginnings');
            const gujHero = (ny.show_gujarati !== false && ny.message_gujarati)
                ? `<span class="ny-msg-guj">${this.escapeHtml(ny.message_gujarati)}</span>`
                : '';
            const gujFooter = (ny.show_gujarati !== false && ny.message_gujarati)
                ? `<span class="ny-greet-guj">${this.escapeHtml(ny.message_gujarati)}</span>`
                : '';

            const targetMs = this.resolveNewYearTargetMs(ny);
            const serverMs = typeof config.server_time_ms === 'number' ? config.server_time_ms : Date.now();
            const clockOffsetMs = serverMs - Date.now();
            const initialDiffMs = targetMs - (Date.now() + clockOffsetMs);
            const showActiveCountdown = ny.countdown_enabled !== false && initialDiffMs > 0;

            const countdownSlotHero = showActiveCountdown ? '<div class="js-ny-countdown" style="width:100%;display:flex;justify-content:center;"></div>' : '';
            const countdownSlotFooter = showActiveCountdown ? '<div class="js-ny-countdown"></div>' : '';

            if (ny.show_message !== false || showActiveCountdown) {
                if (pos === 'hero' || pos === 'both') {
                    const heroBadge = scope.querySelector('#jisaFestHeroBadge');
                    if (heroBadge) {
                        const msgInner = ny.show_message !== false
                            ? `<span class="ny-msg-title">&#10024; ${title}</span>${gujHero}<span class="ny-msg-sub">${subtitle}</span>`
                            : '';
                        heroBadge.innerHTML = `<div class="fest-badge-pill fest-badge-pill--newyear">${msgInner}${countdownSlotHero}</div>`;
                    }
                }

                if (pos === 'footer' || pos === 'both') {
                    const footerGreeting = scope.querySelector('#jisaFestFooterGreeting');
                    if (footerGreeting) {
                        const msgInner = ny.show_message !== false
                            ? `<span class="ny-greet-title">&#10024; ${title}</span>${gujFooter}<span class="ny-greet-sub">&mdash; ${subtitle}</span>`
                            : '';
                        footerGreeting.innerHTML = `<div class="fest-footer-greeting fest-footer-greeting--newyear">${msgInner}${countdownSlotFooter}</div>`;
                    }
                }
            }

            const settleConfetti = () => {
                scope.querySelectorAll('.ny-confetti').forEach((el) => {
                    el.classList.add('ny-confetti--settled');
                });
            };

            if (showActiveCountdown) {
                let celebratedZero = false;
                const updateCountdown = () => {
                    const diffMs = targetMs - (Date.now() + clockOffsetMs);
                    if (diffMs > 0) {
                        const html = this.renderNewYearCountdownHtml(diffMs);
                        scope.querySelectorAll('.js-ny-countdown').forEach((el) => {
                            el.innerHTML = html;
                        });
                    } else if (!celebratedZero) {
                        celebratedZero = true;
                        scope.querySelectorAll('.js-ny-countdown').forEach((el) => {
                            el.innerHTML = '<div class="ny-countdown-wrap"><span class="ny-celebrate-banner">&#127881; HAPPY NEW YEAR! &#127881;</span></div>';
                        });
                        if (this.nyCountdownTimer) {
                            clearInterval(this.nyCountdownTimer);
                            this.nyCountdownTimer = null;
                        }
                        // Brief celebration, then return cleanly to subtle minimal New Year animation
                        this.nySettleTimer = setTimeout(() => {
                            scope.querySelectorAll('.js-ny-countdown').forEach((el) => {
                                el.innerHTML = '';
                            });
                            settleConfetti();
                        }, 12000);
                    }
                };
                updateCountdown();
                this.nyCountdownTimer = setInterval(updateCountdown, 1000);
            } else if (initialDiffMs < -(24 * 3600 * 1000)) {
                // Past celebration period: stop confetti automatically
                settleConfetti();
            }
        },

        escapeHtml(str) {
            return String(str || '').replace(/[&<>"']/g, (m) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
        },

        startLiveSync(apiUrl) {
            if (!apiUrl || this.pollTimer) return;
            this.pollTimer = setInterval(async () => {
                if (document.hidden) return;
                try {
                    const res = await fetch(apiUrl, { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
                    if (!res.ok) return;
                    const data = await res.json();
                    if (!data) return;
                    const cur = this.activeConfig || {};
                    if (
                        Number(data.config_version) !== Number(cur.config_version) ||
                        Boolean(data.enabled) !== Boolean(cur.enabled) ||
                        data.preset_key !== cur.preset_key
                    ) {
                        this.apply(data, document);
                    }
                } catch (e) {}
            }, 6000);
        }
    };

    window.JisaFestivalEngine = FestivalEngine;

    document.addEventListener('DOMContentLoaded', function () {
        const preloader = document.getElementById('xmasPreloader');
        if (preloader) {
            preloader.classList.add('is-done');
        }

        const initial = window.__JISA_FESTIVAL_CONFIG__;
        if (initial && document.getElementById('jisaFestStage')) {
            FestivalEngine.apply(initial, document);
            if (window.__JISA_FESTIVAL_API__) {
                FestivalEngine.startLiveSync(window.__JISA_FESTIVAL_API__);
            }

            let lastTier = window.innerWidth < 768 ? 'm' : (window.innerWidth < 1024 ? 't' : 'd');
            let resizeTimer = null;
            window.addEventListener('resize', function () {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function () {
                    const tier = window.innerWidth < 768 ? 'm' : (window.innerWidth < 1024 ? 't' : 'd');
                    if (tier !== lastTier && FestivalEngine.activeConfig) {
                        lastTier = tier;
                        FestivalEngine.apply(FestivalEngine.activeConfig, document);
                    }
                }, 180);
            });

            document.addEventListener('visibilitychange', function () {
                document.body.classList.toggle('jisa-tab-hidden', Boolean(document.hidden));
            });
            if (document.hidden) {
                document.body.classList.add('jisa-tab-hidden');
            }
        }
    });
})();
