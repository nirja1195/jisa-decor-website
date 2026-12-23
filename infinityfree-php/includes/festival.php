<?php
/**
 * Core PHP Dynamic Festival Animation Engine Service
 * Exact port of App\Services\FestivalService (17 Festivals + NONE, Asia/Kolkata scheduling, independent configs).
 */

declare(strict_types=1);

function festival_ist_now(): DateTimeImmutable
{
    return new DateTimeImmutable('now', new DateTimeZone('Asia/Kolkata'));
}

function festival_default_badge(string $presetKey, string $fallbackName = ''): array
{
    $map = [
        'christmas'           => ['display_name' => 'Christmas', 'greeting_text' => 'MERRY CHRISTMAS', 'theme' => 'christmas'],
        'new_year'            => ['display_name' => 'New Year', 'greeting_text' => 'HAPPY NEW YEAR 2027', 'theme' => 'new_year'],
        'diwali'              => ['display_name' => 'Diwali', 'greeting_text' => 'HAPPY DIWALI', 'theme' => 'diwali'],
        'raksha_bandhan'      => ['display_name' => 'Raksha Bandhan', 'greeting_text' => 'HAPPY RAKSHABANDHAN', 'theme' => 'raksha_bandhan'],
        'makar_sankranti'     => ['display_name' => 'Makar Sankranti', 'greeting_text' => 'HAPPY MAKAR SANKRANTI', 'theme' => 'makar_sankranti'],
        'holi'                => ['display_name' => 'Holi', 'greeting_text' => 'HAPPY HOLI', 'theme' => 'holi'],
        'independence_day'    => ['display_name' => 'Independence Day', 'greeting_text' => 'HAPPY INDEPENDENCE DAY', 'theme' => 'tricolour'],
        'republic_day'        => ['display_name' => 'Republic Day', 'greeting_text' => 'HAPPY REPUBLIC DAY', 'theme' => 'tricolour'],
        'krishna_janmashtami' => ['display_name' => 'Janmashtami', 'greeting_text' => 'HAPPY JANMASHTAMI', 'theme' => 'janmashtami'],
        'navratri'            => ['display_name' => 'Navratri', 'greeting_text' => 'HAPPY NAVRATRI', 'theme' => 'navratri'],
        'ganesh_chaturthi'    => ['display_name' => 'Ganesh Chaturthi', 'greeting_text' => 'HAPPY GANESH CHATURTHI', 'theme' => 'ganesh'],
        'dussehra'            => ['display_name' => 'Dussehra', 'greeting_text' => 'HAPPY DUSSEHRA', 'theme' => 'dussehra'],
        'vasant_panchami'     => ['display_name' => 'Vasant Panchami', 'greeting_text' => 'HAPPY VASANT PANCHAMI', 'theme' => 'vasant'],
        'maha_shivratri'      => ['display_name' => 'Maha Shivratri', 'greeting_text' => 'HAPPY MAHA SHIVRATRI', 'theme' => 'shivratri'],
        'rath_yatra'          => ['display_name' => 'Rath Yatra', 'greeting_text' => 'HAPPY RATH YATRA', 'theme' => 'rathyatra'],
        'bhai_dooj'           => ['display_name' => 'Bhai Dooj', 'greeting_text' => 'HAPPY BHAI DOOJ', 'theme' => 'bhaidooj'],
        'tulsi_vivah'         => ['display_name' => 'Tulsi Vivah', 'greeting_text' => 'HAPPY TULSI VIVAH', 'theme' => 'tulsivivah'],
        'uttarayan'           => ['display_name' => 'Uttarayan', 'greeting_text' => 'HAPPY UTTARAYAN', 'theme' => 'makar_sankranti'],
        'rakhi_purnima'       => ['display_name' => 'Rakhi Purnima', 'greeting_text' => 'HAPPY RAKHI', 'theme' => 'raksha_bandhan'],
    ];

    if (isset($map[$presetKey])) {
        return array_merge(['enabled' => true], $map[$presetKey]);
    }
    $cleanName = trim($fallbackName) ?: headline($presetKey);
    return [
        'enabled'       => true,
        'display_name'  => $cleanName,
        'greeting_text' => 'HAPPY ' . strtoupper($cleanName),
        'theme'         => 'jisa_brand',
    ];
}

function festival_resolve_badge(string $presetKey, array $stored = [], string $fallbackName = ''): array
{
    $def = festival_default_badge($presetKey, $fallbackName);
    $validThemes = [
        'christmas', 'diwali', 'new_year', 'holi', 'raksha_bandhan',
        'makar_sankranti', 'navratri', 'janmashtami', 'tricolour',
        'ganesh', 'dussehra', 'vasant', 'shivratri', 'rathyatra',
        'bhaidooj', 'tulsivivah', 'jisa_brand',
    ];
    $chosen = (string) ($stored['badge_theme'] ?? 'auto');
    $resolved = ($chosen === 'auto' || !in_array($chosen, $validThemes, true)) ? $def['theme'] : $chosen;
    return [
        'enabled'        => array_key_exists('badge_enabled', $stored) ? (bool) $stored['badge_enabled'] : true,
        'display_name'   => trim((string) ($stored['badge_display_name'] ?? '')) ?: $def['display_name'],
        'greeting_text'  => trim((string) ($stored['badge_greeting'] ?? '')) ?: $def['greeting_text'],
        'theme'          => $chosen === 'auto' ? 'auto' : $resolved,
        'resolved_theme' => $resolved,
    ];
}

function festival_defaults_for(string $presetKey): array
{
    return match ($presetKey) {
        'christmas' => [
            'snowfall' => true, 'santa' => true, 'tree' => true, 'lights' => true,
            'floating_snowflakes' => true, 'golden_stars' => true, 'gift_boxes' => true,
            'wreath' => true, 'sparkles' => true, 'decorative_elements' => true,
            'santa_speed' => 'medium', 'lights_speed' => 'medium', 'sparkle_intensity' => 'medium',
        ],
        'makar_sankranti' => [
            'enabled' => true, 'flying_kites' => true, 'rotating_firki' => true, 'kite_strings' => true,
            'floating_clouds' => true, 'flying_birds' => true, 'festival_decorations' => true,
            'rooftop_boy' => true, 'footer_decoration' => true, 'sunlight_sky' => true,
            'kite_mode' => 'static', 'kite_movement' => false, 'desktop_kite_quantity' => 'low',
            'mobile_kite_quantity' => 'very_low', 'speed' => 'slow', 'kite_count' => 4,
            'movement_intensity' => 'low', 'firki_speed' => 'slow', 'animation_size' => 'medium',
            'desktop_enabled' => true, 'mobile_enabled' => true, 'show_footer_message' => true,
            'footer_message' => 'Fly High, Celebrate Joy – Happy Makar Sankranti!',
        ],
        'vasant_panchami' => [
            'enabled' => true, 'falling_petals' => true, 'golden_particles' => true, 'butterflies' => true,
            'footer_animation' => true, 'footer_decoration' => true, 'show_message' => true,
            'message_title' => 'Happy Vasant Panchami',
            'message_subtitle' => 'Celebrating Knowledge, Wisdom & New Beginnings',
            'message_position' => 'footer', 'speed' => 'medium', 'petal_density' => 'medium',
            'intensity' => 'medium', 'desktop_enabled' => true, 'mobile_enabled' => true,
        ],
        'maha_shivratri' => [
            'enabled' => true, 'lord_shiva' => true, 'falling_petals' => true, 'golden_particles' => true,
            'divine_aura' => true, 'mountain_bg' => true, 'flowing_river' => true, 'trishul_deco' => true,
            'footer_animation' => true, 'show_message' => true, 'message_mantra' => 'ॐ नमः शिवाय',
            'message_title' => 'Happy Maha Shivratri',
            'message_subtitle' => 'May Lord Shiva Bless You With Peace, Strength & Prosperity',
            'message_position' => 'footer', 'speed' => 'medium', 'particle_density' => 'medium',
            'intensity' => 'medium', 'desktop_enabled' => true, 'mobile_enabled' => true,
        ],
        'holi' => [
            'enabled' => true, 'gulal_particles' => true, 'powder_clouds' => true, 'color_splash' => true,
            'confetti' => true, 'water_balloons' => true, 'pichkari_deco' => true, 'flower_petals' => true,
            'footer_animation' => true, 'footer_decoration' => true, 'show_message' => true, 'show_hindi' => true,
            'message_title' => 'Happy Holi!',
            'message_subtitle' => 'Celebrate the Festival of Colors, Happiness & Togetherness',
            'message_hindi' => 'बुरा ना मानो, होली है!', 'message_position' => 'footer',
            'speed' => 'medium', 'particle_density' => 'medium', 'color_intensity' => 'medium',
            'cloud_size' => 'medium', 'splash_frequency' => 'medium',
            'desktop_enabled' => true, 'mobile_enabled' => true,
        ],
        'rath_yatra' => [
            'enabled' => true, 'moving_rath' => true, 'wheel_rotation' => true, 'lord_jagannath' => true,
            'flower_petals' => true, 'waving_flags' => true, 'golden_particles' => true, 'divine_light' => true,
            'footer_animation' => true, 'show_message' => true, 'message_mantra' => 'जय जगन्नाथ!',
            'message_title' => 'Happy Rath Yatra',
            'message_subtitle' => 'May Lord Jagannath Bless Everyone With Happiness, Peace & Prosperity',
            'message_position' => 'footer', 'speed' => 'medium', 'petal_density' => 'medium',
            'particle_intensity' => 'medium', 'rath_speed' => 'medium',
            'desktop_enabled' => true, 'mobile_enabled' => true,
        ],
        'raksha_bandhan' => [
            'enabled' => true, 'floating_rakhi' => true, 'rakhi_display' => 'static',
            'flying_rakhi_animation' => false, 'rakhi_quantity' => 'low', 'rakhi_size' => 'small',
            'rakhi_visibility' => 'subtle', 'rakhi_rotation' => false, 'golden_particles' => true,
            'flower_petals' => true, 'gift_boxes' => false, 'decorative_ribbons' => false,
            'glowing_hearts' => false, 'brother_sister_scene' => true, 'puja_thali' => true,
            'footer_animation' => true, 'show_message' => true, 'show_hindi' => true,
            'message_title' => 'Happy Raksha Bandhan!',
            'message_subtitle' => 'Celebrating the Beautiful Bond of Love, Care & Protection',
            'message_hindi' => 'रिश्तों की मिठास और प्यार का त्योहार',
            'message_position' => 'footer', 'speed' => 'slow', 'particle_density' => 'low',
            'rakhi_rotation_speed' => 'slow', 'petal_density' => 'low',
            'desktop_enabled' => true, 'mobile_enabled' => true,
        ],
        'krishna_janmashtami' => [
            'enabled' => true, 'bal_krishna_visual' => true, 'peacock_feathers' => true,
            'flute_animation' => true, 'butter_pot' => true, 'floating_butter' => true,
            'flower_petals' => true, 'golden_particles' => true, 'divine_blue_aura' => true,
            'footer_animation' => true, 'show_message' => true, 'show_hindi' => true,
            'message_badge' => 'जय श्री कृष्ण!', 'message_title' => 'Happy Krishna Janmashtami',
            'message_subtitle' => 'May Lord Krishna Fill Your Life With Love, Happiness & Prosperity',
            'message_hindi' => 'हाथी घोड़ा पालकी, जय कन्हैया लाल की!',
            'message_position' => 'footer', 'speed' => 'medium', 'feather_density' => 'medium',
            'petal_density' => 'medium', 'particle_intensity' => 'medium', 'bal_krishna_size' => 'medium',
            'desktop_enabled' => true, 'mobile_enabled' => true,
        ],
        'ganesh_chaturthi' => [
            'enabled' => true, 'lord_ganesha_visual' => true, 'flower_petals' => true,
            'marigold_decorations' => true, 'golden_particles' => true, 'divine_light' => true,
            'diya_animation' => true, 'rangoli_decoration' => true, 'modak_decoration' => true,
            'mushak_decoration' => true, 'footer_animation' => true, 'show_message' => true,
            'message_badge' => 'गणपति बाप्पा मोरया!', 'message_title' => 'Happy Ganesh Chaturthi',
            'message_subtitle' => 'May Lord Ganesha Bless Your Life With Happiness, Wisdom & Prosperity',
            'message_position' => 'footer', 'speed' => 'medium', 'petal_density' => 'medium',
            'particle_intensity' => 'medium', 'lord_ganesha_size' => 'medium',
            'desktop_enabled' => true, 'mobile_enabled' => true,
        ],
        'navratri' => [
            'enabled' => true, 'garba_dancers' => true, 'dandiya_animation' => true,
            'mataji_visual' => true, 'festive_lights' => true, 'flower_petals' => true,
            'golden_particles' => true, 'decorative_diyas' => true, 'traditional_patterns' => true,
            'footer_animation' => true, 'show_message' => true, 'show_gujarati' => true,
            'message_badge' => 'જય માતાજી!', 'message_title' => 'Happy Navratri',
            'message_subtitle' => 'Celebrate the Colors of Tradition, Devotion & Garba',
            'message_gujarati' => 'નવ દિવસ ભક્તિ, શક્તિ અને ગરબાના રંગોનો ઉત્સવ!',
            'message_position' => 'footer', 'speed' => 'medium', 'dancer_count' => 6,
            'movement_intensity' => 'medium', 'dandiya_speed' => 'medium', 'particle_density' => 'medium',
            'light_intensity' => 'medium', 'desktop_enabled' => true, 'mobile_enabled' => true,
        ],
        'dussehra' => [
            'enabled' => true, 'ravan_effigy' => true, 'ten_head_visual' => true, 'ravan_dahan' => true,
            'golden_sparks' => true, 'fireworks' => true, 'flower_petals' => true, 'saffron_flags' => true,
            'diya_decorations' => true, 'golden_particles' => true, 'footer_animation' => true,
            'show_message' => true, 'show_gujarati' => true, 'message_badge' => 'जय श्री राम!',
            'message_title' => 'Happy Dussehra', 'message_subtitle' => 'Celebrating the Victory of Good Over Evil',
            'message_gujarati' => 'અસત્ય પર સત્યનો અને અધર્મ પર ધર્મનો વિજય!',
            'message_position' => 'footer', 'speed' => 'medium', 'particle_density' => 'medium',
            'fire_intensity' => 'medium', 'fireworks_frequency' => 'medium', 'ravan_size' => 'medium',
            'animation_duration' => 14, 'play_mode' => 'loop', 'desktop_enabled' => true, 'mobile_enabled' => true,
        ],
        'diwali' => [
            'enabled' => true, 'floating_diyas' => true, 'diya_flame' => true, 'fireworks' => true,
            'golden_particles' => true, 'flower_petals' => true, 'rangoli_animation' => true,
            'decorative_lanterns' => true, 'fairy_lights' => true, 'toran_decorations' => true,
            'footer_animation' => true, 'show_message' => true, 'show_gujarati' => true,
            'message_badge' => 'शुभ दीपावली!', 'message_title' => 'Happy Diwali',
            'message_subtitle' => 'May the Festival of Lights Bring Happiness, Prosperity & New Beginnings',
            'message_gujarati' => 'દીપાવલીના પાવન પર્વની હાર્દિક શુભકામનાઓ!',
            'message_position' => 'footer', 'speed' => 'medium', 'diya_quantity' => 'medium',
            'fireworks_frequency' => 'medium', 'particle_density' => 'medium', 'light_intensity' => 'medium',
            'rangoli_size' => 'medium', 'desktop_enabled' => true, 'mobile_enabled' => true,
        ],
        'bhai_dooj' => [
            'enabled' => true, 'brother_sister_scene' => true, 'tilak_ceremony' => true, 'puja_thali' => true,
            'diya_animation' => true, 'flower_petals' => true, 'golden_particles' => true,
            'gift_boxes' => true, 'decorative_hearts' => true, 'footer_animation' => true,
            'show_message' => true, 'show_hindi' => true, 'show_gujarati' => true,
            'message_title' => 'Happy Bhai Dooj!',
            'message_subtitle' => 'Celebrating the Beautiful Bond of Love Between Brothers & Sisters',
            'message_hindi' => 'भाई-बहन के प्रेम और विश्वास का पावन त्योहार',
            'message_gujarati' => 'ભાઈ-બહેનના પ્રેમ અને લાગણીના પવિત્ર પર્વની શુભકામનાઓ!',
            'message_position' => 'footer', 'speed' => 'medium', 'petal_density' => 'medium',
            'particle_intensity' => 'medium', 'puja_thali_size' => 'medium', 'human_scene_size' => 'medium',
            'desktop_enabled' => true, 'mobile_enabled' => true,
        ],
        'tulsi_vivah' => [
            'enabled' => true, 'tulsi_plant' => true, 'tulsi_leaves' => true,
            'shaligram_decoration' => true, 'wedding_mandap' => true, 'flower_garlands' => true,
            'flower_petals' => true, 'diya_animation' => true, 'golden_particles' => true,
            'rangoli_decoration' => true, 'footer_animation' => true, 'show_message' => true,
            'show_gujarati' => true, 'message_badge' => 'शुभ तुलसी विवाह!',
            'message_title' => 'Happy Tulsi Vivah',
            'message_subtitle' => 'Celebrating the Sacred Union of Tulsi Mata & Lord Vishnu',
            'message_gujarati' => 'તુલસી વિવાહના પાવન પર્વની હાર્દિક શુભકામનાઓ!',
            'message_position' => 'footer', 'speed' => 'medium', 'petal_density' => 'medium',
            'particle_intensity' => 'medium', 'tulsi_size' => 'medium', 'mandap_intensity' => 'medium',
            'desktop_enabled' => true, 'mobile_enabled' => true,
        ],
        'republic_day' => [
            'enabled' => true, 'waving_flag' => true, 'ashoka_chakra' => true, 'tricolor_particles' => true,
            'tricolor_ribbons' => true, 'flower_petals' => true, 'patriotic_background' => true,
            'footer_animation' => true, 'show_message' => true, 'show_hindi' => true, 'show_gujarati' => true,
            'message_title' => 'Happy Republic Day',
            'message_subtitle' => 'Celebrating Our Constitution, Unity & Freedom',
            'message_hindi' => 'गणतंत्र दिवस की हार्दिक शुभकामनाएं!',
            'message_gujarati' => 'પ્રજાસત્તાક દિવસની હાર્દિક શુભકામનાઓ!',
            'message_position' => 'footer', 'speed' => 'medium', 'particle_density' => 'medium',
            'flag_intensity' => 'medium', 'ribbon_speed' => 'medium', 'background_size' => 'medium',
            'desktop_enabled' => true, 'mobile_enabled' => true,
            'auto_activate' => false, 'auto_start' => '', 'auto_end' => '', 'manual_override' => false,
        ],
        'independence_day' => [
            'enabled' => true, 'waving_flag' => true, 'floating_balloons' => true, 'ashoka_chakra' => true,
            'flying_birds' => true, 'tricolor_ribbons' => true, 'tricolor_confetti' => true,
            'patriotic_background' => true, 'footer_animation' => true, 'show_message' => true,
            'show_hindi' => true, 'show_gujarati' => true,
            'message_title' => 'Happy Independence Day',
            'message_subtitle' => 'Celebrating Freedom, Unity & Pride',
            'message_hindi' => 'स्वतंत्रता दिवस की हार्दिक शुभकामनाएं!',
            'message_gujarati' => 'સ્વાતંત્ર્ય દિવસની હાર્દિક શુભકામનાઓ!',
            'message_position' => 'footer', 'speed' => 'medium', 'particle_density' => 'medium',
            'flag_intensity' => 'medium', 'balloon_quantity' => 'medium', 'ribbon_speed' => 'medium',
            'background_size' => 'medium', 'desktop_enabled' => true, 'mobile_enabled' => true,
            'auto_activate' => false, 'auto_start' => '', 'auto_end' => '', 'manual_override' => false,
        ],
        'new_year' => [
            'enabled' => true, 'countdown_enabled' => true, 'fireworks' => true,
            'golden_fireworks' => true, 'silver_fireworks' => false, 'floating_balloons' => false,
            'confetti' => true, 'golden_particles' => true, 'sparkling_stars' => true,
            'decorative_ribbons' => false, 'side_decorations' => true, 'left_decorations' => true,
            'right_decorations' => true, 'party_symbols' => true, 'footer_animation' => true,
            'show_message' => true, 'show_gujarati' => true,
            'message_title' => 'HAPPY NEW YEAR 2027', 'badge_greeting' => 'HAPPY NEW YEAR 2027',
            'message_subtitle' => 'Wishing You Happiness, Success & New Beginnings',
            'message_gujarati' => 'નવા વર્ષની હાર્દિક શુભકામનાઓ!',
            'message_position' => 'footer', 'text_color' => '#D4AF37', 'speed' => 'slow',
            'fireworks_intensity' => 'very_low', 'fireworks_frequency' => 'occasional',
            'confetti_density' => 'very_low', 'balloon_quantity' => 'low',
            'particle_quantity' => 'very_low', 'particle_intensity' => 'very_low',
            'animation_opacity' => 0.45, 'countdown_target' => '', 'countdown_timezone' => 'Asia/Kolkata',
            'desktop_enabled' => true, 'mobile_enabled' => true, 'mobile_decorations' => 'minimal',
            'auto_activate' => false, 'auto_start' => '', 'auto_end' => '', 'manual_override' => false,
        ],
        default => [],
    };
}

function festival_catalog_definitions(): array
{
    return [
        'christmas' => [
            'name' => 'Christmas', 'icon' => '🎄', 'column' => 'effects',
            'default_start' => '2026-12-20', 'default_end' => '2026-12-31',
            'elements' => [
                ['key' => 'snowfall', 'title' => 'Snowfall', 'desc' => 'Show gentle falling snowflakes across the website.'],
                ['key' => 'santa', 'title' => 'Santa Animation', 'desc' => 'Show animated Santa sleigh gliding across the screen.'],
                ['key' => 'tree', 'title' => 'Christmas Tree', 'desc' => 'Show decorated Christmas tree festive accents.'],
                ['key' => 'lights', 'title' => 'Christmas Lights', 'desc' => 'Show glowing Christmas lights in header and footer.'],
                ['key' => 'floating_snowflakes', 'title' => 'Floating Snowflakes', 'desc' => 'Show large drifting crystal snowflakes.'],
                ['key' => 'gift_boxes', 'title' => 'Gift Decorations', 'desc' => 'Show wrapped Christmas gift box ornaments.'],
            ],
        ],
        'new_year' => [
            'name' => 'New Year', 'icon' => '🎉', 'column' => 'new_year_effects',
            'default_start' => '2026-01-01', 'default_end' => '2026-01-10',
            'elements' => [
                ['key' => 'fireworks', 'title' => 'Fireworks', 'desc' => 'Show 1–2 subtle golden & champagne background fireworks bursts.'],
                ['key' => 'golden_particles', 'title' => 'Floating Particles', 'desc' => 'Show 5–10 small floating golden particles around background edges.'],
                ['key' => 'confetti', 'title' => 'Confetti', 'desc' => 'Show a few minimal slow golden confetti pieces away from content.'],
                ['key' => 'countdown_enabled', 'title' => 'Countdown', 'desc' => 'Show a compact luxury golden countdown timer until New Year.'],
                ['key' => 'show_message', 'title' => 'Festive Message', 'desc' => 'Display the Happy New Year & Gujarati greeting cleanly.'],
                ['key' => 'footer_animation', 'title' => 'Footer Festive Lighting', 'desc' => 'Show subtle warm New Year lighting and sparkles in the footer.'],
            ],
        ],
        'makar_sankranti' => [
            'name' => 'Makar Sankranti', 'icon' => '🪁', 'column' => 'sankranti_effects',
            'default_start' => '2026-01-13', 'default_end' => '2026-01-16',
            'elements' => [
                ['key' => 'flying_kites', 'title' => 'Decorative Kites', 'desc' => 'Show decorative Indian Patang kites placed cleanly along outer background edges.'],
                ['key' => 'rotating_firki', 'title' => 'Footer Firki Animation', 'desc' => 'Show slow, subtle rotating kite reel (firki) near footer decoration.'],
                ['key' => 'kite_strings', 'title' => 'Kite Strings', 'desc' => 'Show short decorative kite strings anchored safely away from text.'],
                ['key' => 'flying_birds', 'title' => 'Footer Sky Birds', 'desc' => 'Show peaceful distant birds in the footer sky scene.'],
                ['key' => 'rooftop_boy', 'title' => 'Rooftop Boy Animation', 'desc' => 'Show photorealistic rooftop kite-flying boy celebration in footer.'],
                ['key' => 'footer_decoration', 'title' => 'Footer Animation', 'desc' => 'Show dedicated Makar Sankranti skyline in footer.'],
            ],
        ],
        'vasant_panchami' => [
            'name' => 'Vasant Panchami', 'icon' => '🌼', 'column' => 'vasant_panchami_effects',
            'default_start' => '2026-01-22', 'default_end' => '2026-01-25',
            'elements' => [
                ['key' => 'falling_petals', 'title' => 'Floating Flower Petals', 'desc' => 'Show gentle falling yellow and marigold petals.'],
                ['key' => 'golden_particles', 'title' => 'Golden Particles', 'desc' => 'Show warm golden glowing sparkles across the screen.'],
                ['key' => 'butterflies', 'title' => 'Butterflies', 'desc' => 'Show fluttering spring butterflies animation.'],
                ['key' => 'footer_decoration', 'title' => 'Floral Decorations', 'desc' => 'Show yellow & white floral spring corner accents.'],
                ['key' => 'footer_animation', 'title' => 'Footer Animation', 'desc' => 'Show Saraswati Puja & veena illustration in footer.'],
            ],
        ],
        'maha_shivratri' => [
            'name' => 'Maha Shivratri', 'icon' => '🔱', 'column' => 'maha_shivratri_effects',
            'default_start' => '2026-02-14', 'default_end' => '2026-02-17',
            'elements' => [
                ['key' => 'lord_shiva', 'title' => 'Lord Shiva Visual', 'desc' => 'Show devotional meditating Lord Shiva artwork.'],
                ['key' => 'divine_aura', 'title' => 'Divine Aura', 'desc' => 'Show midnight blue and saffron divine aura lighting.'],
                ['key' => 'trishul_deco', 'title' => 'Trishul Decoration', 'desc' => 'Show sacred Trishul and damaru motifs.'],
                ['key' => 'falling_petals', 'title' => 'Falling Flower Petals', 'desc' => 'Show sacred petals drifting smoothly downward.'],
                ['key' => 'golden_particles', 'title' => 'Golden Particles', 'desc' => 'Show soft spiritual golden sparkles.'],
                ['key' => 'footer_animation', 'title' => 'Footer Animation', 'desc' => 'Show Himalayan Maha Shivratri scene in footer.'],
            ],
        ],
        'holi' => [
            'name' => 'Holi', 'icon' => '🎨', 'column' => 'holi_effects',
            'default_start' => '2026-03-02', 'default_end' => '2026-03-06',
            'elements' => [
                ['key' => 'gulal_particles', 'title' => 'Floating Gulal', 'desc' => 'Show colorful floating Holi gulal particles.'],
                ['key' => 'powder_clouds', 'title' => 'Color Powder Clouds', 'desc' => 'Show smooth drifting clouds of festive powder.'],
                ['key' => 'color_splash', 'title' => 'Color Splash', 'desc' => 'Show vibrant color splashes around hero sections.'],
                ['key' => 'confetti', 'title' => 'Confetti', 'desc' => 'Show bright rainbow celebration confetti.'],
                ['key' => 'pichkari_deco', 'title' => 'Pichkari Decorations', 'desc' => 'Show colorful festive pichkari & gulal accents.'],
                ['key' => 'footer_animation', 'title' => 'Footer Animation', 'desc' => 'Show colorful Holi celebration banner in footer.'],
            ],
        ],
        'rath_yatra' => [
            'name' => 'Rath Yatra', 'icon' => '🛕', 'column' => 'rath_yatra_effects',
            'default_start' => '2026-07-15', 'default_end' => '2026-07-18',
            'elements' => [
                ['key' => 'moving_rath', 'title' => 'Moving Rath', 'desc' => 'Show decorated traditional wooden Rath chariot.'],
                ['key' => 'wheel_rotation', 'title' => 'Rath Wheel Rotation', 'desc' => 'Show smooth wheel rotation synchronized with Rath.'],
                ['key' => 'lord_jagannath', 'title' => 'Lord Jagannath Visual', 'desc' => 'Show devotional Jagannath trinity Pattachitra art.'],
                ['key' => 'waving_flags', 'title' => 'Waving Flags', 'desc' => 'Show colorful waving temple flags atop the Rath.'],
                ['key' => 'flower_petals', 'title' => 'Falling Flower Petals', 'desc' => 'Show saffron and marigold petals falling from above.'],
                ['key' => 'footer_animation', 'title' => 'Footer Animation', 'desc' => 'Show Puri Rath Yatra procession in footer.'],
            ],
        ],
        'raksha_bandhan' => [
            'name' => 'Raksha Bandhan', 'icon' => '🧵', 'column' => 'raksha_bandhan_effects',
            'default_start' => '2026-08-27', 'default_end' => '2026-08-30',
            'elements' => [
                ['key' => 'floating_rakhi', 'title' => 'Decorative Rakhi', 'desc' => 'Show static traditional red and gold Rakhi medallions in outer background corners.'],
                ['key' => 'rakhi_rotation', 'title' => 'Rakhi Rotation', 'desc' => 'Enable slow subtle spin on the Rakhi medallion.'],
                ['key' => 'brother_sister_scene', 'title' => 'Brother-Sister Scene', 'desc' => 'Show photorealistic Indian sibling Rakhi scene in footer.'],
                ['key' => 'puja_thali', 'title' => 'Puja Thali', 'desc' => 'Show decorated Aarti thali with diya, kumkum & sweets.'],
                ['key' => 'flower_petals', 'title' => 'Flower Petals', 'desc' => 'Show minimal rose & marigold petals along background edges.'],
                ['key' => 'footer_animation', 'title' => 'Footer Animation', 'desc' => 'Show Raksha Bandhan siblings & thali scene in footer.'],
            ],
        ],
        'krishna_janmashtami' => [
            'name' => 'Krishna Janmashtami', 'icon' => '🦚', 'column' => 'janmashtami_effects',
            'default_start' => '2026-09-03', 'default_end' => '2026-09-06',
            'elements' => [
                ['key' => 'bal_krishna_visual', 'title' => 'Bal Krishna Visual', 'desc' => 'Show devotional child Krishna artwork.'],
                ['key' => 'peacock_feathers', 'title' => 'Peacock Feathers', 'desc' => 'Show floating Mor Pankh peacock feathers.'],
                ['key' => 'flute_animation', 'title' => 'Flute Animation', 'desc' => 'Show glowing golden bansuri flute motif.'],
                ['key' => 'butter_pot', 'title' => 'Butter Pot', 'desc' => 'Show swinging decorated Dahi Handi Matki.'],
                ['key' => 'floating_butter', 'title' => 'Floating Butter', 'desc' => 'Show festive Makhan butter highlights.'],
                ['key' => 'footer_animation', 'title' => 'Footer Animation', 'desc' => 'Show Gokul Janmashtami celebration scene in footer.'],
            ],
        ],
        'ganesh_chaturthi' => [
            'name' => 'Ganesh Chaturthi', 'icon' => '🐘', 'column' => 'ganesh_chaturthi_effects',
            'default_start' => '2026-09-13', 'default_end' => '2026-09-23',
            'elements' => [
                ['key' => 'lord_ganesha_visual', 'title' => 'Lord Ganesha Visual', 'desc' => 'Show devotional Lord Ganesha seated on lotus throne.'],
                ['key' => 'flower_petals', 'title' => 'Flower Petals', 'desc' => 'Show saffron and pink flower petals drifting softly.'],
                ['key' => 'diya_animation', 'title' => 'Diyas', 'desc' => 'Show glowing oil diyas with warm flickering flames.'],
                ['key' => 'golden_particles', 'title' => 'Golden Particles', 'desc' => 'Show warm golden festive sparkles & divine rays.'],
                ['key' => 'rangoli_decoration', 'title' => 'Rangoli', 'desc' => 'Show traditional circular floor rangoli motif.'],
                ['key' => 'modak_decoration', 'title' => 'Modak Decorations', 'desc' => 'Show traditional modak prasad plate ornament.'],
                ['key' => 'footer_animation', 'title' => 'Footer Animation', 'desc' => 'Show Ganesh Chaturthi pandal scene in footer.'],
            ],
        ],
        'navratri' => [
            'name' => 'Navratri', 'icon' => '💃', 'column' => 'navratri_effects',
            'default_start' => '2026-10-10', 'default_end' => '2026-10-19',
            'elements' => [
                ['key' => 'garba_dancers', 'title' => 'Garba Dancers', 'desc' => 'Show vibrant Gujarati Garba celebration visual.'],
                ['key' => 'dandiya_animation', 'title' => 'Dandiya Animation', 'desc' => 'Show crossing decorated Dandiya Raas sticks.'],
                ['key' => 'festive_lights', 'title' => 'Festive Lights', 'desc' => 'Show colorful twinkling Navratri fairy lights.'],
                ['key' => 'flower_petals', 'title' => 'Flower Petals', 'desc' => 'Show vibrant marigold and rose petals.'],
                ['key' => 'mataji_visual', 'title' => 'Mataji Visual', 'desc' => 'Show devotional Maa Ambaji shrine artwork.'],
                ['key' => 'footer_animation', 'title' => 'Footer Animation', 'desc' => 'Show Navratri Garba celebration scene in footer.'],
            ],
        ],
        'dussehra' => [
            'name' => 'Dussehra (Vijayadashami)', 'icon' => '🏹', 'column' => 'dussehra_effects',
            'default_start' => '2026-10-19', 'default_end' => '2026-10-22',
            'elements' => [
                ['key' => 'ravan_effigy', 'title' => 'Ravan Effigy', 'desc' => 'Show traditional ten-headed Ravan effigy visual.'],
                ['key' => 'ravan_dahan', 'title' => 'Ravan Dahan', 'desc' => 'Show stylized ceremonial illumination effect.'],
                ['key' => 'golden_sparks', 'title' => 'Golden Sparks', 'desc' => 'Show rising golden embers and festive sparks.'],
                ['key' => 'fireworks', 'title' => 'Fireworks', 'desc' => 'Show saffron and gold celebratory sky fireworks.'],
                ['key' => 'flower_petals', 'title' => 'Flower Petals', 'desc' => 'Show falling marigold and crimson petals.'],
                ['key' => 'footer_animation', 'title' => 'Footer Animation', 'desc' => 'Show Dussehra ground & Dhanush scene in footer.'],
            ],
        ],
        'diwali' => [
            'name' => 'Diwali', 'icon' => '🪔', 'column' => 'diwali_effects',
            'default_start' => '2026-11-06', 'default_end' => '2026-11-12',
            'elements' => [
                ['key' => 'floating_diyas', 'title' => 'Floating Diyas', 'desc' => 'Show traditional clay oil diyas glowing across the site.'],
                ['key' => 'diya_flame', 'title' => 'Diya Flame Movement', 'desc' => 'Show warm animated flame flicker on each diya.'],
                ['key' => 'fireworks', 'title' => 'Fireworks', 'desc' => 'Show multi-color golden, orange & red sky fireworks.'],
                ['key' => 'rangoli_animation', 'title' => 'Rangoli', 'desc' => 'Show traditional colorful courtyard rangoli art.'],
                ['key' => 'fairy_lights', 'title' => 'Fairy Lights', 'desc' => 'Show warm golden fairy lights along header & archway.'],
                ['key' => 'golden_particles', 'title' => 'Golden Particles', 'desc' => 'Show floating golden sparkles across the page.'],
                ['key' => 'footer_animation', 'title' => 'Footer Animation', 'desc' => 'Show Diwali house entrance archway & diyas in footer.'],
            ],
        ],
        'bhai_dooj' => [
            'name' => 'Bhai Dooj', 'icon' => '🙏', 'column' => 'bhai_dooj_effects',
            'default_start' => '2026-11-10', 'default_end' => '2026-11-13',
            'elements' => [
                ['key' => 'brother_sister_scene', 'title' => 'Brother-Sister Scene', 'desc' => 'Show authentic Indian brother-sister celebration visual.'],
                ['key' => 'tilak_ceremony', 'title' => 'Tilak Ceremony', 'desc' => 'Show traditional kumkum tilak & blessing motifs.'],
                ['key' => 'puja_thali', 'title' => 'Puja Thali', 'desc' => 'Show ornate golden puja thali with diya, kumkum & sweets.'],
                ['key' => 'diya_animation', 'title' => 'Diyas', 'desc' => 'Show glowing earthen diyas with warm flames.'],
                ['key' => 'flower_petals', 'title' => 'Flower Petals', 'desc' => 'Show rose and marigold petals floating gently.'],
                ['key' => 'footer_animation', 'title' => 'Footer Animation', 'desc' => 'Show Bhai Dooj puja thali & sibling scene in footer.'],
            ],
        ],
        'tulsi_vivah' => [
            'name' => 'Tulsi Vivah', 'icon' => '🌿', 'column' => 'tulsi_vivah_effects',
            'default_start' => '2026-11-20', 'default_end' => '2026-11-23',
            'elements' => [
                ['key' => 'tulsi_plant', 'title' => 'Tulsi Plant', 'desc' => 'Show decorated sacred Tulsi Vrindavan with wedding cloth.'],
                ['key' => 'shaligram_decoration', 'title' => 'Shaligram Decoration', 'desc' => 'Show respectful Shaligram representation on silk chowki.'],
                ['key' => 'wedding_mandap', 'title' => 'Wedding Mandap', 'desc' => 'Show traditional mandap canopy with sugarcane pillars.'],
                ['key' => 'flower_garlands', 'title' => 'Flower Garlands', 'desc' => 'Show swaying marigold and rose wedding garlands.'],
                ['key' => 'diya_animation', 'title' => 'Diyas', 'desc' => 'Show glowing earthen diyas around Tulsi Vrindavan.'],
                ['key' => 'footer_animation', 'title' => 'Footer Animation', 'desc' => 'Show Tulsi Vivah mandap & Vrindavan scene in footer.'],
            ],
        ],
        'republic_day' => [
            'name' => 'Republic Day', 'icon' => '🇮🇳', 'column' => 'republic_day_effects',
            'default_start' => '2026-01-25', 'default_end' => '2026-01-27',
            'elements' => [
                ['key' => 'waving_flag', 'title' => 'Indian Flag', 'desc' => 'Show 3:2 Indian Tiranga waving naturally in breeze.'],
                ['key' => 'ashoka_chakra', 'title' => 'Ashoka Chakra', 'desc' => 'Show rotating 24-spoke Navy Blue Ashoka Chakra emblem.'],
                ['key' => 'tricolor_particles', 'title' => 'Tricolor Particles', 'desc' => 'Show floating saffron, white, green & gold particles.'],
                ['key' => 'tricolor_ribbons', 'title' => 'Tricolor Ribbons', 'desc' => 'Show flowing saffron, white & green patriotic ribbons.'],
                ['key' => 'patriotic_background', 'title' => 'Patriotic Background', 'desc' => 'Show India Gate monument backdrop & tricolor lighting.'],
                ['key' => 'footer_animation', 'title' => 'Footer Animation', 'desc' => 'Show Republic Day flag & Ashoka Chakra scene in footer.'],
            ],
        ],
        'independence_day' => [
            'name' => 'Independence Day', 'icon' => '🕊️', 'column' => 'independence_day_effects',
            'default_start' => '2026-08-14', 'default_end' => '2026-08-16',
            'elements' => [
                ['key' => 'waving_flag', 'title' => 'Indian Flag', 'desc' => 'Show waving Indian Tiranga against bright blue sky.'],
                ['key' => 'floating_balloons', 'title' => 'Floating Tricolor Balloons', 'desc' => 'Show saffron, white & green balloons rising gently.'],
                ['key' => 'ashoka_chakra', 'title' => 'Ashoka Chakra', 'desc' => 'Show rotating 24-spoke Navy Blue Ashoka Chakra emblem.'],
                ['key' => 'flying_birds', 'title' => 'Flying Birds', 'desc' => 'Show peaceful animated birds gliding across the sky.'],
                ['key' => 'tricolor_confetti', 'title' => 'Tricolor Confetti', 'desc' => 'Show celebratory saffron, white & green confetti.'],
                ['key' => 'footer_animation', 'title' => 'Footer Animation', 'desc' => 'Show Independence Day Red Fort & balloons scene in footer.'],
            ],
        ],
    ];
}

function festival_decode_json(?string $raw): array
{
    if (!$raw) {
        return [];
    }
    $d = json_decode($raw, true);
    return is_array($d) ? $d : [];
}

function festival_ensure_none_seeded(): array
{
    $existing = db_one("SELECT * FROM festivals WHERE slug = 'none' OR preset_key = 'none' LIMIT 1");
    if ($existing) {
        return $existing;
    }
    $now = db_now();
    $id = db_insert(
        'INSERT INTO festivals (slug, name, category, preset_key, icon, animation_type, is_active, sort_order, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?)',
        ['none', 'NONE (No Animation)', 'system', 'none', '🚫', 'none', 1, 0, $now, $now]
    );
    return db_one('SELECT * FROM festivals WHERE id = ?', [$id]);
}

function festival_get_settings(): ?array
{
    if (!db_table_exists('festival_settings')) {
        return null;
    }
    $row = db_one('SELECT * FROM festival_settings ORDER BY id ASC LIMIT 1');
    if (!$row) {
        $now = db_now();
        $id = db_insert(
            'INSERT INTO festival_settings (manual_override, animations_enabled, particle_density, animation_intensity, animation_speed, show_decorations, decorative_motion, content_protection, allow_over_content, mobile_enabled, mobile_animation_mode, reduce_motion_support, config_version, created_at, updated_at) VALUES (1,0,"very_low","very_low","slow",1,"static",1,0,1,"minimal",1,1,?,?)',
            [$now, $now]
        );
        $row = db_one('SELECT * FROM festival_settings WHERE id = ?', [$id]);
    }
    return $row;
}

function festival_get_global_controls(?array $setting = null): array
{
    if (!$setting) {
        $setting = festival_get_settings();
    }
    $rawDensity = (string) ($setting['particle_density'] ?? 'very_low');
    $density = in_array($rawDensity, ['very_low', 'low', 'medium'], true) ? $rawDensity : 'very_low';

    $rawInt = (string) ($setting['animation_intensity'] ?? 'very_low');
    $intensity = in_array($rawInt, ['very_low', 'low', 'medium'], true)
        ? $rawInt
        : ($rawInt === 'normal' ? 'low' : 'very_low');

    $speed = (($setting['animation_speed'] ?? 'slow') === 'normal') ? 'normal' : 'slow';
    $showDeco = isset($setting['show_decorations']) ? (bool) $setting['show_decorations'] : true;
    $decoMotion = (($setting['decorative_motion'] ?? 'static') === 'animated') ? 'animated' : 'static';
    $allowOver = (bool) ($setting['allow_over_content'] ?? false);
    $contentProt = $allowOver ? (isset($setting['content_protection']) ? (bool) $setting['content_protection'] : true) : true;
    $mobileMode = (($setting['mobile_animation_mode'] ?? 'minimal') === 'off' || (isset($setting['mobile_enabled']) && !(bool) $setting['mobile_enabled'])) ? 'off' : 'minimal';
    $reduceMotion = isset($setting['reduce_motion_support']) ? (bool) $setting['reduce_motion_support'] : true;

    return [
        'particle_density'      => $density,
        'animation_intensity'   => $intensity,
        'animation_speed'       => $speed,
        'show_decorations'      => $showDeco,
        'decorative_motion'     => $decoMotion,
        'content_protection'    => $contentProt,
        'allow_over_content'    => $allowOver,
        'mobile_animation'      => $mobileMode,
        'reduce_motion_support' => $reduceMotion,
    ];
}

function festival_resolve_new_year_countdown_target(array $cfg): string
{
    $now = festival_ist_now();
    $tz = new DateTimeZone('Asia/Kolkata');
    $raw = trim((string) ($cfg['countdown_target'] ?? ''));
    if ($raw !== '') {
        try {
            $parsed = new DateTimeImmutable($raw, $tz);
            if ($parsed > $now->modify('-1 day')) {
                return $parsed->format(DateTimeInterface::ATOM);
            }
        } catch (Throwable $e) {
            // Fall through
        }
    }
    if ((int) $now->format('n') === 1 && (int) $now->format('j') === 1) {
        return $now->setTime(0, 0, 0)->format(DateTimeInterface::ATOM);
    }
    $nextYear = ((int) $now->format('Y')) + 1;
    return (new DateTimeImmutable("{$nextYear}-01-01 00:00:00", $tz))->format(DateTimeInterface::ATOM);
}

function festival_is_auto_window_active(array $cfg, int $month, int $day, DateTimeImmutable $now): bool
{
    if (empty($cfg['auto_activate']) || !empty($cfg['manual_override'])) {
        return false;
    }
    $startStr = trim((string) ($cfg['auto_start'] ?? ''));
    $endStr = trim((string) ($cfg['auto_end'] ?? ''));
    if ($startStr === '' && $endStr === '') {
        return (int) $now->format('n') === $month && (int) $now->format('j') === $day;
    }
    $tz = new DateTimeZone('Asia/Kolkata');
    try {
        $start = $startStr !== '' ? new DateTimeImmutable($startStr, $tz) : $now->setDate((int) $now->format('Y'), $month, $day)->setTime(0, 0, 0);
        $end = $endStr !== '' ? new DateTimeImmutable($endStr, $tz) : $start->setTime(23, 59, 59);
        return $now >= $start && $now <= $end;
    } catch (Throwable $e) {
        return false;
    }
}

function festival_format_christmas_settings(array $setting, array $effects): array
{
    return [
        'animations_enabled' => (bool) ($setting['animations_enabled'] ?? false),
        'intensity'          => $setting['animation_intensity'] ?: 'medium',
        'speed'              => $setting['animation_speed'] ?: 'medium',
        'particle_count'     => (int) ($setting['particle_count'] ?: 26),
        'density'            => $setting['particle_density'] ?: 'medium',
        'duration'           => (int) ($setting['animation_duration'] ?: 12),
        'desktop_enabled'    => (bool) ($setting['desktop_enabled'] ?? true),
        'mobile_enabled'     => (bool) ($setting['mobile_enabled'] ?? true),
        'show_decorations'   => (bool) ($effects['decorative_elements'] ?? ($setting['show_decorations'] ?? true)),
        'santa_speed'        => $effects['santa_speed'] ?? 'medium',
        'lights_speed'       => $effects['lights_speed'] ?? 'medium',
        'sparkle_intensity'  => $effects['sparkle_intensity'] ?? 'medium',
        'effects' => [
            'snowfall'            => (bool) ($effects['snowfall'] ?? true),
            'santa'               => (bool) ($effects['santa'] ?? true),
            'tree'                => (bool) ($effects['tree'] ?? true),
            'lights'              => (bool) ($effects['lights'] ?? true),
            'floating_snowflakes' => (bool) ($effects['floating_snowflakes'] ?? true),
            'golden_stars'        => (bool) ($effects['golden_stars'] ?? true),
            'gift_boxes'          => (bool) ($effects['gift_boxes'] ?? true),
            'wreath'              => (bool) ($effects['wreath'] ?? true),
            'sparkles'            => (bool) ($effects['sparkles'] ?? true),
            'decorative_elements' => (bool) ($effects['decorative_elements'] ?? true),
        ],
    ];
}

function festival_resolve_active_payload(): array
{
    if (!db_table_exists('festival_settings') || !db_table_exists('festivals')) {
        return ['enabled' => false, 'preset_key' => 'none', 'config_version' => 1, 'timezone' => 'Asia/Kolkata', 'global_controls' => festival_get_global_controls(null)];
    }

    $setting = festival_get_settings();
    $now = festival_ist_now();
    $today = $now->format('Y-m-d');
    $activeId = (int) ($setting['active_festival_id'] ?? 0);
    $activeFest = $activeId > 0 ? db_one('SELECT * FROM festivals WHERE id = ? LIMIT 1', [$activeId]) : null;

    $xmasEffects = array_merge(festival_defaults_for('christmas'), festival_decode_json($setting['effects'] ?? null));

    $finalize = static function (array $payload) use ($setting): array {
        $preset = $payload['preset_key'] ?? 'none';
        $catalog = festival_catalog_definitions();
        if (!empty($payload['enabled']) && $preset !== 'none' && isset($catalog[$preset])) {
            $col = $catalog[$preset]['column'];
            $rawCol = festival_decode_json($setting[$col] ?? null);
            $fbName = (string) ($payload['festival']['name'] ?? $catalog[$preset]['name']);
            $badge = festival_resolve_badge($preset, $rawCol, $fbName);
            $payload['badge'] = $badge;
            if (isset($payload['festival']) && is_array($payload['festival'])) {
                $payload['festival']['greeting_badge'] = $badge['greeting_text'];
            }
        } else {
            $payload['badge'] = [
                'enabled'        => false,
                'display_name'   => '',
                'greeting_text'  => '',
                'theme'          => 'auto',
                'resolved_theme' => 'jisa_brand',
            ];
        }
        $payload['global_controls'] = festival_get_global_controls($setting);
        return $payload;
    };

    if (!empty($setting['manual_override']) && (!$activeFest || $activeFest['preset_key'] === 'none' || empty($setting['animations_enabled']))) {
        return $finalize([
            'enabled'        => false,
            'mode'           => 'none',
            'config_version' => (int) $setting['config_version'],
            'preset_key'     => 'none',
            'timezone'       => 'Asia/Kolkata',
            'server_time'    => $now->format(DateTimeInterface::ATOM),
            'festival'       => null,
            'settings'       => festival_format_christmas_settings($setting, $xmasEffects),
        ]);
    }

    $colMap = [
        'makar_sankranti'     => ['sankranti_effects', 'sankranti_settings', 'kites', ['#EA580C', '#0284C7', '#FACC15'], 'makar-sankranti', 'Makar Sankranti'],
        'vasant_panchami'     => ['vasant_panchami_effects', 'vasant_panchami_settings', 'petals', ['#EAB308', '#FFFDF5', '#D97706'], 'vasant-panchami', 'Vasant Panchami'],
        'maha_shivratri'      => ['maha_shivratri_effects', 'maha_shivratri_settings', 'devotional', ['#0F172A', '#312E81', '#F59E0B'], 'maha-shivratri', 'Maha Shivratri'],
        'holi'                => ['holi_effects', 'holi_settings', 'colors', ['#EC4899', '#8B5CF6', '#FACC15'], 'holi', 'Holi'],
        'rath_yatra'          => ['rath_yatra_effects', 'rath_yatra_settings', 'chariot', ['#B91C1C', '#1D4ED8', '#FACC15'], 'rath-yatra', 'Rath Yatra'],
        'raksha_bandhan'      => ['raksha_bandhan_effects', 'raksha_bandhan_settings', 'rakhi', ['#B91C1C', '#EC4899', '#D97706'], 'raksha-bandhan', 'Raksha Bandhan'],
        'krishna_janmashtami' => ['janmashtami_effects', 'janmashtami_settings', 'janmashtami', ['#0E7490', '#1D4ED8', '#FACC15'], 'krishna-janmashtami', 'Krishna Janmashtami'],
        'ganesh_chaturthi'    => ['ganesh_chaturthi_effects', 'ganesh_chaturthi_settings', 'ganesha', ['#EA580C', '#B91C1C', '#FACC15'], 'ganesh-chaturthi', 'Ganesh Chaturthi'],
        'navratri'            => ['navratri_effects', 'navratri_settings', 'garba', ['#DB2777', '#6D28D9', '#FACC15'], 'navratri', 'Navratri'],
        'dussehra'            => ['dussehra_effects', 'dussehra_settings', 'dussehra', ['#EA580C', '#991B1B', '#FACC15'], 'dussehra', 'Dussehra (Vijayadashami)'],
        'diwali'              => ['diwali_effects', 'diwali_settings', 'diyas', ['#D97706', '#881337', '#FACC15'], 'diwali', 'Diwali'],
        'bhai_dooj'           => ['bhai_dooj_effects', 'bhai_dooj_settings', 'bhaidooj', ['#B91C1C', '#9F1239', '#FACC15'], 'bhai-dooj', 'Bhai Dooj'],
        'tulsi_vivah'         => ['tulsi_vivah_effects', 'tulsi_vivah_settings', 'tulsivivah', ['#15803D', '#B91C1C', '#FACC15'], 'tulsi-vivah', 'Tulsi Vivah'],
        'republic_day'        => ['republic_day_effects', 'republic_day_settings', 'republic', ['#FF9933', '#138808', '#000080'], 'republic-day', 'Republic Day'],
        'independence_day'    => ['independence_day_effects', 'independence_day_settings', 'independence', ['#FF9933', '#138808', '#000080'], 'independence-day', 'Independence Day'],
        'new_year'            => ['new_year_effects', 'new_year_settings', 'newyear', ['#D4AF37', '#49240F', '#F7E7CE'], 'new-year', 'New Year'],
    ];

    $loaded = [];
    foreach ($colMap as $pk => $meta) {
        $loaded[$pk] = array_merge(festival_defaults_for($pk), festival_decode_json($setting[$meta[0]] ?? null));
    }

    // Normalize special fields on Sankranti, Rakhi, New Year
    $loaded['makar_sankranti']['kite_mode'] = in_array($loaded['makar_sankranti']['kite_mode'] ?? '', ['static', 'subtle'], true) ? $loaded['makar_sankranti']['kite_mode'] : 'static';
    $loaded['makar_sankranti']['kite_movement'] = (bool) ($loaded['makar_sankranti']['kite_movement'] ?? false);
    $loaded['raksha_bandhan']['rakhi_display'] = in_array($loaded['raksha_bandhan']['rakhi_display'] ?? '', ['static', 'floating'], true) ? $loaded['raksha_bandhan']['rakhi_display'] : 'static';
    $loaded['raksha_bandhan']['flying_rakhi_animation'] = (bool) ($loaded['raksha_bandhan']['flying_rakhi_animation'] ?? false);
    $loaded['new_year']['countdown_target_iso'] = festival_resolve_new_year_countdown_target($loaded['new_year']);
    $loaded['new_year']['countdown_timezone'] = 'Asia/Kolkata';
    $loaded['new_year']['particle_intensity'] = $loaded['new_year']['particle_quantity'] ?? 'very_low';

    // Schedule resolution when manual_override is OFF
    $scheduleMatched = false;
    $autoPreset = null;

    if (empty($setting['manual_override'])) {
        $sched = db_one(
            'SELECT fs.*, f.id AS f_id, f.slug, f.name, f.preset_key, f.greeting_badge, f.greeting_message
             FROM festival_schedules fs
             INNER JOIN festivals f ON f.id = fs.festival_id
             WHERE fs.is_active = 1 AND f.is_active = 1 AND fs.start_date <= ? AND fs.end_date >= ?
             ORDER BY fs.priority DESC, CASE WHEN fs.festival_id = ? THEN 1 ELSE 0 END DESC, fs.updated_at DESC
             LIMIT 1',
            [$today, $today, $activeId]
        );
        if ($sched) {
            $activeFest = [
                'id'               => (int) $sched['f_id'],
                'slug'             => $sched['slug'],
                'name'             => $sched['name'],
                'preset_key'       => $sched['preset_key'],
                'greeting_badge'   => $sched['greeting_badge'],
                'greeting_message' => $sched['greeting_message'],
            ];
            $scheduleMatched = true;
        } elseif (festival_is_auto_window_active($loaded['republic_day'], 1, 26, $now)) {
            $autoPreset = 'republic_day';
            $activeFest = db_one("SELECT * FROM festivals WHERE preset_key = 'republic_day' LIMIT 1") ?? $activeFest;
        } elseif (festival_is_auto_window_active($loaded['independence_day'], 8, 15, $now)) {
            $autoPreset = 'independence_day';
            $activeFest = db_one("SELECT * FROM festivals WHERE preset_key = 'independence_day' LIMIT 1") ?? $activeFest;
        } elseif (festival_is_auto_window_active($loaded['new_year'], 1, 1, $now)) {
            $autoPreset = 'new_year';
            $activeFest = db_one("SELECT * FROM festivals WHERE preset_key = 'new_year' LIMIT 1") ?? $activeFest;
        } else {
            return $finalize([
                'enabled'        => false,
                'mode'           => 'outside_schedule',
                'config_version' => (int) $setting['config_version'],
                'preset_key'     => 'none',
                'timezone'       => 'Asia/Kolkata',
                'server_time'    => $now->format(DateTimeInterface::ATOM),
                'festival'       => null,
                'settings'       => festival_format_christmas_settings($setting, $xmasEffects),
            ]);
        }
    }

    if (!$autoPreset && !$scheduleMatched && (empty($setting['animations_enabled']) || !$activeFest || $activeFest['preset_key'] === 'none')) {
        return $finalize([
            'enabled'        => false,
            'mode'           => 'disabled',
            'config_version' => (int) $setting['config_version'],
            'preset_key'     => 'none',
            'timezone'       => 'Asia/Kolkata',
            'server_time'    => $now->format(DateTimeInterface::ATOM),
            'festival'       => null,
            'settings'       => festival_format_christmas_settings($setting, $xmasEffects),
        ]);
    }

    $preset = (string) ($activeFest['preset_key'] ?? 'christmas');
    if (isset($colMap[$preset])) {
        [$col, $settingsKey, $animType, $colors, $slug, $dispName] = $colMap[$preset];
        $cfg = $loaded[$preset];
        $isEnabled = $autoPreset === $preset ? true : (!array_key_exists('enabled', $cfg) || (bool) $cfg['enabled']);
        $badgeText = $cfg['message_badge'] ?? ($cfg['message_title'] ?? strtoupper('Happy ' . $dispName));
        if ($preset === 'makar_sankranti') {
            $badgeText = 'HAPPY MAKAR SANKRANTI';
            $msgSub = $cfg['footer_message'] ?? 'Fly High, Celebrate Joy – Happy Makar Sankranti!';
        } elseif ($preset === 'rath_yatra') {
            $badgeText = $cfg['message_mantra'] ?? 'जय जगन्नाथ!';
            $msgSub = $cfg['message_title'] ?? 'Happy Rath Yatra';
        } elseif ($preset === 'maha_shivratri') {
            $badgeText = $cfg['message_mantra'] ?? 'ॐ नमः शिवाय';
            $msgSub = $cfg['message_title'] ?? 'Happy Maha Shivratri';
        } else {
            $msgSub = $cfg['message_subtitle'] ?? '';
        }

        $res = [
            'enabled'        => $isEnabled,
            'mode'           => $autoPreset === $preset ? ($preset . '_auto') : ($isEnabled ? ($preset . '_live') : 'disabled'),
            'config_version' => (int) $setting['config_version'],
            'preset_key'     => $preset,
            'timezone'       => 'Asia/Kolkata',
            'server_time'    => $now->format(DateTimeInterface::ATOM),
            'server_time_ms' => (int) ($now->getTimestamp() * 1000),
            'festival'       => [
                'id'               => (int) ($activeFest['id'] ?? 0),
                'slug'             => $slug,
                'name'             => $dispName,
                'preset_key'       => $preset,
                'animation_type'   => $animType,
                'colors'           => ['primary' => $colors[0], 'secondary' => $colors[1], 'accent' => $colors[2]],
                'greeting_badge'   => $badgeText,
                'greeting_message' => $msgSub,
            ],
            'settings' => [
                'animations_enabled' => $isEnabled,
                'desktop_enabled'    => (bool) ($cfg['desktop_enabled'] ?? true),
                'mobile_enabled'     => (bool) ($cfg['mobile_enabled'] ?? true),
            ],
            $settingsKey => $cfg,
        ];
        return $finalize($res);
    }

    // Christmas default
    $xmasEnabled = $scheduleMatched || !empty($setting['animations_enabled']);
    return $finalize([
        'enabled'        => $xmasEnabled,
        'mode'           => $xmasEnabled ? 'christmas_live' : 'disabled',
        'config_version' => (int) $setting['config_version'],
        'preset_key'     => 'christmas',
        'timezone'       => 'Asia/Kolkata',
        'server_time'    => $now->format(DateTimeInterface::ATOM),
        'festival'       => [
            'id'               => (int) ($activeFest['id'] ?? 0),
            'slug'             => 'christmas',
            'name'             => 'Christmas',
            'preset_key'       => 'christmas',
            'animation_type'   => 'snowfall',
            'colors'           => ['primary' => '#B3262E', 'secondary' => '#174C36', 'accent' => '#D6A64F'],
            'greeting_badge'   => ($activeFest['greeting_badge'] ?? '') ?: 'MERRY CHRISTMAS',
            'greeting_message' => ($activeFest['greeting_message'] ?? '') ?: 'May Your Home Shine with Joy, Warmth & Happiness. Merry Christmas from JISA DECOR!',
        ],
        'settings' => array_merge(
            festival_format_christmas_settings($setting, $xmasEffects),
            $scheduleMatched ? ['animations_enabled' => true] : []
        ),
    ]);
}

function festival_get_manager_catalog(?array $setting = null): array
{
    $setting = $setting ?: festival_get_settings();
    $catalog = festival_catalog_definitions();
    $noneFest = festival_ensure_none_seeded();

    $festRows = db_all('SELECT * FROM festivals');
    $festBySlug = [];
    foreach ($festRows as $f) {
        $festBySlug[$f['slug']] = $f;
    }

    $schedRows = db_all('SELECT * FROM festival_schedules ORDER BY updated_at DESC');
    $schedByFestId = [];
    foreach ($schedRows as $s) {
        $fid = (int) $s['festival_id'];
        if (!isset($schedByFestId[$fid])) {
            $schedByFestId[$fid] = $s;
        }
    }

    $result = [];
    $result['none'] = [
        'preset_key'  => 'none',
        'festival_id' => (int) $noneFest['id'],
        'name'        => 'NONE',
        'icon'        => '🚫',
        'enabled'     => false,
        'start_date'  => '',
        'end_date'    => '',
        'elements'    => [],
        'badge'       => ['enabled' => false, 'display_name' => 'NONE', 'greeting_text' => '', 'theme' => 'auto', 'resolved_theme' => 'jisa_brand'],
    ];

    foreach ($catalog as $presetKey => $meta) {
        $slug = str_replace('_', '-', $presetKey);
        $fest = $festBySlug[$slug] ?? null;
        $fid = $fest ? (int) $fest['id'] : null;
        $sched = ($fid && isset($schedByFestId[$fid])) ? $schedByFestId[$fid] : null;
        $defaults = festival_defaults_for($presetKey);
        $raw = festival_decode_json($setting[$meta['column']] ?? null);
        $merged = array_merge($defaults, $raw);

        $elements = [];
        foreach ($meta['elements'] as $el) {
            $elements[] = [
                'key'     => $el['key'],
                'title'   => $el['title'],
                'desc'    => $el['desc'],
                'enabled' => !array_key_exists($el['key'], $merged) || (bool) $merged[$el['key']],
            ];
        }

        $item = [
            'preset_key'  => $presetKey,
            'festival_id' => $fid,
            'name'        => $meta['name'],
            'icon'        => $meta['icon'],
            'enabled'     => $sched ? (bool) $sched['is_active'] : ($presetKey === 'christmas' ? (bool) $setting['animations_enabled'] : (bool) ($merged['enabled'] ?? false)),
            'start_date'  => $sched && !empty($sched['start_date']) ? substr((string) $sched['start_date'], 0, 10) : $meta['default_start'],
            'end_date'    => $sched && !empty($sched['end_date']) ? substr((string) $sched['end_date'], 0, 10) : $meta['default_end'],
            'elements'    => $elements,
            'badge'       => festival_resolve_badge($presetKey, $raw, $meta['name']),
        ];

        if ($presetKey === 'new_year') {
            $nyFreq = (string) ($merged['fireworks_frequency'] ?? 'occasional');
            $item['extra'] = [
                'particle_quantity'   => in_array($merged['particle_quantity'] ?? '', ['very_low', 'low', 'medium'], true) ? $merged['particle_quantity'] : 'very_low',
                'fireworks_intensity' => in_array($merged['fireworks_intensity'] ?? '', ['very_low', 'low', 'medium'], true) ? $merged['fireworks_intensity'] : 'very_low',
                'fireworks_frequency' => in_array($nyFreq, ['occasional', 'normal'], true) ? $nyFreq : (in_array($nyFreq, ['low', 'medium'], true) ? 'normal' : 'occasional'),
                'side_decorations'    => !array_key_exists('side_decorations', $merged) || (bool) $merged['side_decorations'],
                'left_decorations'    => !array_key_exists('left_decorations', $merged) || (bool) $merged['left_decorations'],
                'right_decorations'   => !array_key_exists('right_decorations', $merged) || (bool) $merged['right_decorations'],
                'party_symbols'       => !array_key_exists('party_symbols', $merged) || (bool) $merged['party_symbols'],
                'mobile_decorations'  => ($merged['mobile_decorations'] ?? 'minimal') === 'off' ? 'off' : 'minimal',
                'speed'               => in_array($merged['speed'] ?? '', ['slow', 'medium'], true) ? $merged['speed'] : 'slow',
                'animation_opacity'   => max(0.15, min(1.0, (float) ($merged['animation_opacity'] ?? 0.45))),
                'message_position'    => in_array($merged['message_position'] ?? '', ['footer', 'hero', 'both'], true) ? $merged['message_position'] : 'footer',
                'message_title'       => (string) ($merged['message_title'] ?? 'HAPPY NEW YEAR 2027'),
                'message_subtitle'    => (string) ($merged['message_subtitle'] ?? 'Wishing You Happiness, Success & New Beginnings'),
                'message_gujarati'    => (string) ($merged['message_gujarati'] ?? 'નવા વર્ષની હાર્દિક શુભકામનાઓ!'),
                'show_gujarati'       => array_key_exists('show_gujarati', $merged) ? (bool) $merged['show_gujarati'] : true,
                'countdown_target'    => (string) ($merged['countdown_target'] ?? ''),
                'desktop_enabled'     => array_key_exists('desktop_enabled', $merged) ? (bool) $merged['desktop_enabled'] : true,
                'mobile_enabled'      => array_key_exists('mobile_enabled', $merged) ? (bool) $merged['mobile_enabled'] : true,
            ];
        } elseif ($presetKey === 'makar_sankranti') {
            $item['extra'] = [
                'kite_mode'             => in_array($merged['kite_mode'] ?? '', ['static', 'subtle'], true) ? $merged['kite_mode'] : 'static',
                'kite_movement'         => (bool) ($merged['kite_movement'] ?? false),
                'desktop_kite_quantity' => in_array($merged['desktop_kite_quantity'] ?? '', ['very_low', 'low', 'medium'], true) ? $merged['desktop_kite_quantity'] : 'low',
                'mobile_kite_quantity'  => in_array($merged['mobile_kite_quantity'] ?? '', ['very_low', 'low', 'medium'], true) ? $merged['mobile_kite_quantity'] : 'very_low',
                'desktop_enabled'       => array_key_exists('desktop_enabled', $merged) ? (bool) $merged['desktop_enabled'] : true,
                'mobile_enabled'        => array_key_exists('mobile_enabled', $merged) ? (bool) $merged['mobile_enabled'] : true,
            ];
        } elseif ($presetKey === 'raksha_bandhan') {
            $item['extra'] = [
                'rakhi_display'          => in_array($merged['rakhi_display'] ?? '', ['static', 'floating'], true) ? $merged['rakhi_display'] : 'static',
                'flying_rakhi_animation' => (bool) ($merged['flying_rakhi_animation'] ?? false),
                'rakhi_quantity'         => in_array($merged['rakhi_quantity'] ?? '', ['very_low', 'low', 'medium'], true) ? $merged['rakhi_quantity'] : 'low',
                'rakhi_size'             => in_array($merged['rakhi_size'] ?? '', ['small', 'medium', 'large'], true) ? $merged['rakhi_size'] : 'small',
                'rakhi_visibility'       => in_array($merged['rakhi_visibility'] ?? '', ['subtle', 'balanced'], true) ? $merged['rakhi_visibility'] : 'subtle',
                'desktop_enabled'        => array_key_exists('desktop_enabled', $merged) ? (bool) $merged['desktop_enabled'] : true,
                'mobile_enabled'         => array_key_exists('mobile_enabled', $merged) ? (bool) $merged['mobile_enabled'] : true,
            ];
        }

        $result[$presetKey] = $item;
    }

    return $result;
}

function festival_apply_global_controls_sql(array $globalControls, array &$cols, array &$vals): void
{
    if (isset($globalControls['particle_density']) && in_array($globalControls['particle_density'], ['very_low', 'low', 'medium'], true)) {
        $cols[] = 'particle_density = ?';
        $vals[] = $globalControls['particle_density'];
    }
    if (isset($globalControls['animation_intensity']) && in_array($globalControls['animation_intensity'], ['very_low', 'low', 'medium'], true)) {
        $cols[] = 'animation_intensity = ?';
        $vals[] = $globalControls['animation_intensity'];
    }
    if (isset($globalControls['animation_speed']) && in_array($globalControls['animation_speed'], ['slow', 'normal'], true)) {
        $cols[] = 'animation_speed = ?';
        $vals[] = $globalControls['animation_speed'];
    }
    if (array_key_exists('show_decorations', $globalControls)) {
        $cols[] = 'show_decorations = ?';
        $vals[] = !empty($globalControls['show_decorations']) ? 1 : 0;
    }
    if (isset($globalControls['decorative_motion']) && in_array($globalControls['decorative_motion'], ['static', 'animated'], true)) {
        $cols[] = 'decorative_motion = ?';
        $vals[] = $globalControls['decorative_motion'];
    }
    if (array_key_exists('allow_over_content', $globalControls)) {
        $allowOver = !empty($globalControls['allow_over_content']);
        $cols[] = 'allow_over_content = ?';
        $vals[] = $allowOver ? 1 : 0;
        $cols[] = 'content_protection = ?';
        $vals[] = (!$allowOver || !empty($globalControls['content_protection'])) ? 1 : 0;
    } elseif (array_key_exists('content_protection', $globalControls)) {
        $cols[] = 'content_protection = ?';
        $vals[] = !empty($globalControls['content_protection']) ? 1 : 0;
    }
    if (isset($globalControls['mobile_animation']) && in_array($globalControls['mobile_animation'], ['minimal', 'off'], true)) {
        $cols[] = 'mobile_animation_mode = ?';
        $vals[] = $globalControls['mobile_animation'];
        $cols[] = 'mobile_enabled = ?';
        $vals[] = ($globalControls['mobile_animation'] !== 'off') ? 1 : 0;
    }
    if (array_key_exists('reduce_motion_support', $globalControls)) {
        $cols[] = 'reduce_motion_support = ?';
        $vals[] = !empty($globalControls['reduce_motion_support']) ? 1 : 0;
    }
}

function festival_save_manager_config(
    string $presetKey,
    bool $enabled,
    string $startDate,
    string $endDate,
    array $elementStates,
    ?int $userId = null,
    array $extraOptions = [],
    array $badgeOptions = [],
    array $globalControls = []
): array {
    $setting = festival_get_settings();
    $now = db_now();
    $newVer = ((int) ($setting['config_version'] ?? 1)) + 1;

    if ($presetKey === 'none') {
        $noneFest = festival_ensure_none_seeded();
        $cols = ['active_festival_id = ?', 'manual_override = 1', 'animations_enabled = 0', 'config_version = ?', 'updated_by = ?', 'updated_at = ?'];
        $vals = [(int) $noneFest['id'], $newVer, $userId, $now];
        if (!empty($globalControls)) {
            festival_apply_global_controls_sql($globalControls, $cols, $vals);
        }
        $vals[] = (int) $setting['id'];
        db_exec('UPDATE festival_settings SET ' . implode(', ', $cols) . ' WHERE id = ?', $vals);
        $fresh = festival_get_settings();
        return [
            'catalog'         => festival_get_manager_catalog($fresh),
            'active'          => festival_resolve_active_payload(),
            'global_controls' => festival_get_global_controls($fresh),
            'saved_preset'    => 'none',
        ];
    }

    $catalog = festival_catalog_definitions();
    if (!isset($catalog[$presetKey])) {
        throw new InvalidArgumentException("Unsupported festival preset: {$presetKey}");
    }
    $meta = $catalog[$presetKey];
    $slug = str_replace('_', '-', $presetKey);
    $festival = db_one('SELECT * FROM festivals WHERE slug = ? OR preset_key = ? LIMIT 1', [$slug, $presetKey]);
    if (!$festival) {
        $fid = db_insert(
            'INSERT INTO festivals (slug, name, category, preset_key, icon, is_active, sort_order, created_at, updated_at) VALUES (?,?,?,?,?,1,10,?,?)',
            [$slug, $meta['name'], 'indian', $presetKey, $meta['icon'], $now, $now]
        );
        $festival = db_one('SELECT * FROM festivals WHERE id = ?', [$fid]);
    }
    $fid = (int) $festival['id'];
    $col = $meta['column'];

    $defaults = festival_defaults_for($presetKey);
    $existingCol = festival_decode_json($setting[$col] ?? null);
    $updatedCol = array_merge($defaults, $existingCol);

    foreach ($meta['elements'] as $el) {
        $k = $el['key'];
        if (array_key_exists($k, $elementStates)) {
            $updatedCol[$k] = (bool) $elementStates[$k];
        }
    }

    if ($presetKey === 'new_year' && !empty($extraOptions)) {
        foreach (['particle_quantity', 'fireworks_intensity'] as $k) {
            if (isset($extraOptions[$k]) && in_array($extraOptions[$k], ['very_low', 'low', 'medium'], true)) {
                $updatedCol[$k] = $extraOptions[$k];
                if ($k === 'particle_quantity') {
                    $updatedCol['particle_intensity'] = $extraOptions[$k];
                }
            }
        }
        if (isset($extraOptions['fireworks_frequency'])) {
            $updatedCol['fireworks_frequency'] = in_array($extraOptions['fireworks_frequency'], ['normal', 'low', 'medium'], true) ? 'normal' : 'occasional';
        }
        foreach (['side_decorations', 'left_decorations', 'right_decorations', 'party_symbols', 'show_gujarati', 'desktop_enabled', 'mobile_enabled'] as $bk) {
            if (array_key_exists($bk, $extraOptions)) {
                $updatedCol[$bk] = (bool) $extraOptions[$bk];
            }
        }
        if (isset($extraOptions['mobile_decorations']) && in_array($extraOptions['mobile_decorations'], ['minimal', 'off'], true)) {
            $updatedCol['mobile_decorations'] = $extraOptions['mobile_decorations'];
        }
        if (isset($extraOptions['speed']) && in_array($extraOptions['speed'], ['slow', 'medium'], true)) {
            $updatedCol['speed'] = $extraOptions['speed'];
        }
        if (isset($extraOptions['animation_opacity']) && is_numeric($extraOptions['animation_opacity'])) {
            $updatedCol['animation_opacity'] = max(0.15, min(1.0, round((float) $extraOptions['animation_opacity'], 2)));
        }
        if (isset($extraOptions['message_position']) && in_array($extraOptions['message_position'], ['footer', 'hero', 'both'], true)) {
            $updatedCol['message_position'] = $extraOptions['message_position'];
        }
        if (array_key_exists('message_title', $extraOptions)) {
            $updatedCol['message_title'] = trim((string) $extraOptions['message_title']) ?: 'HAPPY NEW YEAR!';
        }
        foreach (['message_subtitle', 'message_gujarati', 'countdown_target'] as $tk) {
            if (array_key_exists($tk, $extraOptions)) {
                $updatedCol[$tk] = trim((string) $extraOptions[$tk]);
            }
        }
    } elseif ($presetKey === 'makar_sankranti' && !empty($extraOptions)) {
        if (isset($extraOptions['kite_mode']) && in_array($extraOptions['kite_mode'], ['static', 'subtle'], true)) {
            $updatedCol['kite_mode'] = $extraOptions['kite_mode'];
        }
        foreach (['kite_movement', 'desktop_enabled', 'mobile_enabled'] as $bk) {
            if (array_key_exists($bk, $extraOptions)) {
                $updatedCol[$bk] = (bool) $extraOptions[$bk];
            }
        }
        foreach (['desktop_kite_quantity', 'mobile_kite_quantity'] as $qk) {
            if (isset($extraOptions[$qk]) && in_array($extraOptions[$qk], ['very_low', 'low', 'medium'], true)) {
                $updatedCol[$qk] = $extraOptions[$qk];
            }
        }
    } elseif ($presetKey === 'raksha_bandhan' && !empty($extraOptions)) {
        if (isset($extraOptions['rakhi_display']) && in_array($extraOptions['rakhi_display'], ['static', 'floating'], true)) {
            $updatedCol['rakhi_display'] = $extraOptions['rakhi_display'];
        }
        foreach (['flying_rakhi_animation', 'desktop_enabled', 'mobile_enabled'] as $bk) {
            if (array_key_exists($bk, $extraOptions)) {
                $updatedCol[$bk] = (bool) $extraOptions[$bk];
            }
        }
        if (isset($extraOptions['rakhi_quantity']) && in_array($extraOptions['rakhi_quantity'], ['very_low', 'low', 'medium'], true)) {
            $updatedCol['rakhi_quantity'] = $extraOptions['rakhi_quantity'];
        }
        if (isset($extraOptions['rakhi_size']) && in_array($extraOptions['rakhi_size'], ['small', 'medium', 'large'], true)) {
            $updatedCol['rakhi_size'] = $extraOptions['rakhi_size'];
        }
        if (isset($extraOptions['rakhi_visibility']) && in_array($extraOptions['rakhi_visibility'], ['subtle', 'balanced'], true)) {
            $updatedCol['rakhi_visibility'] = $extraOptions['rakhi_visibility'];
        }
    }

    if (array_key_exists('enabled', $defaults) || $presetKey !== 'christmas') {
        $updatedCol['enabled'] = $enabled;
    }

    if (!empty($badgeOptions)) {
        if (array_key_exists('enabled', $badgeOptions)) {
            $updatedCol['badge_enabled'] = (bool) $badgeOptions['enabled'];
        }
        if (!empty($badgeOptions['display_name'])) {
            $updatedCol['badge_display_name'] = trim((string) $badgeOptions['display_name']);
        }
        if (!empty($badgeOptions['greeting_text'])) {
            $gt = trim((string) $badgeOptions['greeting_text']);
            $updatedCol['badge_greeting'] = $gt;
            db_exec('UPDATE festivals SET greeting_badge = ?, updated_at = ? WHERE id = ?', [$gt, $now, $fid]);
        }
        if (array_key_exists('theme', $badgeOptions)) {
            $updatedCol['badge_theme'] = trim((string) $badgeOptions['theme']) ?: 'auto';
        }
    }

    $updatedCol['auto_activate'] = false;
    $updatedCol['manual_override'] = false;

    if ($enabled) {
        db_exec('UPDATE festival_schedules SET priority = 10 WHERE festival_id != ?', [$fid]);
    }
    $existingSched = db_one('SELECT id FROM festival_schedules WHERE festival_id = ? LIMIT 1', [$fid]);
    $prio = $enabled ? 100 : 10;
    if ($existingSched) {
        db_exec(
            'UPDATE festival_schedules SET start_date=?, end_date=?, auto_activate=1, auto_deactivate=1, is_active=?, priority=?, updated_at=? WHERE id=?',
            [$startDate, $endDate, $enabled ? 1 : 0, $prio, $now, $existingSched['id']]
        );
    } else {
        db_insert(
            'INSERT INTO festival_schedules (festival_id, start_date, end_date, auto_activate, auto_deactivate, is_active, priority, created_at, updated_at) VALUES (?,?,?,1,1,?,?,?,?)',
            [$fid, $startDate, $endDate, $enabled ? 1 : 0, $prio, $now, $now]
        );
    }

    $cols = [
        'active_festival_id = ?',
        'manual_override = 0',
        'animations_enabled = ?',
        "`{$col}` = ?",
        'config_version = ?',
        'updated_by = ?',
        'updated_at = ?',
    ];
    $vals = [
        $fid,
        $enabled ? 1 : 0,
        json_encode($updatedCol, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        $newVer,
        $userId,
        $now,
    ];
    if (!empty($globalControls)) {
        festival_apply_global_controls_sql($globalControls, $cols, $vals);
    }
    $vals[] = (int) $setting['id'];
    db_exec('UPDATE festival_settings SET ' . implode(', ', $cols) . ' WHERE id = ?', $vals);

    $fresh = festival_get_settings();
    return [
        'catalog'         => festival_get_manager_catalog($fresh),
        'active'          => festival_resolve_active_payload(),
        'global_controls' => festival_get_global_controls($fresh),
        'saved_preset'    => $presetKey,
    ];
}
