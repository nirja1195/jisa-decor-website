<?php

namespace App\Services;

use App\Models\Festival;
use App\Models\FestivalSchedule;
use App\Models\FestivalSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class FestivalService
{
    public const CACHE_ACTIVE_FESTIVAL = 'jisa_festival_active_payload';

    public static function defaultBadgeForPreset(string $presetKey, string $fallbackName = ''): array
    {
        $map = [
            'christmas' => ['display_name' => 'Christmas', 'greeting_text' => 'MERRY CHRISTMAS', 'theme' => 'christmas'],
            'new_year' => ['display_name' => 'New Year', 'greeting_text' => 'HAPPY NEW YEAR 2027', 'theme' => 'new_year'],
            'diwali' => ['display_name' => 'Diwali', 'greeting_text' => 'HAPPY DIWALI', 'theme' => 'diwali'],
            'raksha_bandhan' => ['display_name' => 'Raksha Bandhan', 'greeting_text' => 'HAPPY RAKSHABANDHAN', 'theme' => 'raksha_bandhan'],
            'makar_sankranti' => ['display_name' => 'Makar Sankranti', 'greeting_text' => 'HAPPY MAKAR SANKRANTI', 'theme' => 'makar_sankranti'],
            'holi' => ['display_name' => 'Holi', 'greeting_text' => 'HAPPY HOLI', 'theme' => 'holi'],
            'independence_day' => ['display_name' => 'Independence Day', 'greeting_text' => 'HAPPY INDEPENDENCE DAY', 'theme' => 'tricolour'],
            'republic_day' => ['display_name' => 'Republic Day', 'greeting_text' => 'HAPPY REPUBLIC DAY', 'theme' => 'tricolour'],
            'krishna_janmashtami' => ['display_name' => 'Janmashtami', 'greeting_text' => 'HAPPY JANMASHTAMI', 'theme' => 'janmashtami'],
            'navratri' => ['display_name' => 'Navratri', 'greeting_text' => 'HAPPY NAVRATRI', 'theme' => 'navratri'],
            'ganesh_chaturthi' => ['display_name' => 'Ganesh Chaturthi', 'greeting_text' => 'HAPPY GANESH CHATURTHI', 'theme' => 'ganesh'],
            'dussehra' => ['display_name' => 'Dussehra', 'greeting_text' => 'HAPPY DUSSEHRA', 'theme' => 'dussehra'],
            'vasant_panchami' => ['display_name' => 'Vasant Panchami', 'greeting_text' => 'HAPPY VASANT PANCHAMI', 'theme' => 'vasant'],
            'maha_shivratri' => ['display_name' => 'Maha Shivratri', 'greeting_text' => 'HAPPY MAHA SHIVRATRI', 'theme' => 'shivratri'],
            'rath_yatra' => ['display_name' => 'Rath Yatra', 'greeting_text' => 'HAPPY RATH YATRA', 'theme' => 'rathyatra'],
            'bhai_dooj' => ['display_name' => 'Bhai Dooj', 'greeting_text' => 'HAPPY BHAI DOOJ', 'theme' => 'bhaidooj'],
            'tulsi_vivah' => ['display_name' => 'Tulsi Vivah', 'greeting_text' => 'HAPPY TULSI VIVAH', 'theme' => 'tulsivivah'],
            'uttarayan' => ['display_name' => 'Uttarayan', 'greeting_text' => 'HAPPY UTTARAYAN', 'theme' => 'makar_sankranti'],
            'rakhi_purnima' => ['display_name' => 'Rakhi Purnima', 'greeting_text' => 'HAPPY RAKHI', 'theme' => 'raksha_bandhan'],
        ];

        if (isset($map[$presetKey])) {
            return [
                'enabled' => true,
                'display_name' => $map[$presetKey]['display_name'],
                'greeting_text' => $map[$presetKey]['greeting_text'],
                'theme' => $map[$presetKey]['theme'],
            ];
        }

        $cleanName = trim($fallbackName) ?: ucwords(str_replace(['_', '-'], ' ', $presetKey));
        return [
            'enabled' => true,
            'display_name' => $cleanName,
            'greeting_text' => 'HAPPY ' . strtoupper($cleanName),
            'theme' => 'jisa_brand',
        ];
    }

    public static function resolveBadgeForPreset(string $presetKey, array $stored = [], string $fallbackName = ''): array
    {
        $def = self::defaultBadgeForPreset($presetKey, $fallbackName);
        $validThemes = [
            'christmas', 'diwali', 'new_year', 'holi', 'raksha_bandhan',
            'makar_sankranti', 'navratri', 'janmashtami', 'tricolour',
            'ganesh', 'dussehra', 'vasant', 'shivratri', 'rathyatra',
            'bhaidooj', 'tulsivivah', 'jisa_brand',
        ];
        $chosenTheme = (string) ($stored['badge_theme'] ?? 'auto');
        $resolvedTheme = ($chosenTheme === 'auto' || !in_array($chosenTheme, $validThemes, true))
            ? $def['theme']
            : $chosenTheme;

        return [
            'enabled' => array_key_exists('badge_enabled', $stored) ? (bool) $stored['badge_enabled'] : true,
            'display_name' => trim((string) ($stored['badge_display_name'] ?? '')) ?: $def['display_name'],
            'greeting_text' => trim((string) ($stored['badge_greeting'] ?? '')) ?: $def['greeting_text'],
            'theme' => $chosenTheme === 'auto' ? 'auto' : $resolvedTheme,
            'resolved_theme' => $resolvedTheme,
        ];
    }

    public static function defaultChristmasEffects(): array
    {
        return [
            'snowfall' => true,
            'santa' => true,
            'tree' => true,
            'lights' => true,
            'floating_snowflakes' => true,
            'golden_stars' => true,
            'gift_boxes' => true,
            'wreath' => true,
            'sparkles' => true,
            'decorative_elements' => true,
            'santa_speed' => 'medium',
            'lights_speed' => 'medium',
            'sparkle_intensity' => 'medium',
        ];
    }

    public static function defaultSankrantiSettings(): array
    {
        return [
            'enabled' => true,
            'flying_kites' => true,
            'rotating_firki' => true,
            'kite_strings' => true,
            'floating_clouds' => true,
            'flying_birds' => true,
            'festival_decorations' => true,
            'rooftop_boy' => true,
            'footer_decoration' => true,
            'sunlight_sky' => true,
            'kite_mode' => 'static',
            'kite_movement' => false,
            'desktop_kite_quantity' => 'low',
            'mobile_kite_quantity' => 'very_low',
            'speed' => 'slow',
            'kite_count' => 4,
            'movement_intensity' => 'low',
            'firki_speed' => 'slow',
            'animation_size' => 'medium',
            'desktop_enabled' => true,
            'mobile_enabled' => true,
            'show_footer_message' => true,
            'footer_message' => 'Fly High, Celebrate Joy – Happy Makar Sankranti!',
        ];
    }

    public static function defaultVasantPanchamiSettings(): array
    {
        return [
            'enabled' => true,
            'falling_petals' => true,
            'golden_particles' => true,
            'butterflies' => true,
            'footer_animation' => true,
            'footer_decoration' => true,
            'show_message' => true,
            'message_title' => 'Happy Vasant Panchami',
            'message_subtitle' => 'Celebrating Knowledge, Wisdom & New Beginnings',
            'message_position' => 'footer',
            'speed' => 'medium',
            'petal_density' => 'medium',
            'intensity' => 'medium',
            'desktop_enabled' => true,
            'mobile_enabled' => true,
        ];
    }

    public static function defaultMahaShivratriSettings(): array
    {
        return [
            'enabled' => true,
            'lord_shiva' => true,
            'falling_petals' => true,
            'golden_particles' => true,
            'divine_aura' => true,
            'mountain_bg' => true,
            'flowing_river' => true,
            'trishul_deco' => true,
            'footer_animation' => true,
            'show_message' => true,
            'message_mantra' => 'ॐ नमः शिवाय',
            'message_title' => 'Happy Maha Shivratri',
            'message_subtitle' => 'May Lord Shiva Bless You With Peace, Strength & Prosperity',
            'message_position' => 'footer',
            'speed' => 'medium',
            'particle_density' => 'medium',
            'intensity' => 'medium',
            'desktop_enabled' => true,
            'mobile_enabled' => true,
        ];
    }

    public static function defaultHoliSettings(): array
    {
        return [
            'enabled' => true,
            'gulal_particles' => true,
            'powder_clouds' => true,
            'color_splash' => true,
            'confetti' => true,
            'water_balloons' => true,
            'pichkari_deco' => true,
            'flower_petals' => true,
            'footer_animation' => true,
            'footer_decoration' => true,
            'show_message' => true,
            'show_hindi' => true,
            'message_title' => 'Happy Holi!',
            'message_subtitle' => 'Celebrate the Festival of Colors, Happiness & Togetherness',
            'message_hindi' => 'बुरा ना मानो, होली है!',
            'message_position' => 'footer',
            'speed' => 'medium',
            'particle_density' => 'medium',
            'color_intensity' => 'medium',
            'cloud_size' => 'medium',
            'splash_frequency' => 'medium',
            'desktop_enabled' => true,
            'mobile_enabled' => true,
        ];
    }

    public static function defaultRathYatraSettings(): array
    {
        return [
            'enabled' => true,
            'moving_rath' => true,
            'wheel_rotation' => true,
            'lord_jagannath' => true,
            'flower_petals' => true,
            'waving_flags' => true,
            'golden_particles' => true,
            'divine_light' => true,
            'footer_animation' => true,
            'show_message' => true,
            'message_mantra' => 'जय जगन्नाथ!',
            'message_title' => 'Happy Rath Yatra',
            'message_subtitle' => 'May Lord Jagannath Bless Everyone With Happiness, Peace & Prosperity',
            'message_position' => 'footer',
            'speed' => 'medium',
            'petal_density' => 'medium',
            'particle_intensity' => 'medium',
            'rath_speed' => 'medium',
            'desktop_enabled' => true,
            'mobile_enabled' => true,
        ];
    }

    public static function defaultRakshaBandhanSettings(): array
    {
        return [
            'enabled' => true,
            'floating_rakhi' => true,
            'rakhi_display' => 'static',
            'flying_rakhi_animation' => false,
            'rakhi_quantity' => 'low',
            'rakhi_size' => 'small',
            'rakhi_visibility' => 'subtle',
            'rakhi_rotation' => false,
            'golden_particles' => true,
            'flower_petals' => true,
            'gift_boxes' => false,
            'decorative_ribbons' => false,
            'glowing_hearts' => false,
            'brother_sister_scene' => true,
            'puja_thali' => true,
            'footer_animation' => true,
            'show_message' => true,
            'show_hindi' => true,
            'message_title' => 'Happy Raksha Bandhan!',
            'message_subtitle' => 'Celebrating the Beautiful Bond of Love, Care & Protection',
            'message_hindi' => 'रिश्तों की मिठास और प्यार का त्योहार',
            'message_position' => 'footer',
            'speed' => 'slow',
            'particle_density' => 'low',
            'rakhi_rotation_speed' => 'slow',
            'petal_density' => 'low',
            'desktop_enabled' => true,
            'mobile_enabled' => true,
        ];
    }

    public static function defaultJanmashtamiSettings(): array
    {
        return [
            'enabled' => true,
            'bal_krishna_visual' => true,
            'peacock_feathers' => true,
            'flute_animation' => true,
            'butter_pot' => true,
            'floating_butter' => true,
            'flower_petals' => true,
            'golden_particles' => true,
            'divine_blue_aura' => true,
            'footer_animation' => true,
            'show_message' => true,
            'show_hindi' => true,
            'message_badge' => 'जय श्री कृष्ण!',
            'message_title' => 'Happy Krishna Janmashtami',
            'message_subtitle' => 'May Lord Krishna Fill Your Life With Love, Happiness & Prosperity',
            'message_hindi' => 'हाथी घोड़ा पालकी, जय कन्हैया लाल की!',
            'message_position' => 'footer',
            'speed' => 'medium',
            'feather_density' => 'medium',
            'petal_density' => 'medium',
            'particle_intensity' => 'medium',
            'bal_krishna_size' => 'medium',
            'desktop_enabled' => true,
            'mobile_enabled' => true,
        ];
    }

    public static function defaultGaneshChaturthiSettings(): array
    {
        return [
            'enabled' => true,
            'lord_ganesha_visual' => true,
            'flower_petals' => true,
            'marigold_decorations' => true,
            'golden_particles' => true,
            'divine_light' => true,
            'diya_animation' => true,
            'rangoli_decoration' => true,
            'modak_decoration' => true,
            'mushak_decoration' => true,
            'footer_animation' => true,
            'show_message' => true,
            'message_badge' => 'गणपति बाप्पा मोरया!',
            'message_title' => 'Happy Ganesh Chaturthi',
            'message_subtitle' => 'May Lord Ganesha Bless Your Life With Happiness, Wisdom & Prosperity',
            'message_position' => 'footer',
            'speed' => 'medium',
            'petal_density' => 'medium',
            'particle_intensity' => 'medium',
            'lord_ganesha_size' => 'medium',
            'desktop_enabled' => true,
            'mobile_enabled' => true,
        ];
    }

    public static function defaultNavratriSettings(): array
    {
        return [
            'enabled' => true,
            'garba_dancers' => true,
            'dandiya_animation' => true,
            'mataji_visual' => true,
            'festive_lights' => true,
            'flower_petals' => true,
            'golden_particles' => true,
            'decorative_diyas' => true,
            'traditional_patterns' => true,
            'footer_animation' => true,
            'show_message' => true,
            'show_gujarati' => true,
            'message_badge' => 'જય માતાજી!',
            'message_title' => 'Happy Navratri',
            'message_subtitle' => 'Celebrate the Colors of Tradition, Devotion & Garba',
            'message_gujarati' => 'નવ દિવસ ભક્તિ, શક્તિ અને ગરબાના રંગોનો ઉત્સવ!',
            'message_position' => 'footer',
            'speed' => 'medium',
            'dancer_count' => 6,
            'movement_intensity' => 'medium',
            'dandiya_speed' => 'medium',
            'particle_density' => 'medium',
            'light_intensity' => 'medium',
            'desktop_enabled' => true,
            'mobile_enabled' => true,
        ];
    }

    public static function defaultDussehraSettings(): array
    {
        return [
            'enabled' => true,
            'ravan_effigy' => true,
            'ten_head_visual' => true,
            'ravan_dahan' => true,
            'golden_sparks' => true,
            'fireworks' => true,
            'flower_petals' => true,
            'saffron_flags' => true,
            'diya_decorations' => true,
            'golden_particles' => true,
            'footer_animation' => true,
            'show_message' => true,
            'show_gujarati' => true,
            'message_badge' => 'जय श्री राम!',
            'message_title' => 'Happy Dussehra',
            'message_subtitle' => 'Celebrating the Victory of Good Over Evil',
            'message_gujarati' => 'અસત્ય પર સત્યનો અને અધર્મ પર ધર્મનો વિજય!',
            'message_position' => 'footer',
            'speed' => 'medium',
            'particle_density' => 'medium',
            'fire_intensity' => 'medium',
            'fireworks_frequency' => 'medium',
            'ravan_size' => 'medium',
            'animation_duration' => 14,
            'play_mode' => 'loop',
            'desktop_enabled' => true,
            'mobile_enabled' => true,
        ];
    }

    public static function defaultDiwaliSettings(): array
    {
        return [
            'enabled' => true,
            'floating_diyas' => true,
            'diya_flame' => true,
            'fireworks' => true,
            'golden_particles' => true,
            'flower_petals' => true,
            'rangoli_animation' => true,
            'decorative_lanterns' => true,
            'fairy_lights' => true,
            'toran_decorations' => true,
            'footer_animation' => true,
            'show_message' => true,
            'show_gujarati' => true,
            'message_badge' => 'शुभ दीपावली!',
            'message_title' => 'Happy Diwali',
            'message_subtitle' => 'May the Festival of Lights Bring Happiness, Prosperity & New Beginnings',
            'message_gujarati' => 'દીપાવલીના પાવન પર્વની હાર્દિક શુભકામનાઓ!',
            'message_position' => 'footer',
            'speed' => 'medium',
            'diya_quantity' => 'medium',
            'fireworks_frequency' => 'medium',
            'particle_density' => 'medium',
            'light_intensity' => 'medium',
            'rangoli_size' => 'medium',
            'desktop_enabled' => true,
            'mobile_enabled' => true,
        ];
    }

    public static function defaultBhaiDoojSettings(): array
    {
        return [
            'enabled' => true,
            'brother_sister_scene' => true,
            'tilak_ceremony' => true,
            'puja_thali' => true,
            'diya_animation' => true,
            'flower_petals' => true,
            'golden_particles' => true,
            'gift_boxes' => true,
            'decorative_hearts' => true,
            'footer_animation' => true,
            'show_message' => true,
            'show_hindi' => true,
            'show_gujarati' => true,
            'message_title' => 'Happy Bhai Dooj!',
            'message_subtitle' => 'Celebrating the Beautiful Bond of Love Between Brothers & Sisters',
            'message_hindi' => 'भाई-बहन के प्रेम और विश्वास का पावन त्योहार',
            'message_gujarati' => 'ભાઈ-બહેનના પ્રેમ અને લાગણીના પવિત્ર પર્વની શુભકામનાઓ!',
            'message_position' => 'footer',
            'speed' => 'medium',
            'petal_density' => 'medium',
            'particle_intensity' => 'medium',
            'puja_thali_size' => 'medium',
            'human_scene_size' => 'medium',
            'desktop_enabled' => true,
            'mobile_enabled' => true,
        ];
    }

    public static function defaultTulsiVivahSettings(): array
    {
        return [
            'enabled' => true,
            'tulsi_plant' => true,
            'tulsi_leaves' => true,
            'shaligram_decoration' => true,
            'wedding_mandap' => true,
            'flower_garlands' => true,
            'flower_petals' => true,
            'diya_animation' => true,
            'golden_particles' => true,
            'rangoli_decoration' => true,
            'footer_animation' => true,
            'show_message' => true,
            'show_gujarati' => true,
            'message_badge' => 'शुभ तुलसी विवाह!',
            'message_title' => 'Happy Tulsi Vivah',
            'message_subtitle' => 'Celebrating the Sacred Union of Tulsi Mata & Lord Vishnu',
            'message_gujarati' => 'તુલસી વિવાહના પાવન પર્વની હાર્દિક શુભકામનાઓ!',
            'message_position' => 'footer',
            'speed' => 'medium',
            'petal_density' => 'medium',
            'particle_intensity' => 'medium',
            'tulsi_size' => 'medium',
            'mandap_intensity' => 'medium',
            'desktop_enabled' => true,
            'mobile_enabled' => true,
        ];
    }

    public static function defaultRepublicDaySettings(): array
    {
        return [
            'enabled' => true,
            'waving_flag' => true,
            'ashoka_chakra' => true,
            'tricolor_particles' => true,
            'tricolor_ribbons' => true,
            'flower_petals' => true,
            'patriotic_background' => true,
            'footer_animation' => true,
            'show_message' => true,
            'show_hindi' => true,
            'show_gujarati' => true,
            'message_title' => 'Happy Republic Day',
            'message_subtitle' => 'Celebrating Our Constitution, Unity & Freedom',
            'message_hindi' => 'गणतंत्र दिवस की हार्दिक शुभकामनाएं!',
            'message_gujarati' => 'પ્રજાસત્તાક દિવસની હાર્દિક શુભકામનાઓ!',
            'message_position' => 'footer',
            'speed' => 'medium',
            'particle_density' => 'medium',
            'flag_intensity' => 'medium',
            'ribbon_speed' => 'medium',
            'background_size' => 'medium',
            'desktop_enabled' => true,
            'mobile_enabled' => true,
            'auto_activate' => false,
            'auto_start' => '',
            'auto_end' => '',
            'manual_override' => false,
        ];
    }

    public static function defaultIndependenceDaySettings(): array
    {
        return [
            'enabled' => true,
            'waving_flag' => true,
            'floating_balloons' => true,
            'ashoka_chakra' => true,
            'flying_birds' => true,
            'tricolor_ribbons' => true,
            'tricolor_confetti' => true,
            'patriotic_background' => true,
            'footer_animation' => true,
            'show_message' => true,
            'show_hindi' => true,
            'show_gujarati' => true,
            'message_title' => 'Happy Independence Day',
            'message_subtitle' => 'Celebrating Freedom, Unity & Pride',
            'message_hindi' => 'स्वतंत्रता दिवस की हार्दिक शुभकामनाएं!',
            'message_gujarati' => 'સ્વાતંત્ર્ય દિવસની હાર્દિક શુભકામનાઓ!',
            'message_position' => 'footer',
            'speed' => 'medium',
            'particle_density' => 'medium',
            'flag_intensity' => 'medium',
            'balloon_quantity' => 'medium',
            'ribbon_speed' => 'medium',
            'background_size' => 'medium',
            'desktop_enabled' => true,
            'mobile_enabled' => true,
            'auto_activate' => false,
            'auto_start' => '',
            'auto_end' => '',
            'manual_override' => false,
        ];
    }

    public static function defaultNewYearSettings(): array
    {
        return [
            'enabled' => true,
            'countdown_enabled' => true,
            'fireworks' => true,
            'golden_fireworks' => true,
            'silver_fireworks' => false,
            'floating_balloons' => false,
            'confetti' => true,
            'golden_particles' => true,
            'sparkling_stars' => true,
            'decorative_ribbons' => false,
            'side_decorations' => true,
            'left_decorations' => true,
            'right_decorations' => true,
            'party_symbols' => true,
            'footer_animation' => true,
            'show_message' => true,
            'show_gujarati' => true,
            'message_title' => 'HAPPY NEW YEAR 2027',
            'badge_greeting' => 'HAPPY NEW YEAR 2027',
            'message_subtitle' => 'Wishing You Happiness, Success & New Beginnings',
            'message_gujarati' => 'નવા વર્ષની હાર્દિક શુભકામનાઓ!',
            'message_position' => 'footer',
            'text_color' => '#D4AF37',
            'speed' => 'slow',
            'fireworks_intensity' => 'very_low',
            'fireworks_frequency' => 'occasional',
            'confetti_density' => 'very_low',
            'balloon_quantity' => 'low',
            'particle_quantity' => 'very_low',
            'particle_intensity' => 'very_low',
            'animation_opacity' => 0.45,
            'countdown_target' => '',
            'countdown_timezone' => 'Asia/Kolkata',
            'desktop_enabled' => true,
            'mobile_enabled' => true,
            'mobile_decorations' => 'minimal',
            'auto_activate' => false,
            'auto_start' => '',
            'auto_end' => '',
            'manual_override' => false,
        ];
    }

    public static function ensureChristmasSeeded(): Festival
    {
        return Festival::firstOrCreate(
            ['slug' => 'christmas'],
            [
                'name' => 'Christmas',
                'category' => 'religious',
                'preset_key' => 'christmas',
                'animation_type' => 'snowfall',
                'theme_primary_color' => '#B3262E',
                'theme_secondary_color' => '#174C36',
                'theme_accent_color' => '#D6A64F',
                'default_speed' => 'medium',
                'default_intensity' => 'medium',
                'greeting_badge' => 'MERRY CHRISTMAS',
                'greeting_message' => 'May Your Home Shine with Joy, Warmth & Happiness. Merry Christmas from JISA DECOR!',
                'description' => 'Luxury Christmas snowfall, Santa sleigh, Christmas tree, glowing lights, golden stars, wreaths & gifts.',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 1,
            ]
        );
    }

    public static function ensureSankrantiSeeded(): Festival
    {
        return Festival::updateOrCreate(
            ['slug' => 'makar-sankranti'],
            [
                'name' => 'Makar Sankranti',
                'category' => 'indian',
                'preset_key' => 'makar_sankranti',
                'animation_type' => 'kites',
                'theme_primary_color' => '#EA580C',
                'theme_secondary_color' => '#0284C7',
                'theme_accent_color' => '#FACC15',
                'default_speed' => 'medium',
                'default_intensity' => 'medium',
                'greeting_badge' => 'HAPPY MAKAR SANKRANTI',
                'greeting_message' => 'Fly High, Celebrate Joy – Happy Makar Sankranti!',
                'description' => 'Flying colorful Indian Patang kites, rotating Firki kite reels, sunlit clouds & animated rooftop boy flying kite footer.',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 2,
            ]
        );
    }

    public static function ensureVasantPanchamiSeeded(): Festival
    {
        return Festival::updateOrCreate(
            ['slug' => 'vasant-panchami'],
            [
                'name' => 'Vasant Panchami',
                'category' => 'indian',
                'preset_key' => 'vasant_panchami',
                'animation_type' => 'petals',
                'theme_primary_color' => '#EAB308',
                'theme_secondary_color' => '#FFFDF5',
                'theme_accent_color' => '#D97706',
                'default_speed' => 'medium',
                'default_intensity' => 'medium',
                'greeting_badge' => 'HAPPY VASANT PANCHAMI',
                'greeting_message' => 'Happy Vasant Panchami — Celebrating Knowledge, Wisdom & New Beginnings',
                'description' => 'Floating yellow marigold petals, golden sparkles, delicate butterflies & Saraswati Puja veena-lotus-book footer celebration.',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 3,
            ]
        );
    }

    public static function ensureMahaShivratriSeeded(): Festival
    {
        return Festival::updateOrCreate(
            ['slug' => 'maha-shivratri'],
            [
                'name' => 'Maha Shivratri',
                'category' => 'indian',
                'preset_key' => 'maha_shivratri',
                'animation_type' => 'devotional',
                'theme_primary_color' => '#0F172A',
                'theme_secondary_color' => '#312E81',
                'theme_accent_color' => '#F59E0B',
                'default_speed' => 'medium',
                'default_intensity' => 'medium',
                'greeting_badge' => 'ॐ नमः शिवाय • HAPPY MAHA SHIVRATRI',
                'greeting_message' => 'May Lord Shiva Bless You With Peace, Strength & Prosperity',
                'description' => 'Deep midnight-blue Himalayan meditation visual, calm Lord Shiva & Trishul, gentle river glow, golden aura & floating petals.',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 4,
            ]
        );
    }

    public static function ensureHoliSeeded(): Festival
    {
        return Festival::updateOrCreate(
            ['slug' => 'holi'],
            [
                'name' => 'Holi',
                'category' => 'indian',
                'preset_key' => 'holi',
                'animation_type' => 'colors',
                'theme_primary_color' => '#EC4899',
                'theme_secondary_color' => '#8B5CF6',
                'theme_accent_color' => '#FACC15',
                'default_speed' => 'medium',
                'default_intensity' => 'medium',
                'greeting_badge' => 'HAPPY HOLI!',
                'greeting_message' => 'Celebrate the Festival of Colors, Happiness & Togetherness',
                'description' => 'Vibrant gulal clouds, soft color splashes, floating bubbles & confetti, Pichkari, water balloons & rainbow glow.',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 5,
            ]
        );
    }

    public static function ensureRathYatraSeeded(): Festival
    {
        return Festival::updateOrCreate(
            ['slug' => 'rath-yatra'],
            [
                'name' => 'Rath Yatra',
                'category' => 'indian',
                'preset_key' => 'rath_yatra',
                'animation_type' => 'chariot',
                'theme_primary_color' => '#B91C1C',
                'theme_secondary_color' => '#1D4ED8',
                'theme_accent_color' => '#FACC15',
                'default_speed' => 'medium',
                'default_intensity' => 'medium',
                'greeting_badge' => 'जय जगन्नाथ! • HAPPY RATH YATRA',
                'greeting_message' => 'May Lord Jagannath Bless Everyone With Happiness, Peace & Prosperity',
                'description' => 'Sacred Puri Jagannath moving wooden Rath with rotating wheels, waving flags, garlands & golden devotional lights.',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 6,
            ]
        );
    }

    public static function ensureRakshaBandhanSeeded(): Festival
    {
        return Festival::updateOrCreate(
            ['slug' => 'raksha-bandhan'],
            [
                'name' => 'Raksha Bandhan',
                'category' => 'indian',
                'preset_key' => 'raksha_bandhan',
                'animation_type' => 'rakhi',
                'theme_primary_color' => '#B91C1C',
                'theme_secondary_color' => '#EC4899',
                'theme_accent_color' => '#D97706',
                'default_speed' => 'medium',
                'default_intensity' => 'medium',
                'greeting_badge' => 'HAPPY RAKSHA BANDHAN!',
                'greeting_message' => 'Celebrating the Beautiful Bond of Love, Care & Protection',
                'description' => 'Ornate red-gold Rakhis, rose petals, festive gifts & ribbons, puja thali & candid brother-sister celebration footer.',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 7,
            ]
        );
    }

    public static function ensureJanmashtamiSeeded(): Festival
    {
        return Festival::updateOrCreate(
            ['slug' => 'krishna-janmashtami'],
            [
                'name' => 'Krishna Janmashtami',
                'category' => 'indian',
                'preset_key' => 'krishna_janmashtami',
                'animation_type' => 'janmashtami',
                'theme_primary_color' => '#0E7490',
                'theme_secondary_color' => '#1D4ED8',
                'theme_accent_color' => '#FACC15',
                'default_speed' => 'medium',
                'default_intensity' => 'medium',
                'greeting_badge' => 'जय श्री कृष्ण!',
                'greeting_message' => 'May Lord Krishna Fill Your Life With Love, Happiness & Prosperity',
                'description' => 'Bal Krishna devotional painting, peacock feathers, glowing bansuri flute, hanging Makhan Matki, petals & blue-gold divine aura.',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 8,
            ]
        );
    }

    public static function ensureGaneshChaturthiSeeded(): Festival
    {
        return Festival::updateOrCreate(
            ['slug' => 'ganesh-chaturthi'],
            [
                'name' => 'Ganesh Chaturthi',
                'category' => 'indian',
                'preset_key' => 'ganesh_chaturthi',
                'animation_type' => 'ganesha',
                'theme_primary_color' => '#EA580C',
                'theme_secondary_color' => '#B91C1C',
                'theme_accent_color' => '#FACC15',
                'default_speed' => 'medium',
                'default_intensity' => 'medium',
                'greeting_badge' => 'गणपति बाप्पा मोरया!',
                'greeting_message' => 'May Lord Ganesha Bless Your Life With Happiness, Wisdom & Prosperity',
                'description' => 'Lord Ganesha seated on lotus throne in marigold mandap with Mushak, modak, rangoli, brass diyas & saffron-gold divine rays.',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 9,
            ]
        );
    }

    public static function ensureNavratriSeeded(): Festival
    {
        return Festival::updateOrCreate(
            ['slug' => 'navratri'],
            [
                'name' => 'Navratri',
                'category' => 'indian',
                'preset_key' => 'navratri',
                'animation_type' => 'garba',
                'theme_primary_color' => '#DB2777',
                'theme_secondary_color' => '#6D28D9',
                'theme_accent_color' => '#FACC15',
                'default_speed' => 'medium',
                'default_intensity' => 'medium',
                'greeting_badge' => 'જય માતાજી!',
                'greeting_message' => 'Celebrate the Colors of Tradition, Devotion & Garba',
                'description' => 'Gujarati Garba celebration, animated Dandiya Raas sticks, Mataji devotional shrine, Bandhani lanterns, diyas & glowing lights.',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 10,
            ]
        );
    }

    public static function ensureDussehraSeeded(): Festival
    {
        return Festival::updateOrCreate(
            ['slug' => 'dussehra'],
            [
                'name' => 'Dussehra (Vijayadashami)',
                'category' => 'indian',
                'preset_key' => 'dussehra',
                'animation_type' => 'dussehra',
                'theme_primary_color' => '#EA580C',
                'theme_secondary_color' => '#991B1B',
                'theme_accent_color' => '#FACC15',
                'default_speed' => 'medium',
                'default_intensity' => 'medium',
                'greeting_badge' => 'जय श्री राम!',
                'greeting_message' => 'Celebrating the Victory of Good Over Evil',
                'description' => 'Ten-headed Ravan effigy, Shri Ram ceremonial Dhanush motif, stylized Ravan Dahan, golden sparks, fireworks & marigold sunset.',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 11,
            ]
        );
    }

    public static function ensureDiwaliSeeded(): Festival
    {
        return Festival::updateOrCreate(
            ['slug' => 'diwali'],
            [
                'name' => 'Diwali',
                'category' => 'indian',
                'preset_key' => 'diwali',
                'animation_type' => 'diyas',
                'theme_primary_color' => '#D97706',
                'theme_secondary_color' => '#881337',
                'theme_accent_color' => '#FACC15',
                'default_speed' => 'medium',
                'default_intensity' => 'medium',
                'greeting_badge' => 'शुभ दीपावली!',
                'greeting_message' => 'May the Festival of Lights Bring Happiness, Prosperity & New Beginnings',
                'description' => 'Glowing floating diyas, colorful fireworks, entrance rangoli, hanging lanterns, marigold toran, fairy lights & golden sparkles.',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 12,
            ]
        );
    }

    public static function ensureBhaiDoojSeeded(): Festival
    {
        return Festival::updateOrCreate(
            ['slug' => 'bhai-dooj'],
            [
                'name' => 'Bhai Dooj',
                'category' => 'indian',
                'preset_key' => 'bhai_dooj',
                'animation_type' => 'bhaidooj',
                'theme_primary_color' => '#B91C1C',
                'theme_secondary_color' => '#9F1239',
                'theme_accent_color' => '#FACC15',
                'default_speed' => 'medium',
                'default_intensity' => 'medium',
                'greeting_badge' => 'Happy Bhai Dooj!',
                'greeting_message' => 'Celebrating the Beautiful Bond of Love Between Brothers & Sisters',
                'description' => 'Sister applying traditional tilak, decorated puja thali with kumkum, rice, diya & sweets, flower petals, gifts & sibling warmth.',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 13,
            ]
        );
    }

    public static function ensureTulsiVivahSeeded(): Festival
    {
        return Festival::updateOrCreate(
            ['slug' => 'tulsi-vivah'],
            [
                'name' => 'Tulsi Vivah',
                'category' => 'indian',
                'preset_key' => 'tulsi_vivah',
                'animation_type' => 'tulsivivah',
                'theme_primary_color' => '#15803D',
                'theme_secondary_color' => '#B91C1C',
                'theme_accent_color' => '#FACC15',
                'default_speed' => 'medium',
                'default_intensity' => 'medium',
                'greeting_badge' => 'शुभ तुलसी विवाह!',
                'greeting_message' => 'Celebrating the Sacred Union of Tulsi Mata & Lord Vishnu',
                'description' => 'Decorated Tulsi Vrindavan, respectful Shaligram pedestal, traditional wedding mandap, flower garlands, floating Tulsi leaves, diyas & rangoli.',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 14,
            ]
        );
    }

    public static function ensureRepublicDaySeeded(): Festival
    {
        return Festival::updateOrCreate(
            ['slug' => 'republic-day'],
            [
                'name' => 'Republic Day',
                'category' => 'national',
                'preset_key' => 'republic_day',
                'animation_type' => 'republic',
                'theme_primary_color' => '#FF9933',
                'theme_secondary_color' => '#138808',
                'theme_accent_color' => '#000080',
                'default_speed' => 'medium',
                'default_intensity' => 'medium',
                'greeting_badge' => 'HAPPY REPUBLIC DAY',
                'greeting_message' => 'Celebrating Our Constitution, Unity & Freedom',
                'description' => 'Waving Indian national flag with 24-spoke Ashoka Chakra, India Gate silhouette, tricolor ribbons, particles & flower petals.',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 15,
            ]
        );
    }

    public static function ensureIndependenceDaySeeded(): Festival
    {
        return Festival::updateOrCreate(
            ['slug' => 'independence-day'],
            [
                'name' => 'Independence Day',
                'category' => 'national',
                'preset_key' => 'independence_day',
                'animation_type' => 'independence',
                'theme_primary_color' => '#FF9933',
                'theme_secondary_color' => '#138808',
                'theme_accent_color' => '#000080',
                'default_speed' => 'medium',
                'default_intensity' => 'medium',
                'greeting_badge' => 'HAPPY INDEPENDENCE DAY',
                'greeting_message' => 'Celebrating Freedom, Unity & Pride',
                'description' => 'Sky-blue Independence Day waving Tiranga, rising tricolor balloons, flying birds, Red Fort motif, Ashoka Chakra, ribbons & confetti.',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 16,
            ]
        );
    }

    public static function ensureNewYearSeeded(): Festival
    {
        return Festival::updateOrCreate(
            ['slug' => 'new-year'],
            [
                'name' => 'New Year',
                'category' => 'religious',
                'preset_key' => 'new_year',
                'animation_type' => 'newyear',
                'theme_primary_color' => '#D4AF37',
                'theme_secondary_color' => '#0F172A',
                'theme_accent_color' => '#E2E8F0',
                'default_speed' => 'medium',
                'default_intensity' => 'medium',
                'greeting_badge' => 'HAPPY NEW YEAR!',
                'greeting_message' => 'Wishing You Happiness, Success & New Beginnings',
                'description' => 'Luxurious gold, silver & champagne New Year countdown, sky fireworks, confetti, sparkling stars, balloons & ribbons.',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 17,
            ]
        );
    }

    public static function ensureNoneSeeded(): Festival
    {
        return Festival::updateOrCreate(
            ['slug' => 'none'],
            [
                'name' => 'NONE',
                'category' => 'general',
                'preset_key' => 'none',
                'animation_type' => 'none',
                'theme_primary_color' => '#E87512',
                'theme_secondary_color' => '#49240F',
                'theme_accent_color' => '#F5B041',
                'default_speed' => 'slow',
                'default_intensity' => 'very_low',
                'greeting_badge' => '',
                'greeting_message' => '',
                'description' => 'Disable all festival animations, decorations, particles, and homepage badges.',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 0,
            ]
        );
    }

    public static function ensureSeeded(): void
    {
        self::ensureNoneSeeded();
        $christmas = self::ensureChristmasSeeded();
        self::ensureSankrantiSeeded();
        self::ensureVasantPanchamiSeeded();
        self::ensureMahaShivratriSeeded();
        self::ensureHoliSeeded();
        self::ensureRathYatraSeeded();
        self::ensureRakshaBandhanSeeded();
        self::ensureJanmashtamiSeeded();
        self::ensureGaneshChaturthiSeeded();
        self::ensureNavratriSeeded();
        self::ensureDussehraSeeded();
        self::ensureDiwaliSeeded();
        self::ensureBhaiDoojSeeded();
        self::ensureTulsiVivahSeeded();
        self::ensureRepublicDaySeeded();
        self::ensureIndependenceDaySeeded();
        self::ensureNewYearSeeded();

        if (Schema::hasTable('festival_settings') && FestivalSetting::count() === 0) {
            FestivalSetting::create([
                'active_festival_id' => $christmas->id,
                'manual_override' => true,
                'animations_enabled' => true,
                'animation_intensity' => 'medium',
                'animation_speed' => 'medium',
                'particle_count' => 26,
                'particle_density' => 'medium',
                'animation_duration' => 12,
                'desktop_enabled' => true,
                'mobile_enabled' => true,
                'show_decorations' => true,
                'effects' => self::defaultChristmasEffects(),
                'sankranti_effects' => self::defaultSankrantiSettings(),
                'vasant_panchami_effects' => self::defaultVasantPanchamiSettings(),
                'maha_shivratri_effects' => self::defaultMahaShivratriSettings(),
                'holi_effects' => self::defaultHoliSettings(),
                'rath_yatra_effects' => self::defaultRathYatraSettings(),
                'raksha_bandhan_effects' => self::defaultRakshaBandhanSettings(),
                'janmashtami_effects' => self::defaultJanmashtamiSettings(),
                'ganesh_chaturthi_effects' => self::defaultGaneshChaturthiSettings(),
                'navratri_effects' => self::defaultNavratriSettings(),
                'dussehra_effects' => self::defaultDussehraSettings(),
                'diwali_effects' => self::defaultDiwaliSettings(),
                'bhai_dooj_effects' => self::defaultBhaiDoojSettings(),
                'tulsi_vivah_effects' => self::defaultTulsiVivahSettings(),
                'republic_day_effects' => self::defaultRepublicDaySettings(),
                'independence_day_effects' => self::defaultIndependenceDaySettings(),
                'new_year_effects' => self::defaultNewYearSettings(),
                'config_version' => 1,
            ]);
        }
    }

    public static function getSettings(): FestivalSetting
    {
        self::ensureSeeded();
        $setting = FestivalSetting::with('activeFestival')->firstOrFail();

        $updates = [];
        if (empty($setting->effects)) {
            $updates['effects'] = self::defaultChristmasEffects();
        }
        if (empty($setting->sankranti_effects)) {
            $updates['sankranti_effects'] = self::defaultSankrantiSettings();
        }
        if (empty($setting->vasant_panchami_effects)) {
            $updates['vasant_panchami_effects'] = self::defaultVasantPanchamiSettings();
        }
        if (empty($setting->maha_shivratri_effects)) {
            $updates['maha_shivratri_effects'] = self::defaultMahaShivratriSettings();
        }
        if (empty($setting->holi_effects)) {
            $updates['holi_effects'] = self::defaultHoliSettings();
        }
        if (empty($setting->rath_yatra_effects)) {
            $updates['rath_yatra_effects'] = self::defaultRathYatraSettings();
        }
        if (empty($setting->raksha_bandhan_effects)) {
            $updates['raksha_bandhan_effects'] = self::defaultRakshaBandhanSettings();
        }
        if (empty($setting->janmashtami_effects)) {
            $updates['janmashtami_effects'] = self::defaultJanmashtamiSettings();
        }
        if (empty($setting->ganesh_chaturthi_effects)) {
            $updates['ganesh_chaturthi_effects'] = self::defaultGaneshChaturthiSettings();
        }
        if (empty($setting->navratri_effects)) {
            $updates['navratri_effects'] = self::defaultNavratriSettings();
        }
        if (empty($setting->dussehra_effects)) {
            $updates['dussehra_effects'] = self::defaultDussehraSettings();
        }
        if (empty($setting->diwali_effects)) {
            $updates['diwali_effects'] = self::defaultDiwaliSettings();
        }
        if (empty($setting->bhai_dooj_effects)) {
            $updates['bhai_dooj_effects'] = self::defaultBhaiDoojSettings();
        }
        if (empty($setting->tulsi_vivah_effects)) {
            $updates['tulsi_vivah_effects'] = self::defaultTulsiVivahSettings();
        }
        if (empty($setting->republic_day_effects)) {
            $updates['republic_day_effects'] = self::defaultRepublicDaySettings();
        }
        if (empty($setting->independence_day_effects)) {
            $updates['independence_day_effects'] = self::defaultIndependenceDaySettings();
        }
        if (empty($setting->new_year_effects)) {
            $updates['new_year_effects'] = self::defaultNewYearSettings();
        }
        if (!empty($updates)) {
            $setting->update($updates);
            $setting->refresh();
        }

        return $setting;
    }

    public static function getGlobalAnimationControls(?FestivalSetting $setting = null): array
    {
        if (!$setting && Schema::hasTable('festival_settings')) {
            $setting = self::getSettings();
        }

        $rawDensity = (string) ($setting?->particle_density ?? 'very_low');
        $density = in_array($rawDensity, ['very_low', 'low', 'medium'], true) ? $rawDensity : 'very_low';

        $rawIntensity = (string) ($setting?->animation_intensity ?? 'very_low');
        if (in_array($rawIntensity, ['very_low', 'low', 'medium'], true)) {
            $intensity = $rawIntensity;
        } elseif ($rawIntensity === 'subtle') {
            $intensity = 'very_low';
        } elseif ($rawIntensity === 'normal') {
            $intensity = 'low';
        } else {
            $intensity = 'very_low';
        }

        $rawSpeed = (string) ($setting?->animation_speed ?? 'slow');
        $speed = $rawSpeed === 'normal' ? 'normal' : 'slow';

        $showDecorations = $setting && array_key_exists('show_decorations', $setting->getAttributes())
            ? (bool) $setting->show_decorations
            : true;

        $rawDecoMotion = (string) ($setting?->decorative_motion ?? 'static');
        $decoMotion = $rawDecoMotion === 'animated' ? 'animated' : 'static';

        $allowOver = (bool) ($setting?->allow_over_content ?? false);
        $contentProtection = $setting && array_key_exists('content_protection', $setting->getAttributes())
            ? (bool) $setting->content_protection
            : true;
        if (!$allowOver) {
            $contentProtection = true;
        }

        $mobileMode = (($setting?->mobile_animation_mode ?? 'minimal') === 'off' || ($setting && $setting->mobile_enabled === false))
            ? 'off'
            : 'minimal';

        $reduceMotion = $setting && array_key_exists('reduce_motion_support', $setting->getAttributes())
            ? (bool) $setting->reduce_motion_support
            : true;

        return [
            'particle_density' => $density,
            'animation_intensity' => $intensity,
            'animation_speed' => $speed,
            'show_decorations' => $showDecorations,
            'decorative_motion' => $decoMotion,
            'content_protection' => $contentProtection,
            'allow_over_content' => $allowOver,
            'mobile_animation' => $mobileMode,
            'reduce_motion_support' => $reduceMotion,
        ];
    }

    public static function resolveActivePayload(bool $bypassCache = false): array
    {
        $builder = function (): array {
            $payload = self::resolveRawActivePayload();
            $setting = Schema::hasTable('festival_settings') ? self::getSettings() : null;
            $preset = $payload['preset_key'] ?? 'none';

            if (!empty($payload['enabled']) && $preset !== 'none' && $setting) {
                $catalog = self::catalogDefinitions();
                $col = $catalog[$preset]['column'] ?? 'effects';
                $rawCol = is_array($setting->{$col}) ? $setting->{$col} : [];
                $fallbackName = (string) ($payload['festival']['name'] ?? ($catalog[$preset]['name'] ?? $preset));
                $badge = self::resolveBadgeForPreset($preset, $rawCol, $fallbackName);
                $payload['badge'] = $badge;
                if (isset($payload['festival']) && is_array($payload['festival'])) {
                    $payload['festival']['greeting_badge'] = $badge['greeting_text'];
                }
            } else {
                $payload['badge'] = [
                    'enabled' => false,
                    'display_name' => '',
                    'greeting_text' => '',
                    'theme' => 'auto',
                    'resolved_theme' => 'jisa_brand',
                ];
            }

            $payload['global_controls'] = self::getGlobalAnimationControls($setting);

            return $payload;
        };

        if ($bypassCache) {
            return $builder();
        }

        return Cache::remember(self::CACHE_ACTIVE_FESTIVAL, 10, $builder);
    }

    private static function resolveRawActivePayload(): array
    {
            if (!Schema::hasTable('festival_settings') || !Schema::hasTable('festivals')) {
                return [
                    'enabled' => false,
                    'preset_key' => 'none',
                    'config_version' => 1,
                    'timezone' => 'Asia/Kolkata',
                ];
            }

            $setting = self::getSettings();
            $activeFest = $setting->activeFestival;
            $xmasEffects = array_merge(self::defaultChristmasEffects(), is_array($setting->effects) ? $setting->effects : []);

            // Explicit NONE state: disable all animations, particles, decorations, and badges immediately
            if ($setting->manual_override && (!$activeFest || $activeFest->preset_key === 'none' || !$setting->animations_enabled)) {
                return [
                    'enabled' => false,
                    'mode' => 'none',
                    'config_version' => (int) $setting->config_version,
                    'preset_key' => 'none',
                    'timezone' => 'Asia/Kolkata',
                    'server_time' => Carbon::now('Asia/Kolkata')->toIso8601String(),
                    'festival' => null,
                    'settings' => self::formatChristmasSettings($setting, $xmasEffects),
                ];
            }
            $sankrantiSettings = array_merge(self::defaultSankrantiSettings(), is_array($setting->sankranti_effects) ? $setting->sankranti_effects : []);
            $sankrantiSettings['kite_mode'] = in_array($sankrantiSettings['kite_mode'] ?? '', ['static', 'subtle'], true)
                ? $sankrantiSettings['kite_mode']
                : 'static';
            $sankrantiSettings['kite_movement'] = array_key_exists('kite_movement', $sankrantiSettings)
                ? (bool) $sankrantiSettings['kite_movement']
                : false;
            $sankrantiSettings['desktop_kite_quantity'] = in_array($sankrantiSettings['desktop_kite_quantity'] ?? '', ['very_low', 'low', 'medium'], true)
                ? $sankrantiSettings['desktop_kite_quantity']
                : 'low';
            $sankrantiSettings['mobile_kite_quantity'] = in_array($sankrantiSettings['mobile_kite_quantity'] ?? '', ['very_low', 'low', 'medium'], true)
                ? $sankrantiSettings['mobile_kite_quantity']
                : 'very_low';
            $vasantSettings = array_merge(self::defaultVasantPanchamiSettings(), is_array($setting->vasant_panchami_effects) ? $setting->vasant_panchami_effects : []);
            $shivratriSettings = array_merge(self::defaultMahaShivratriSettings(), is_array($setting->maha_shivratri_effects) ? $setting->maha_shivratri_effects : []);
            $holiSettings = array_merge(self::defaultHoliSettings(), is_array($setting->holi_effects) ? $setting->holi_effects : []);
            $rathSettings = array_merge(self::defaultRathYatraSettings(), is_array($setting->rath_yatra_effects) ? $setting->rath_yatra_effects : []);
            $rakhiSettings = array_merge(self::defaultRakshaBandhanSettings(), is_array($setting->raksha_bandhan_effects) ? $setting->raksha_bandhan_effects : []);
            $rakhiSettings['rakhi_display'] = in_array($rakhiSettings['rakhi_display'] ?? '', ['static', 'floating'], true)
                ? $rakhiSettings['rakhi_display']
                : 'static';
            $rakhiSettings['flying_rakhi_animation'] = array_key_exists('flying_rakhi_animation', $rakhiSettings)
                ? (bool) $rakhiSettings['flying_rakhi_animation']
                : false;
            $rakhiSettings['rakhi_quantity'] = in_array($rakhiSettings['rakhi_quantity'] ?? '', ['very_low', 'low', 'medium'], true)
                ? $rakhiSettings['rakhi_quantity']
                : 'low';
            $rakhiSettings['rakhi_size'] = in_array($rakhiSettings['rakhi_size'] ?? '', ['small', 'medium', 'large'], true)
                ? $rakhiSettings['rakhi_size']
                : 'small';
            $rakhiSettings['rakhi_visibility'] = in_array($rakhiSettings['rakhi_visibility'] ?? '', ['subtle', 'balanced'], true)
                ? $rakhiSettings['rakhi_visibility']
                : 'subtle';
            $janmashtamiSettings = array_merge(self::defaultJanmashtamiSettings(), is_array($setting->janmashtami_effects) ? $setting->janmashtami_effects : []);
            $ganeshSettings = array_merge(self::defaultGaneshChaturthiSettings(), is_array($setting->ganesh_chaturthi_effects) ? $setting->ganesh_chaturthi_effects : []);
            $navratriSettings = array_merge(self::defaultNavratriSettings(), is_array($setting->navratri_effects) ? $setting->navratri_effects : []);
            $dussehraSettings = array_merge(self::defaultDussehraSettings(), is_array($setting->dussehra_effects) ? $setting->dussehra_effects : []);
            $diwaliSettings = array_merge(self::defaultDiwaliSettings(), is_array($setting->diwali_effects) ? $setting->diwali_effects : []);
            $bhaiDoojSettings = array_merge(self::defaultBhaiDoojSettings(), is_array($setting->bhai_dooj_effects) ? $setting->bhai_dooj_effects : []);
            $tulsiVivahSettings = array_merge(self::defaultTulsiVivahSettings(), is_array($setting->tulsi_vivah_effects) ? $setting->tulsi_vivah_effects : []);
            $republicSettings = array_merge(self::defaultRepublicDaySettings(), is_array($setting->republic_day_effects) ? $setting->republic_day_effects : []);
            $independenceSettings = array_merge(self::defaultIndependenceDaySettings(), is_array($setting->independence_day_effects) ? $setting->independence_day_effects : []);
            $newYearSettings = array_merge(self::defaultNewYearSettings(), is_array($setting->new_year_effects) ? $setting->new_year_effects : []);
            $newYearSettings['particle_quantity'] = in_array($newYearSettings['particle_quantity'] ?? '', ['very_low', 'low', 'medium'], true)
                ? $newYearSettings['particle_quantity']
                : 'very_low';
            $newYearSettings['particle_intensity'] = $newYearSettings['particle_quantity'];
            $newYearSettings['fireworks_intensity'] = in_array($newYearSettings['fireworks_intensity'] ?? '', ['very_low', 'low', 'medium'], true)
                ? $newYearSettings['fireworks_intensity']
                : 'very_low';
            $rawFwFreq = (string) ($newYearSettings['fireworks_frequency'] ?? 'occasional');
            $newYearSettings['fireworks_frequency'] = in_array($rawFwFreq, ['occasional', 'normal'], true)
                ? $rawFwFreq
                : (($rawFwFreq === 'medium' || $rawFwFreq === 'low') ? 'normal' : 'occasional');
            $newYearSettings['side_decorations'] = !array_key_exists('side_decorations', $newYearSettings) || (bool) $newYearSettings['side_decorations'];
            $newYearSettings['left_decorations'] = !array_key_exists('left_decorations', $newYearSettings) || (bool) $newYearSettings['left_decorations'];
            $newYearSettings['right_decorations'] = !array_key_exists('right_decorations', $newYearSettings) || (bool) $newYearSettings['right_decorations'];
            $newYearSettings['party_symbols'] = !array_key_exists('party_symbols', $newYearSettings) || (bool) $newYearSettings['party_symbols'];
            $newYearSettings['mobile_decorations'] = ($newYearSettings['mobile_decorations'] ?? 'minimal') === 'off' ? 'off' : 'minimal';
            $newYearSettings['speed'] = in_array($newYearSettings['speed'] ?? '', ['slow', 'medium'], true)
                ? $newYearSettings['speed']
                : 'slow';
            $newYearSettings['animation_opacity'] = max(0.15, min(1.0, (float) ($newYearSettings['animation_opacity'] ?? 0.45)));
            $newYearSettings['countdown_target_iso'] = self::resolveNewYearCountdownTarget($newYearSettings);
            $newYearSettings['countdown_timezone'] = 'Asia/Kolkata';

            // Automatic Date-Based Activation in Asia/Kolkata (when manual_override is OFF)
            $nowIst = Carbon::now('Asia/Kolkata');
            $todayIst = $nowIst->toDateString();
            $autoTriggeredPreset = null;
            $scheduleMatched = false;

            if (!$setting->manual_override) {
                $matchedSchedule = self::resolveScheduleForDate($todayIst, (int) $setting->active_festival_id);
                if ($matchedSchedule && $matchedSchedule->festival) {
                    $activeFest = $matchedSchedule->festival;
                    $scheduleMatched = true;
                } elseif (self::isAutoScheduleWindowActive($republicSettings, 1, 26, $nowIst)) {
                    $autoTriggeredPreset = 'republic_day';
                    $activeFest = self::ensureRepublicDaySeeded();
                } elseif (self::isAutoScheduleWindowActive($independenceSettings, 8, 15, $nowIst)) {
                    $autoTriggeredPreset = 'independence_day';
                    $activeFest = self::ensureIndependenceDaySeeded();
                } elseif (self::isAutoScheduleWindowActive($newYearSettings, 1, 1, $nowIst)) {
                    $autoTriggeredPreset = 'new_year';
                    $activeFest = self::ensureNewYearSeeded();
                } else {
                    return [
                        'enabled' => false,
                        'mode' => 'outside_schedule',
                        'config_version' => (int) $setting->config_version,
                        'preset_key' => 'none',
                        'timezone' => 'Asia/Kolkata',
                        'server_time' => $nowIst->toIso8601String(),
                        'festival' => null,
                        'settings' => self::formatChristmasSettings($setting, $xmasEffects),
                    ];
                }
            } elseif (self::isAutoScheduleWindowActive($republicSettings, 1, 26, $nowIst)) {
                $autoTriggeredPreset = 'republic_day';
                $activeFest = self::ensureRepublicDaySeeded();
            } elseif (self::isAutoScheduleWindowActive($independenceSettings, 8, 15, $nowIst)) {
                $autoTriggeredPreset = 'independence_day';
                $activeFest = self::ensureIndependenceDaySeeded();
            } elseif (self::isAutoScheduleWindowActive($newYearSettings, 1, 1, $nowIst)) {
                $autoTriggeredPreset = 'new_year';
                $activeFest = self::ensureNewYearSeeded();
            }

            if (!$autoTriggeredPreset && !$scheduleMatched && (!$setting->animations_enabled || !$activeFest || $activeFest->preset_key === 'none')) {
                return [
                    'enabled' => false,
                    'mode' => 'disabled',
                    'config_version' => (int) $setting->config_version,
                    'preset_key' => 'none',
                    'timezone' => 'Asia/Kolkata',
                    'server_time' => Carbon::now('Asia/Kolkata')->toIso8601String(),
                    'festival' => null,
                    'settings' => self::formatChristmasSettings($setting, $xmasEffects),
                    'sankranti_settings' => $sankrantiSettings,
                    'vasant_panchami_settings' => $vasantSettings,
                    'maha_shivratri_settings' => $shivratriSettings,
                    'holi_settings' => $holiSettings,
                    'rath_yatra_settings' => $rathSettings,
                    'raksha_bandhan_settings' => $rakhiSettings,
                    'janmashtami_settings' => $janmashtamiSettings,
                    'ganesh_chaturthi_settings' => $ganeshSettings,
                    'navratri_settings' => $navratriSettings,
                    'dussehra_settings' => $dussehraSettings,
                    'diwali_settings' => $diwaliSettings,
                    'bhai_dooj_settings' => $bhaiDoojSettings,
                    'tulsi_vivah_settings' => $tulsiVivahSettings,
                    'republic_day_settings' => $republicSettings,
                    'independence_day_settings' => $independenceSettings,
                    'new_year_settings' => $newYearSettings,
                ];
            }

            if ($activeFest->preset_key === 'new_year') {
                $nyEnabled = $autoTriggeredPreset === 'new_year'
                    ? true
                    : (!array_key_exists('enabled', $newYearSettings) || (bool) $newYearSettings['enabled']);
                return [
                    'enabled' => $nyEnabled,
                    'mode' => $autoTriggeredPreset === 'new_year' ? 'new_year_auto' : ($nyEnabled ? 'new_year_live' : 'disabled'),
                    'auto_activated' => $autoTriggeredPreset === 'new_year',
                    'config_version' => (int) $setting->config_version,
                    'preset_key' => 'new_year',
                    'timezone' => 'Asia/Kolkata',
                    'server_time' => $nowIst->toIso8601String(),
                    'server_time_ms' => (int) $nowIst->getTimestampMs(),
                    'festival' => [
                        'id' => $activeFest->id,
                        'slug' => 'new-year',
                        'name' => 'New Year',
                        'preset_key' => 'new_year',
                        'animation_type' => 'newyear',
                        'colors' => [
                            'primary' => '#D4AF37',
                            'secondary' => '#49240F',
                            'accent' => '#F7E7CE',
                        ],
                        'greeting_badge' => $newYearSettings['message_title'] ?: 'HAPPY NEW YEAR!',
                        'greeting_message' => $newYearSettings['message_subtitle'] ?: 'Wishing You Happiness, Success & New Beginnings',
                    ],
                    'settings' => [
                        'animations_enabled' => $nyEnabled,
                        'desktop_enabled' => (bool) ($newYearSettings['desktop_enabled'] ?? true),
                        'mobile_enabled' => (bool) ($newYearSettings['mobile_enabled'] ?? true),
                    ],
                    'new_year_settings' => $newYearSettings,
                ];
            }

            if ($activeFest->preset_key === 'republic_day') {
                $rdEnabled = $autoTriggeredPreset === 'republic_day'
                    ? true
                    : (!array_key_exists('enabled', $republicSettings) || (bool) $republicSettings['enabled']);
                return [
                    'enabled' => $rdEnabled,
                    'mode' => $autoTriggeredPreset === 'republic_day' ? 'republic_day_auto' : ($rdEnabled ? 'republic_day_live' : 'disabled'),
                    'auto_activated' => $autoTriggeredPreset === 'republic_day',
                    'config_version' => (int) $setting->config_version,
                    'preset_key' => 'republic_day',
                    'timezone' => 'Asia/Kolkata',
                    'server_time' => $nowIst->toIso8601String(),
                    'festival' => [
                        'id' => $activeFest->id,
                        'slug' => 'republic-day',
                        'name' => 'Republic Day',
                        'preset_key' => 'republic_day',
                        'animation_type' => 'republic',
                        'colors' => [
                            'primary' => '#FF9933',
                            'secondary' => '#138808',
                            'accent' => '#000080',
                        ],
                        'greeting_badge' => $republicSettings['message_title'] ?: 'Happy Republic Day',
                        'greeting_message' => $republicSettings['message_subtitle'] ?: 'Celebrating Our Constitution, Unity & Freedom',
                    ],
                    'settings' => [
                        'animations_enabled' => $rdEnabled,
                        'desktop_enabled' => (bool) ($republicSettings['desktop_enabled'] ?? true),
                        'mobile_enabled' => (bool) ($republicSettings['mobile_enabled'] ?? true),
                    ],
                    'republic_day_settings' => $republicSettings,
                ];
            }

            if ($activeFest->preset_key === 'independence_day') {
                $idEnabled = $autoTriggeredPreset === 'independence_day'
                    ? true
                    : (!array_key_exists('enabled', $independenceSettings) || (bool) $independenceSettings['enabled']);
                return [
                    'enabled' => $idEnabled,
                    'mode' => $autoTriggeredPreset === 'independence_day' ? 'independence_day_auto' : ($idEnabled ? 'independence_day_live' : 'disabled'),
                    'auto_activated' => $autoTriggeredPreset === 'independence_day',
                    'config_version' => (int) $setting->config_version,
                    'preset_key' => 'independence_day',
                    'timezone' => 'Asia/Kolkata',
                    'server_time' => $nowIst->toIso8601String(),
                    'festival' => [
                        'id' => $activeFest->id,
                        'slug' => 'independence-day',
                        'name' => 'Independence Day',
                        'preset_key' => 'independence_day',
                        'animation_type' => 'independence',
                        'colors' => [
                            'primary' => '#FF9933',
                            'secondary' => '#138808',
                            'accent' => '#000080',
                        ],
                        'greeting_badge' => $independenceSettings['message_title'] ?: 'Happy Independence Day',
                        'greeting_message' => $independenceSettings['message_subtitle'] ?: 'Celebrating Freedom, Unity & Pride',
                    ],
                    'settings' => [
                        'animations_enabled' => $idEnabled,
                        'desktop_enabled' => (bool) ($independenceSettings['desktop_enabled'] ?? true),
                        'mobile_enabled' => (bool) ($independenceSettings['mobile_enabled'] ?? true),
                    ],
                    'independence_day_settings' => $independenceSettings,
                ];
            }

            if ($activeFest->preset_key === 'tulsi_vivah') {
                $tvEnabled = !array_key_exists('enabled', $tulsiVivahSettings) || (bool) $tulsiVivahSettings['enabled'];
                return [
                    'enabled' => $tvEnabled,
                    'mode' => $tvEnabled ? 'tulsi_vivah_live' : 'disabled',
                    'config_version' => (int) $setting->config_version,
                    'preset_key' => 'tulsi_vivah',
                    'timezone' => 'Asia/Kolkata',
                    'server_time' => Carbon::now('Asia/Kolkata')->toIso8601String(),
                    'festival' => [
                        'id' => $activeFest->id,
                        'slug' => 'tulsi-vivah',
                        'name' => 'Tulsi Vivah',
                        'preset_key' => 'tulsi_vivah',
                        'animation_type' => 'tulsivivah',
                        'colors' => [
                            'primary' => '#15803D',
                            'secondary' => '#B91C1C',
                            'accent' => '#FACC15',
                        ],
                        'greeting_badge' => $tulsiVivahSettings['message_badge'] ?: 'शुभ तुलसी विवाह!',
                        'greeting_message' => $tulsiVivahSettings['message_subtitle'] ?: 'Celebrating the Sacred Union of Tulsi Mata & Lord Vishnu',
                    ],
                    'settings' => [
                        'animations_enabled' => $tvEnabled,
                        'desktop_enabled' => (bool) ($tulsiVivahSettings['desktop_enabled'] ?? true),
                        'mobile_enabled' => (bool) ($tulsiVivahSettings['mobile_enabled'] ?? true),
                    ],
                    'tulsi_vivah_settings' => $tulsiVivahSettings,
                ];
            }

            if ($activeFest->preset_key === 'bhai_dooj') {
                $bdEnabled = !array_key_exists('enabled', $bhaiDoojSettings) || (bool) $bhaiDoojSettings['enabled'];
                return [
                    'enabled' => $bdEnabled,
                    'mode' => $bdEnabled ? 'bhai_dooj_live' : 'disabled',
                    'config_version' => (int) $setting->config_version,
                    'preset_key' => 'bhai_dooj',
                    'timezone' => 'Asia/Kolkata',
                    'server_time' => Carbon::now('Asia/Kolkata')->toIso8601String(),
                    'festival' => [
                        'id' => $activeFest->id,
                        'slug' => 'bhai-dooj',
                        'name' => 'Bhai Dooj',
                        'preset_key' => 'bhai_dooj',
                        'animation_type' => 'bhaidooj',
                        'colors' => [
                            'primary' => '#B91C1C',
                            'secondary' => '#9F1239',
                            'accent' => '#FACC15',
                        ],
                        'greeting_badge' => $bhaiDoojSettings['message_title'] ?: 'Happy Bhai Dooj!',
                        'greeting_message' => $bhaiDoojSettings['message_subtitle'] ?: 'Celebrating the Beautiful Bond of Love Between Brothers & Sisters',
                    ],
                    'settings' => [
                        'animations_enabled' => $bdEnabled,
                        'desktop_enabled' => (bool) ($bhaiDoojSettings['desktop_enabled'] ?? true),
                        'mobile_enabled' => (bool) ($bhaiDoojSettings['mobile_enabled'] ?? true),
                    ],
                    'bhai_dooj_settings' => $bhaiDoojSettings,
                ];
            }

            if ($activeFest->preset_key === 'diwali') {
                $dwEnabled = !array_key_exists('enabled', $diwaliSettings) || (bool) $diwaliSettings['enabled'];
                return [
                    'enabled' => $dwEnabled,
                    'mode' => $dwEnabled ? 'diwali_live' : 'disabled',
                    'config_version' => (int) $setting->config_version,
                    'preset_key' => 'diwali',
                    'timezone' => 'Asia/Kolkata',
                    'server_time' => Carbon::now('Asia/Kolkata')->toIso8601String(),
                    'festival' => [
                        'id' => $activeFest->id,
                        'slug' => 'diwali',
                        'name' => 'Diwali',
                        'preset_key' => 'diwali',
                        'animation_type' => 'diyas',
                        'colors' => [
                            'primary' => '#D97706',
                            'secondary' => '#881337',
                            'accent' => '#FACC15',
                        ],
                        'greeting_badge' => $diwaliSettings['message_badge'] ?: 'शुभ दीपावली!',
                        'greeting_message' => $diwaliSettings['message_subtitle'] ?: 'May the Festival of Lights Bring Happiness, Prosperity & New Beginnings',
                    ],
                    'settings' => [
                        'animations_enabled' => $dwEnabled,
                        'desktop_enabled' => (bool) ($diwaliSettings['desktop_enabled'] ?? true),
                        'mobile_enabled' => (bool) ($diwaliSettings['mobile_enabled'] ?? true),
                    ],
                    'diwali_settings' => $diwaliSettings,
                ];
            }

            if ($activeFest->preset_key === 'dussehra') {
                $dsEnabled = !array_key_exists('enabled', $dussehraSettings) || (bool) $dussehraSettings['enabled'];
                return [
                    'enabled' => $dsEnabled,
                    'mode' => $dsEnabled ? 'dussehra_live' : 'disabled',
                    'config_version' => (int) $setting->config_version,
                    'preset_key' => 'dussehra',
                    'timezone' => 'Asia/Kolkata',
                    'server_time' => Carbon::now('Asia/Kolkata')->toIso8601String(),
                    'festival' => [
                        'id' => $activeFest->id,
                        'slug' => 'dussehra',
                        'name' => 'Dussehra (Vijayadashami)',
                        'preset_key' => 'dussehra',
                        'animation_type' => 'dussehra',
                        'colors' => [
                            'primary' => '#EA580C',
                            'secondary' => '#991B1B',
                            'accent' => '#FACC15',
                        ],
                        'greeting_badge' => $dussehraSettings['message_badge'] ?: 'जय श्री राम!',
                        'greeting_message' => $dussehraSettings['message_subtitle'] ?: 'Celebrating the Victory of Good Over Evil',
                    ],
                    'settings' => [
                        'animations_enabled' => $dsEnabled,
                        'desktop_enabled' => (bool) ($dussehraSettings['desktop_enabled'] ?? true),
                        'mobile_enabled' => (bool) ($dussehraSettings['mobile_enabled'] ?? true),
                    ],
                    'dussehra_settings' => $dussehraSettings,
                ];
            }

            if ($activeFest->preset_key === 'navratri') {
                $nvEnabled = !array_key_exists('enabled', $navratriSettings) || (bool) $navratriSettings['enabled'];
                return [
                    'enabled' => $nvEnabled,
                    'mode' => $nvEnabled ? 'navratri_live' : 'disabled',
                    'config_version' => (int) $setting->config_version,
                    'preset_key' => 'navratri',
                    'timezone' => 'Asia/Kolkata',
                    'server_time' => Carbon::now('Asia/Kolkata')->toIso8601String(),
                    'festival' => [
                        'id' => $activeFest->id,
                        'slug' => 'navratri',
                        'name' => 'Navratri',
                        'preset_key' => 'navratri',
                        'animation_type' => 'garba',
                        'colors' => [
                            'primary' => '#DB2777',
                            'secondary' => '#6D28D9',
                            'accent' => '#FACC15',
                        ],
                        'greeting_badge' => $navratriSettings['message_badge'] ?: 'જય માતાજી!',
                        'greeting_message' => $navratriSettings['message_subtitle'] ?: 'Celebrate the Colors of Tradition, Devotion & Garba',
                    ],
                    'settings' => [
                        'animations_enabled' => $nvEnabled,
                        'desktop_enabled' => (bool) ($navratriSettings['desktop_enabled'] ?? true),
                        'mobile_enabled' => (bool) ($navratriSettings['mobile_enabled'] ?? true),
                    ],
                    'navratri_settings' => $navratriSettings,
                ];
            }

            if ($activeFest->preset_key === 'ganesh_chaturthi') {
                $gcEnabled = !array_key_exists('enabled', $ganeshSettings) || (bool) $ganeshSettings['enabled'];
                return [
                    'enabled' => $gcEnabled,
                    'mode' => $gcEnabled ? 'ganesh_chaturthi_live' : 'disabled',
                    'config_version' => (int) $setting->config_version,
                    'preset_key' => 'ganesh_chaturthi',
                    'timezone' => 'Asia/Kolkata',
                    'server_time' => Carbon::now('Asia/Kolkata')->toIso8601String(),
                    'festival' => [
                        'id' => $activeFest->id,
                        'slug' => 'ganesh-chaturthi',
                        'name' => 'Ganesh Chaturthi',
                        'preset_key' => 'ganesh_chaturthi',
                        'animation_type' => 'ganesha',
                        'colors' => [
                            'primary' => '#EA580C',
                            'secondary' => '#B91C1C',
                            'accent' => '#FACC15',
                        ],
                        'greeting_badge' => $ganeshSettings['message_badge'] ?: 'गणपति बाप्पा मोरया!',
                        'greeting_message' => $ganeshSettings['message_subtitle'] ?: 'May Lord Ganesha Bless Your Life With Happiness, Wisdom & Prosperity',
                    ],
                    'settings' => [
                        'animations_enabled' => $gcEnabled,
                        'desktop_enabled' => (bool) ($ganeshSettings['desktop_enabled'] ?? true),
                        'mobile_enabled' => (bool) ($ganeshSettings['mobile_enabled'] ?? true),
                    ],
                    'ganesh_chaturthi_settings' => $ganeshSettings,
                ];
            }

            if ($activeFest->preset_key === 'krishna_janmashtami') {
                $kjEnabled = !array_key_exists('enabled', $janmashtamiSettings) || (bool) $janmashtamiSettings['enabled'];
                return [
                    'enabled' => $kjEnabled,
                    'mode' => $kjEnabled ? 'janmashtami_live' : 'disabled',
                    'config_version' => (int) $setting->config_version,
                    'preset_key' => 'krishna_janmashtami',
                    'timezone' => 'Asia/Kolkata',
                    'server_time' => Carbon::now('Asia/Kolkata')->toIso8601String(),
                    'festival' => [
                        'id' => $activeFest->id,
                        'slug' => 'krishna-janmashtami',
                        'name' => 'Krishna Janmashtami',
                        'preset_key' => 'krishna_janmashtami',
                        'animation_type' => 'janmashtami',
                        'colors' => [
                            'primary' => '#0E7490',
                            'secondary' => '#1D4ED8',
                            'accent' => '#FACC15',
                        ],
                        'greeting_badge' => $janmashtamiSettings['message_badge'] ?: 'जय श्री कृष्ण!',
                        'greeting_message' => $janmashtamiSettings['message_subtitle'] ?: 'May Lord Krishna Fill Your Life With Love, Happiness & Prosperity',
                    ],
                    'settings' => [
                        'animations_enabled' => $kjEnabled,
                        'desktop_enabled' => (bool) ($janmashtamiSettings['desktop_enabled'] ?? true),
                        'mobile_enabled' => (bool) ($janmashtamiSettings['mobile_enabled'] ?? true),
                    ],
                    'janmashtami_settings' => $janmashtamiSettings,
                ];
            }

            if ($activeFest->preset_key === 'raksha_bandhan') {
                $rbEnabled = !array_key_exists('enabled', $rakhiSettings) || (bool) $rakhiSettings['enabled'];
                return [
                    'enabled' => $rbEnabled,
                    'mode' => $rbEnabled ? 'raksha_bandhan_live' : 'disabled',
                    'config_version' => (int) $setting->config_version,
                    'preset_key' => 'raksha_bandhan',
                    'timezone' => 'Asia/Kolkata',
                    'server_time' => Carbon::now('Asia/Kolkata')->toIso8601String(),
                    'festival' => [
                        'id' => $activeFest->id,
                        'slug' => 'raksha-bandhan',
                        'name' => 'Raksha Bandhan',
                        'preset_key' => 'raksha_bandhan',
                        'animation_type' => 'rakhi',
                        'colors' => [
                            'primary' => '#B91C1C',
                            'secondary' => '#EC4899',
                            'accent' => '#D97706',
                        ],
                        'greeting_badge' => $rakhiSettings['message_title'] ?: 'Happy Raksha Bandhan!',
                        'greeting_message' => $rakhiSettings['message_subtitle'] ?: 'Celebrating the Beautiful Bond of Love, Care & Protection',
                    ],
                    'settings' => [
                        'animations_enabled' => $rbEnabled,
                        'desktop_enabled' => (bool) ($rakhiSettings['desktop_enabled'] ?? true),
                        'mobile_enabled' => (bool) ($rakhiSettings['mobile_enabled'] ?? true),
                    ],
                    'raksha_bandhan_settings' => $rakhiSettings,
                ];
            }

            if ($activeFest->preset_key === 'rath_yatra') {
                $ryEnabled = !array_key_exists('enabled', $rathSettings) || (bool) $rathSettings['enabled'];
                return [
                    'enabled' => $ryEnabled,
                    'mode' => $ryEnabled ? 'rath_yatra_live' : 'disabled',
                    'config_version' => (int) $setting->config_version,
                    'preset_key' => 'rath_yatra',
                    'timezone' => 'Asia/Kolkata',
                    'server_time' => Carbon::now('Asia/Kolkata')->toIso8601String(),
                    'festival' => [
                        'id' => $activeFest->id,
                        'slug' => 'rath-yatra',
                        'name' => 'Rath Yatra',
                        'preset_key' => 'rath_yatra',
                        'animation_type' => 'chariot',
                        'colors' => [
                            'primary' => '#B91C1C',
                            'secondary' => '#1D4ED8',
                            'accent' => '#FACC15',
                        ],
                        'greeting_badge' => $rathSettings['message_mantra'] ?: 'जय जगन्नाथ!',
                        'greeting_message' => $rathSettings['message_title'] ?: 'Happy Rath Yatra',
                    ],
                    'settings' => [
                        'animations_enabled' => $ryEnabled,
                        'desktop_enabled' => (bool) ($rathSettings['desktop_enabled'] ?? true),
                        'mobile_enabled' => (bool) ($rathSettings['mobile_enabled'] ?? true),
                    ],
                    'rath_yatra_settings' => $rathSettings,
                ];
            }

            if ($activeFest->preset_key === 'holi') {
                $holiEnabled = !array_key_exists('enabled', $holiSettings) || (bool) $holiSettings['enabled'];
                return [
                    'enabled' => $holiEnabled,
                    'mode' => $holiEnabled ? 'holi_live' : 'disabled',
                    'config_version' => (int) $setting->config_version,
                    'preset_key' => 'holi',
                    'timezone' => 'Asia/Kolkata',
                    'server_time' => Carbon::now('Asia/Kolkata')->toIso8601String(),
                    'festival' => [
                        'id' => $activeFest->id,
                        'slug' => 'holi',
                        'name' => 'Holi',
                        'preset_key' => 'holi',
                        'animation_type' => 'colors',
                        'colors' => [
                            'primary' => '#EC4899',
                            'secondary' => '#8B5CF6',
                            'accent' => '#FACC15',
                        ],
                        'greeting_badge' => $holiSettings['message_title'] ?: 'Happy Holi!',
                        'greeting_message' => $holiSettings['message_subtitle'] ?: 'Celebrate the Festival of Colors, Happiness & Togetherness',
                    ],
                    'settings' => [
                        'animations_enabled' => $holiEnabled,
                        'desktop_enabled' => (bool) ($holiSettings['desktop_enabled'] ?? true),
                        'mobile_enabled' => (bool) ($holiSettings['mobile_enabled'] ?? true),
                    ],
                    'holi_settings' => $holiSettings,
                ];
            }

            if ($activeFest->preset_key === 'maha_shivratri') {
                $msvEnabled = !array_key_exists('enabled', $shivratriSettings) || (bool) $shivratriSettings['enabled'];
                return [
                    'enabled' => $msvEnabled,
                    'mode' => $msvEnabled ? 'maha_shivratri_live' : 'disabled',
                    'config_version' => (int) $setting->config_version,
                    'preset_key' => 'maha_shivratri',
                    'timezone' => 'Asia/Kolkata',
                    'server_time' => Carbon::now('Asia/Kolkata')->toIso8601String(),
                    'festival' => [
                        'id' => $activeFest->id,
                        'slug' => 'maha-shivratri',
                        'name' => 'Maha Shivratri',
                        'preset_key' => 'maha_shivratri',
                        'animation_type' => 'devotional',
                        'colors' => [
                            'primary' => '#0F172A',
                            'secondary' => '#312E81',
                            'accent' => '#F59E0B',
                        ],
                        'greeting_badge' => $shivratriSettings['message_mantra'] ?: 'ॐ नमः शिवाय',
                        'greeting_message' => $shivratriSettings['message_title'] ?: 'Happy Maha Shivratri',
                    ],
                    'settings' => [
                        'animations_enabled' => $msvEnabled,
                        'desktop_enabled' => (bool) ($shivratriSettings['desktop_enabled'] ?? true),
                        'mobile_enabled' => (bool) ($shivratriSettings['mobile_enabled'] ?? true),
                    ],
                    'maha_shivratri_settings' => $shivratriSettings,
                ];
            }

            if ($activeFest->preset_key === 'vasant_panchami') {
                $vpEnabled = !array_key_exists('enabled', $vasantSettings) || (bool) $vasantSettings['enabled'];
                return [
                    'enabled' => $vpEnabled,
                    'mode' => $vpEnabled ? 'vasant_panchami_live' : 'disabled',
                    'config_version' => (int) $setting->config_version,
                    'preset_key' => 'vasant_panchami',
                    'timezone' => 'Asia/Kolkata',
                    'server_time' => Carbon::now('Asia/Kolkata')->toIso8601String(),
                    'festival' => [
                        'id' => $activeFest->id,
                        'slug' => 'vasant-panchami',
                        'name' => 'Vasant Panchami',
                        'preset_key' => 'vasant_panchami',
                        'animation_type' => 'petals',
                        'colors' => [
                            'primary' => '#EAB308',
                            'secondary' => '#FFFDF5',
                            'accent' => '#D97706',
                        ],
                        'greeting_badge' => $vasantSettings['message_title'] ?: 'Happy Vasant Panchami',
                        'greeting_message' => $vasantSettings['message_subtitle'] ?: 'Celebrating Knowledge, Wisdom & New Beginnings',
                    ],
                    'settings' => [
                        'animations_enabled' => $vpEnabled,
                        'desktop_enabled' => (bool) ($vasantSettings['desktop_enabled'] ?? true),
                        'mobile_enabled' => (bool) ($vasantSettings['mobile_enabled'] ?? true),
                    ],
                    'vasant_panchami_settings' => $vasantSettings,
                ];
            }

            if ($activeFest->preset_key === 'makar_sankranti') {
                $msEnabled = $scheduleMatched ? true : (!array_key_exists('enabled', $sankrantiSettings) || (bool) $sankrantiSettings['enabled']);
                return [
                    'enabled' => $msEnabled,
                    'mode' => $msEnabled ? 'makar_sankranti_live' : 'disabled',
                    'config_version' => (int) $setting->config_version,
                    'preset_key' => 'makar_sankranti',
                    'timezone' => 'Asia/Kolkata',
                    'server_time' => Carbon::now('Asia/Kolkata')->toIso8601String(),
                    'festival' => [
                        'id' => $activeFest->id,
                        'slug' => 'makar-sankranti',
                        'name' => 'Makar Sankranti',
                        'preset_key' => 'makar_sankranti',
                        'animation_type' => 'kites',
                        'colors' => [
                            'primary' => '#EA580C',
                            'secondary' => '#0284C7',
                            'accent' => '#FACC15',
                        ],
                        'greeting_badge' => 'HAPPY MAKAR SANKRANTI',
                        'greeting_message' => $sankrantiSettings['footer_message'] ?: 'Fly High, Celebrate Joy – Happy Makar Sankranti!',
                    ],
                    'settings' => [
                        'animations_enabled' => $msEnabled,
                        'desktop_enabled' => (bool) ($sankrantiSettings['desktop_enabled'] ?? true),
                        'mobile_enabled' => (bool) ($sankrantiSettings['mobile_enabled'] ?? true),
                    ],
                    'sankranti_settings' => $sankrantiSettings,
                ];
            }

            // Christmas default live theme
            $christmas = self::ensureChristmasSeeded();
            $xmasEnabled = $scheduleMatched || (bool) $setting->animations_enabled;

            return [
                'enabled' => $xmasEnabled,
                'mode' => $xmasEnabled ? 'christmas_live' : 'disabled',
                'config_version' => (int) $setting->config_version,
                'preset_key' => 'christmas',
                'timezone' => 'Asia/Kolkata',
                'server_time' => Carbon::now('Asia/Kolkata')->toIso8601String(),
                'festival' => [
                    'id' => $christmas->id,
                    'slug' => 'christmas',
                    'name' => 'Christmas',
                    'preset_key' => 'christmas',
                    'animation_type' => 'snowfall',
                    'colors' => [
                        'primary' => '#B3262E',
                        'secondary' => '#174C36',
                        'accent' => '#D6A64F',
                    ],
                    'greeting_badge' => $christmas->greeting_badge ?: 'MERRY CHRISTMAS',
                    'greeting_message' => $christmas->greeting_message ?: 'May Your Home Shine with Joy, Warmth & Happiness. Merry Christmas from JISA DECOR!',
                ],
                'settings' => array_merge(
                    self::formatChristmasSettings($setting, $xmasEffects),
                    $scheduleMatched ? ['animations_enabled' => true] : []
                ),
            ];
    }

    private static function formatChristmasSettings(FestivalSetting $setting, array $effects): array
    {
        return [
            'animations_enabled' => (bool) $setting->animations_enabled,
            'intensity' => $setting->animation_intensity ?: 'medium',
            'speed' => $setting->animation_speed ?: 'medium',
            'particle_count' => (int) ($setting->particle_count ?: 26),
            'density' => $setting->particle_density ?: 'medium',
            'duration' => (int) ($setting->animation_duration ?: 12),
            'desktop_enabled' => (bool) $setting->desktop_enabled,
            'mobile_enabled' => (bool) $setting->mobile_enabled,
            'show_decorations' => (bool) ($effects['decorative_elements'] ?? $setting->show_decorations),
            'santa_speed' => $effects['santa_speed'] ?? 'medium',
            'lights_speed' => $effects['lights_speed'] ?? 'medium',
            'sparkle_intensity' => $effects['sparkle_intensity'] ?? 'medium',
            'effects' => [
                'snowfall' => (bool) ($effects['snowfall'] ?? true),
                'santa' => (bool) ($effects['santa'] ?? true),
                'tree' => (bool) ($effects['tree'] ?? true),
                'lights' => (bool) ($effects['lights'] ?? true),
                'floating_snowflakes' => (bool) ($effects['floating_snowflakes'] ?? true),
                'golden_stars' => (bool) ($effects['golden_stars'] ?? true),
                'gift_boxes' => (bool) ($effects['gift_boxes'] ?? true),
                'wreath' => (bool) ($effects['wreath'] ?? true),
                'sparkles' => (bool) ($effects['sparkles'] ?? true),
                'decorative_elements' => (bool) ($effects['decorative_elements'] ?? true),
            ],
        ];
    }

    public static function isAutoScheduleWindowActive(array $cfg, int $month, int $day, Carbon $nowIst): bool
    {
        if (empty($cfg['auto_activate']) || !empty($cfg['manual_override'])) {
            return false;
        }

        $startStr = trim((string) ($cfg['auto_start'] ?? ''));
        $endStr = trim((string) ($cfg['auto_end'] ?? ''));

        if ($startStr === '' && $endStr === '') {
            return (int) $nowIst->month === $month && (int) $nowIst->day === $day;
        }

        try {
            $start = $startStr !== ''
                ? Carbon::parse($startStr, 'Asia/Kolkata')
                : $nowIst->copy()->setMonth($month)->setDay($day)->startOfDay();
            $end = $endStr !== ''
                ? Carbon::parse($endStr, 'Asia/Kolkata')
                : $start->copy()->endOfDay();

            return $nowIst->betweenIncluded($start, $end);
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function resolveNewYearCountdownTarget(array $cfg): string
    {
        $nowIst = Carbon::now('Asia/Kolkata');
        $raw = trim((string) ($cfg['countdown_target'] ?? ''));

        if ($raw !== '') {
            try {
                $parsed = Carbon::parse($raw, 'Asia/Kolkata');
                // Only target a valid non-expired celebration or next Jan 1 if configured target is over 24h in past
                if ($parsed->greaterThan($nowIst->copy()->subDay())) {
                    return $parsed->toIso8601String();
                }
            } catch (\Throwable $e) {
                // Fall through to next upcoming Jan 1 midnight in Asia/Kolkata
            }
        }

        // Next upcoming 1 January 00:00:00 in Asia/Kolkata (never return an expired timestamp)
        if ((int) $nowIst->month === 1 && (int) $nowIst->day === 1) {
            return $nowIst->copy()->startOfDay()->toIso8601String();
        }

        return Carbon::create(((int) $nowIst->year) + 1, 1, 1, 0, 0, 0, 'Asia/Kolkata')->toIso8601String();
    }

    public static function catalogDefinitions(): array
    {
        return [
            'christmas' => [
                'name' => 'Christmas',
                'icon' => '🎄',
                'column' => 'effects',
                'defaults_method' => 'defaultChristmasEffects',
                'default_start' => '2026-12-20',
                'default_end' => '2026-12-31',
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
                'name' => 'New Year',
                'icon' => '🎉',
                'column' => 'new_year_effects',
                'defaults_method' => 'defaultNewYearSettings',
                'default_start' => '2026-01-01',
                'default_end' => '2026-01-10',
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
                'name' => 'Makar Sankranti',
                'icon' => '🪁',
                'column' => 'sankranti_effects',
                'defaults_method' => 'defaultSankrantiSettings',
                'default_start' => '2026-01-13',
                'default_end' => '2026-01-16',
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
                'name' => 'Vasant Panchami',
                'icon' => '🌼',
                'column' => 'vasant_panchami_effects',
                'defaults_method' => 'defaultVasantPanchamiSettings',
                'default_start' => '2026-01-22',
                'default_end' => '2026-01-25',
                'elements' => [
                    ['key' => 'falling_petals', 'title' => 'Floating Flower Petals', 'desc' => 'Show gentle falling yellow and marigold petals.'],
                    ['key' => 'golden_particles', 'title' => 'Golden Particles', 'desc' => 'Show warm golden glowing sparkles across the screen.'],
                    ['key' => 'butterflies', 'title' => 'Butterflies', 'desc' => 'Show fluttering spring butterflies animation.'],
                    ['key' => 'footer_decoration', 'title' => 'Floral Decorations', 'desc' => 'Show yellow & white floral spring corner accents.'],
                    ['key' => 'footer_animation', 'title' => 'Footer Animation', 'desc' => 'Show Saraswati Puja & veena illustration in footer.'],
                ],
            ],
            'maha_shivratri' => [
                'name' => 'Maha Shivratri',
                'icon' => '🔱',
                'column' => 'maha_shivratri_effects',
                'defaults_method' => 'defaultMahaShivratriSettings',
                'default_start' => '2026-02-14',
                'default_end' => '2026-02-17',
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
                'name' => 'Holi',
                'icon' => '🎨',
                'column' => 'holi_effects',
                'defaults_method' => 'defaultHoliSettings',
                'default_start' => '2026-03-02',
                'default_end' => '2026-03-06',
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
                'name' => 'Rath Yatra',
                'icon' => '🛕',
                'column' => 'rath_yatra_effects',
                'defaults_method' => 'defaultRathYatraSettings',
                'default_start' => '2026-07-15',
                'default_end' => '2026-07-18',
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
                'name' => 'Raksha Bandhan',
                'icon' => '🧵',
                'column' => 'raksha_bandhan_effects',
                'defaults_method' => 'defaultRakshaBandhanSettings',
                'default_start' => '2026-08-27',
                'default_end' => '2026-08-30',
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
                'name' => 'Krishna Janmashtami',
                'icon' => '🦚',
                'column' => 'janmashtami_effects',
                'defaults_method' => 'defaultJanmashtamiSettings',
                'default_start' => '2026-09-03',
                'default_end' => '2026-09-06',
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
                'name' => 'Ganesh Chaturthi',
                'icon' => '🐘',
                'column' => 'ganesh_chaturthi_effects',
                'defaults_method' => 'defaultGaneshChaturthiSettings',
                'default_start' => '2026-09-13',
                'default_end' => '2026-09-23',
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
                'name' => 'Navratri',
                'icon' => '💃',
                'column' => 'navratri_effects',
                'defaults_method' => 'defaultNavratriSettings',
                'default_start' => '2026-10-10',
                'default_end' => '2026-10-19',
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
                'name' => 'Dussehra (Vijayadashami)',
                'icon' => '🏹',
                'column' => 'dussehra_effects',
                'defaults_method' => 'defaultDussehraSettings',
                'default_start' => '2026-10-19',
                'default_end' => '2026-10-22',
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
                'name' => 'Diwali',
                'icon' => '🪔',
                'column' => 'diwali_effects',
                'defaults_method' => 'defaultDiwaliSettings',
                'default_start' => '2026-11-06',
                'default_end' => '2026-11-12',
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
                'name' => 'Bhai Dooj',
                'icon' => '🙏',
                'column' => 'bhai_dooj_effects',
                'defaults_method' => 'defaultBhaiDoojSettings',
                'default_start' => '2026-11-10',
                'default_end' => '2026-11-13',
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
                'name' => 'Tulsi Vivah',
                'icon' => '🌿',
                'column' => 'tulsi_vivah_effects',
                'defaults_method' => 'defaultTulsiVivahSettings',
                'default_start' => '2026-11-20',
                'default_end' => '2026-11-23',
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
                'name' => 'Republic Day',
                'icon' => '🇮🇳',
                'column' => 'republic_day_effects',
                'defaults_method' => 'defaultRepublicDaySettings',
                'default_start' => '2026-01-25',
                'default_end' => '2026-01-27',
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
                'name' => 'Independence Day',
                'icon' => '🕊️',
                'column' => 'independence_day_effects',
                'defaults_method' => 'defaultIndependenceDaySettings',
                'default_start' => '2026-08-14',
                'default_end' => '2026-08-16',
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

    public static function ensureSchedulesSeeded(FestivalSetting $setting): void
    {
        if (!Schema::hasTable('festival_schedules')) {
            return;
        }

        $catalog = self::catalogDefinitions();
        $slugMap = [];
        foreach ($catalog as $presetKey => $meta) {
            $slugMap[$presetKey] = str_replace('_', '-', $presetKey);
        }

        // Remove duplicate schedules linked to non-canonical secondary holidays that share preset_key
        $canonicalSlugs = array_values($slugMap);
        $canonicalIds = Festival::whereIn('slug', $canonicalSlugs)->pluck('id')->all();
        if (!empty($canonicalIds)) {
            FestivalSchedule::whereNotIn('festival_id', $canonicalIds)->delete();
        }

        $festivals = Festival::whereIn('slug', $canonicalSlugs)->get()->keyBy('slug');

        foreach ($catalog as $presetKey => $meta) {
            $slug = $slugMap[$presetKey];
            $fest = $festivals->get($slug);
            if (!$fest) {
                continue;
            }
            $existing = FestivalSchedule::where('festival_id', $fest->id)->first();
            if (!$existing) {
                $isActiveFest = ((int) $setting->active_festival_id === (int) $fest->id) && (bool) $setting->animations_enabled;
                FestivalSchedule::create([
                    'festival_id' => $fest->id,
                    'start_date' => $meta['default_start'],
                    'end_date' => $meta['default_end'],
                    'auto_activate' => true,
                    'auto_deactivate' => true,
                    'is_active' => $isActiveFest,
                    'priority' => $isActiveFest ? 100 : 10,
                ]);
            }
        }
    }

    public static function resolveScheduleForDate(string $dateYmd, ?int $preferredFestivalId = null): ?FestivalSchedule
    {
        if (!Schema::hasTable('festival_schedules')) {
            return null;
        }

        $candidates = FestivalSchedule::with('festival')
            ->where('is_active', true)
            ->whereDate('start_date', '<=', $dateYmd)
            ->whereDate('end_date', '>=', $dateYmd)
            ->orderByDesc('priority')
            ->orderByDesc('updated_at')
            ->get()
            ->filter(fn (FestivalSchedule $s) => (bool) $s->festival);

        if ($candidates->isEmpty()) {
            return null;
        }

        if ($preferredFestivalId) {
            $preferred = $candidates->first(fn (FestivalSchedule $s) => (int) $s->festival_id === $preferredFestivalId);
            if ($preferred) {
                return $preferred;
            }
        }

        return $candidates->first();
    }

    public static function getManagerCatalog(?FestivalSetting $setting = null): array
    {
        $setting = $setting ?: self::getSettings();
        self::ensureSchedulesSeeded($setting);

        $catalog = self::catalogDefinitions();
        $slugs = array_map(fn ($k) => str_replace('_', '-', $k), array_keys($catalog));
        $festivals = Festival::whereIn('slug', $slugs)->get()->keyBy('slug');
        $schedules = FestivalSchedule::whereIn('festival_id', $festivals->pluck('id'))
            ->orderByDesc('updated_at')
            ->get()
            ->keyBy('festival_id');

        $result = [];
        $noneFest = self::ensureNoneSeeded();
        $result['none'] = [
            'preset_key' => 'none',
            'festival_id' => $noneFest->id,
            'name' => 'NONE',
            'icon' => '🚫',
            'enabled' => false,
            'start_date' => '',
            'end_date' => '',
            'elements' => [],
            'badge' => [
                'enabled' => false,
                'display_name' => 'NONE',
                'greeting_text' => '',
                'theme' => 'auto',
                'resolved_theme' => 'jisa_brand',
            ],
        ];
        foreach ($catalog as $presetKey => $meta) {
            $slug = str_replace('_', '-', $presetKey);
            $fest = $festivals->get($slug);
            $sched = $fest ? $schedules->get($fest->id) : null;
            $defaultsFn = $meta['defaults_method'];
            $defaults = self::$defaultsFn();
            $col = $meta['column'];
            $raw = is_array($setting->{$col}) ? $setting->{$col} : [];
            $merged = array_merge($defaults, $raw);

            $elements = [];
            foreach ($meta['elements'] as $el) {
                $elements[] = [
                    'key' => $el['key'],
                    'title' => $el['title'],
                    'desc' => $el['desc'],
                    'enabled' => !array_key_exists($el['key'], $merged) || (bool) $merged[$el['key']],
                ];
            }

            $item = [
                'preset_key' => $presetKey,
                'festival_id' => $fest?->id,
                'name' => $meta['name'],
                'icon' => $meta['icon'],
                'enabled' => $sched ? (bool) $sched->is_active : ($presetKey === 'christmas' ? (bool) $setting->animations_enabled : (bool) ($merged['enabled'] ?? false)),
                'start_date' => $sched && $sched->start_date ? $sched->start_date->format('Y-m-d') : $meta['default_start'],
                'end_date' => $sched && $sched->end_date ? $sched->end_date->format('Y-m-d') : $meta['default_end'],
                'elements' => $elements,
                'badge' => self::resolveBadgeForPreset($presetKey, $raw, $meta['name']),
            ];

            if ($presetKey === 'new_year') {
                $nyFwFreq = (string) ($merged['fireworks_frequency'] ?? 'occasional');
                $item['extra'] = [
                    'particle_quantity' => in_array($merged['particle_quantity'] ?? '', ['very_low', 'low', 'medium'], true) ? $merged['particle_quantity'] : 'very_low',
                    'fireworks_intensity' => in_array($merged['fireworks_intensity'] ?? '', ['very_low', 'low', 'medium'], true) ? $merged['fireworks_intensity'] : 'very_low',
                    'fireworks_frequency' => in_array($nyFwFreq, ['occasional', 'normal'], true) ? $nyFwFreq : (($nyFwFreq === 'low' || $nyFwFreq === 'medium') ? 'normal' : 'occasional'),
                    'side_decorations' => !array_key_exists('side_decorations', $merged) || (bool) $merged['side_decorations'],
                    'left_decorations' => !array_key_exists('left_decorations', $merged) || (bool) $merged['left_decorations'],
                    'right_decorations' => !array_key_exists('right_decorations', $merged) || (bool) $merged['right_decorations'],
                    'party_symbols' => !array_key_exists('party_symbols', $merged) || (bool) $merged['party_symbols'],
                    'mobile_decorations' => ($merged['mobile_decorations'] ?? 'minimal') === 'off' ? 'off' : 'minimal',
                    'speed' => in_array($merged['speed'] ?? '', ['slow', 'medium'], true) ? $merged['speed'] : 'slow',
                    'animation_opacity' => max(0.15, min(1.0, (float) ($merged['animation_opacity'] ?? 0.45))),
                    'message_position' => in_array($merged['message_position'] ?? '', ['footer', 'hero', 'both'], true) ? $merged['message_position'] : 'footer',
                    'message_title' => (string) ($merged['message_title'] ?? 'HAPPY NEW YEAR 2027'),
                    'message_subtitle' => (string) ($merged['message_subtitle'] ?? 'Wishing You Happiness, Success & New Beginnings'),
                    'message_gujarati' => (string) ($merged['message_gujarati'] ?? 'નવા વર્ષની હાર્દિક શુભકામનાઓ!'),
                    'show_gujarati' => array_key_exists('show_gujarati', $merged) ? (bool) $merged['show_gujarati'] : true,
                    'countdown_target' => (string) ($merged['countdown_target'] ?? ''),
                    'desktop_enabled' => array_key_exists('desktop_enabled', $merged) ? (bool) $merged['desktop_enabled'] : true,
                    'mobile_enabled' => array_key_exists('mobile_enabled', $merged) ? (bool) $merged['mobile_enabled'] : true,
                ];
            } elseif ($presetKey === 'makar_sankranti') {
                $item['extra'] = [
                    'kite_mode' => in_array($merged['kite_mode'] ?? '', ['static', 'subtle'], true) ? $merged['kite_mode'] : 'static',
                    'kite_movement' => array_key_exists('kite_movement', $merged) ? (bool) $merged['kite_movement'] : false,
                    'desktop_kite_quantity' => in_array($merged['desktop_kite_quantity'] ?? '', ['very_low', 'low', 'medium'], true) ? $merged['desktop_kite_quantity'] : 'low',
                    'mobile_kite_quantity' => in_array($merged['mobile_kite_quantity'] ?? '', ['very_low', 'low', 'medium'], true) ? $merged['mobile_kite_quantity'] : 'very_low',
                    'desktop_enabled' => array_key_exists('desktop_enabled', $merged) ? (bool) $merged['desktop_enabled'] : true,
                    'mobile_enabled' => array_key_exists('mobile_enabled', $merged) ? (bool) $merged['mobile_enabled'] : true,
                ];
            } elseif ($presetKey === 'raksha_bandhan') {
                $item['extra'] = [
                    'rakhi_display' => in_array($merged['rakhi_display'] ?? '', ['static', 'floating'], true) ? $merged['rakhi_display'] : 'static',
                    'flying_rakhi_animation' => array_key_exists('flying_rakhi_animation', $merged) ? (bool) $merged['flying_rakhi_animation'] : false,
                    'rakhi_quantity' => in_array($merged['rakhi_quantity'] ?? '', ['very_low', 'low', 'medium'], true) ? $merged['rakhi_quantity'] : 'low',
                    'rakhi_size' => in_array($merged['rakhi_size'] ?? '', ['small', 'medium', 'large'], true) ? $merged['rakhi_size'] : 'small',
                    'rakhi_visibility' => in_array($merged['rakhi_visibility'] ?? '', ['subtle', 'balanced'], true) ? $merged['rakhi_visibility'] : 'subtle',
                    'desktop_enabled' => array_key_exists('desktop_enabled', $merged) ? (bool) $merged['desktop_enabled'] : true,
                    'mobile_enabled' => array_key_exists('mobile_enabled', $merged) ? (bool) $merged['mobile_enabled'] : true,
                ];
            }

            $result[$presetKey] = $item;
        }

        return $result;
    }

    public static function saveManagerConfig(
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
        $setting = self::getSettings();
        self::ensureSchedulesSeeded($setting);

        if ($presetKey === 'none') {
            $noneFest = self::ensureNoneSeeded();

            $settingUpdates = [
                'active_festival_id' => $noneFest->id,
                'manual_override' => true,
                'animations_enabled' => false,
                'config_version' => ((int) $setting->config_version) + 1,
                'updated_by' => $userId,
            ];

            if (!empty($globalControls)) {
                if (isset($globalControls['particle_density']) && in_array($globalControls['particle_density'], ['very_low', 'low', 'medium'], true)) {
                    $settingUpdates['particle_density'] = $globalControls['particle_density'];
                }
                if (isset($globalControls['animation_intensity']) && in_array($globalControls['animation_intensity'], ['very_low', 'low', 'medium'], true)) {
                    $settingUpdates['animation_intensity'] = $globalControls['animation_intensity'];
                }
                if (isset($globalControls['animation_speed']) && in_array($globalControls['animation_speed'], ['slow', 'normal'], true)) {
                    $settingUpdates['animation_speed'] = $globalControls['animation_speed'];
                }
                if (array_key_exists('show_decorations', $globalControls)) {
                    $settingUpdates['show_decorations'] = (bool) $globalControls['show_decorations'];
                }
                if (isset($globalControls['decorative_motion']) && in_array($globalControls['decorative_motion'], ['static', 'animated'], true)) {
                    $settingUpdates['decorative_motion'] = $globalControls['decorative_motion'];
                }
                if (array_key_exists('allow_over_content', $globalControls)) {
                    $allowOver = (bool) $globalControls['allow_over_content'];
                    $settingUpdates['allow_over_content'] = $allowOver;
                    $settingUpdates['content_protection'] = !$allowOver
                        ? true
                        : (array_key_exists('content_protection', $globalControls) ? (bool) $globalControls['content_protection'] : true);
                } elseif (array_key_exists('content_protection', $globalControls)) {
                    $settingUpdates['content_protection'] = (bool) $globalControls['content_protection'];
                }
                if (isset($globalControls['mobile_animation']) && in_array($globalControls['mobile_animation'], ['minimal', 'off'], true)) {
                    $settingUpdates['mobile_animation_mode'] = $globalControls['mobile_animation'];
                    $settingUpdates['mobile_enabled'] = $globalControls['mobile_animation'] !== 'off';
                }
                if (array_key_exists('reduce_motion_support', $globalControls)) {
                    $settingUpdates['reduce_motion_support'] = (bool) $globalControls['reduce_motion_support'];
                }
            }

            $setting->update($settingUpdates);
            self::clearCache();
            $setting->refresh();

            return [
                'catalog' => self::getManagerCatalog($setting),
                'active' => self::resolveActivePayload(true),
                'global_controls' => self::getGlobalAnimationControls($setting),
                'saved_preset' => 'none',
            ];
        }

        $catalog = self::catalogDefinitions();
        if (!isset($catalog[$presetKey])) {
            throw new \InvalidArgumentException("Unsupported festival preset: {$presetKey}");
        }

        $meta = $catalog[$presetKey];
        $slug = str_replace('_', '-', $presetKey);
        $festival = Festival::where('slug', $slug)->first()
            ?? Festival::where('preset_key', $presetKey)->firstOrFail();

        // Merge ONLY this festival's column; preserve all extra config & all other festivals cleanly
        $col = $meta['column'];
        $defaultsFn = $meta['defaults_method'];
        $defaults = self::$defaultsFn();
        $existingCol = is_array($setting->{$col}) ? $setting->{$col} : [];
        $updatedCol = array_merge($defaults, $existingCol);

        foreach ($meta['elements'] as $el) {
            $k = $el['key'];
            if (array_key_exists($k, $elementStates)) {
                $updatedCol[$k] = (bool) $elementStates[$k];
            }
        }
        if ($presetKey === 'new_year' && !empty($extraOptions)) {
            if (isset($extraOptions['particle_quantity']) && in_array($extraOptions['particle_quantity'], ['very_low', 'low', 'medium'], true)) {
                $updatedCol['particle_quantity'] = $extraOptions['particle_quantity'];
                $updatedCol['particle_intensity'] = $extraOptions['particle_quantity'];
            }
            if (isset($extraOptions['fireworks_intensity']) && in_array($extraOptions['fireworks_intensity'], ['very_low', 'low', 'medium'], true)) {
                $updatedCol['fireworks_intensity'] = $extraOptions['fireworks_intensity'];
            }
            if (isset($extraOptions['fireworks_frequency']) && in_array($extraOptions['fireworks_frequency'], ['occasional', 'normal', 'very_low', 'low', 'medium'], true)) {
                $updatedCol['fireworks_frequency'] = in_array($extraOptions['fireworks_frequency'], ['normal', 'low', 'medium'], true) ? 'normal' : 'occasional';
            }
            if (array_key_exists('side_decorations', $extraOptions)) {
                $updatedCol['side_decorations'] = (bool) $extraOptions['side_decorations'];
            }
            if (array_key_exists('left_decorations', $extraOptions)) {
                $updatedCol['left_decorations'] = (bool) $extraOptions['left_decorations'];
            }
            if (array_key_exists('right_decorations', $extraOptions)) {
                $updatedCol['right_decorations'] = (bool) $extraOptions['right_decorations'];
            }
            if (array_key_exists('party_symbols', $extraOptions)) {
                $updatedCol['party_symbols'] = (bool) $extraOptions['party_symbols'];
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
            if (array_key_exists('message_subtitle', $extraOptions)) {
                $updatedCol['message_subtitle'] = trim((string) $extraOptions['message_subtitle']);
            }
            if (array_key_exists('message_gujarati', $extraOptions)) {
                $updatedCol['message_gujarati'] = trim((string) $extraOptions['message_gujarati']);
            }
            if (array_key_exists('show_gujarati', $extraOptions)) {
                $updatedCol['show_gujarati'] = (bool) $extraOptions['show_gujarati'];
            }
            if (array_key_exists('countdown_target', $extraOptions)) {
                $updatedCol['countdown_target'] = trim((string) $extraOptions['countdown_target']);
            }
            if (array_key_exists('desktop_enabled', $extraOptions)) {
                $updatedCol['desktop_enabled'] = (bool) $extraOptions['desktop_enabled'];
            }
            if (array_key_exists('mobile_enabled', $extraOptions)) {
                $updatedCol['mobile_enabled'] = (bool) $extraOptions['mobile_enabled'];
            }
            $updatedCol['floating_balloons'] = false;
            $updatedCol['decorative_ribbons'] = false;
        } elseif ($presetKey === 'makar_sankranti' && !empty($extraOptions)) {
            if (isset($extraOptions['kite_mode']) && in_array($extraOptions['kite_mode'], ['static', 'subtle'], true)) {
                $updatedCol['kite_mode'] = $extraOptions['kite_mode'];
            }
            if (array_key_exists('kite_movement', $extraOptions)) {
                $updatedCol['kite_movement'] = (bool) $extraOptions['kite_movement'];
            }
            if (isset($extraOptions['desktop_kite_quantity']) && in_array($extraOptions['desktop_kite_quantity'], ['very_low', 'low', 'medium'], true)) {
                $updatedCol['desktop_kite_quantity'] = $extraOptions['desktop_kite_quantity'];
            }
            if (isset($extraOptions['mobile_kite_quantity']) && in_array($extraOptions['mobile_kite_quantity'], ['very_low', 'low', 'medium'], true)) {
                $updatedCol['mobile_kite_quantity'] = $extraOptions['mobile_kite_quantity'];
            }
            if (array_key_exists('desktop_enabled', $extraOptions)) {
                $updatedCol['desktop_enabled'] = (bool) $extraOptions['desktop_enabled'];
            }
            if (array_key_exists('mobile_enabled', $extraOptions)) {
                $updatedCol['mobile_enabled'] = (bool) $extraOptions['mobile_enabled'];
            }
        } elseif ($presetKey === 'raksha_bandhan' && !empty($extraOptions)) {
            if (isset($extraOptions['rakhi_display']) && in_array($extraOptions['rakhi_display'], ['static', 'floating'], true)) {
                $updatedCol['rakhi_display'] = $extraOptions['rakhi_display'];
            }
            if (array_key_exists('flying_rakhi_animation', $extraOptions)) {
                $updatedCol['flying_rakhi_animation'] = (bool) $extraOptions['flying_rakhi_animation'];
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
            if (array_key_exists('desktop_enabled', $extraOptions)) {
                $updatedCol['desktop_enabled'] = (bool) $extraOptions['desktop_enabled'];
            }
            if (array_key_exists('mobile_enabled', $extraOptions)) {
                $updatedCol['mobile_enabled'] = (bool) $extraOptions['mobile_enabled'];
            }
        }
        if (array_key_exists('enabled', $defaults) || $presetKey !== 'christmas') {
            $updatedCol['enabled'] = $enabled;
        }
        if (!empty($badgeOptions)) {
            if (array_key_exists('enabled', $badgeOptions)) {
                $updatedCol['badge_enabled'] = (bool) $badgeOptions['enabled'];
            }
            if (array_key_exists('display_name', $badgeOptions)) {
                $dn = trim((string) $badgeOptions['display_name']);
                if ($dn !== '') {
                    $updatedCol['badge_display_name'] = $dn;
                }
            }
            if (array_key_exists('greeting_text', $badgeOptions)) {
                $gt = trim((string) $badgeOptions['greeting_text']);
                if ($gt !== '') {
                    $updatedCol['badge_greeting'] = $gt;
                    $festival->update(['greeting_badge' => $gt]);
                }
            }
            if (array_key_exists('theme', $badgeOptions)) {
                $updatedCol['badge_theme'] = trim((string) $badgeOptions['theme']) ?: 'auto';
            }
        }
        if (array_key_exists('auto_activate', $updatedCol)) {
            $updatedCol['auto_activate'] = false;
        }
        if (array_key_exists('manual_override', $updatedCol)) {
            $updatedCol['manual_override'] = false;
        }

        // Priority rule on overlap: recently saved active schedule takes priority 100
        if ($enabled) {
            FestivalSchedule::where('festival_id', '!=', $festival->id)->update(['priority' => 10]);
        }

        FestivalSchedule::updateOrCreate(
            ['festival_id' => $festival->id],
            [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'auto_activate' => true,
                'auto_deactivate' => true,
                'is_active' => $enabled,
                'priority' => $enabled ? 100 : 10,
            ]
        );

        $settingUpdates = [
            'active_festival_id' => $festival->id,
            'manual_override' => false,
            'animations_enabled' => $enabled,
            $col => $updatedCol,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => $userId,
        ];

        if (!empty($globalControls)) {
            if (isset($globalControls['particle_density']) && in_array($globalControls['particle_density'], ['very_low', 'low', 'medium'], true)) {
                $settingUpdates['particle_density'] = $globalControls['particle_density'];
            }
            if (isset($globalControls['animation_intensity']) && in_array($globalControls['animation_intensity'], ['very_low', 'low', 'medium'], true)) {
                $settingUpdates['animation_intensity'] = $globalControls['animation_intensity'];
            }
            if (isset($globalControls['animation_speed']) && in_array($globalControls['animation_speed'], ['slow', 'normal'], true)) {
                $settingUpdates['animation_speed'] = $globalControls['animation_speed'];
            }
            if (array_key_exists('show_decorations', $globalControls)) {
                $settingUpdates['show_decorations'] = (bool) $globalControls['show_decorations'];
            }
            if (isset($globalControls['decorative_motion']) && in_array($globalControls['decorative_motion'], ['static', 'animated'], true)) {
                $settingUpdates['decorative_motion'] = $globalControls['decorative_motion'];
            }
            if (array_key_exists('allow_over_content', $globalControls)) {
                $allowOver = (bool) $globalControls['allow_over_content'];
                $settingUpdates['allow_over_content'] = $allowOver;
                $settingUpdates['content_protection'] = !$allowOver
                    ? true
                    : (array_key_exists('content_protection', $globalControls) ? (bool) $globalControls['content_protection'] : true);
            } elseif (array_key_exists('content_protection', $globalControls)) {
                $settingUpdates['content_protection'] = (bool) $globalControls['content_protection'];
            }
            if (isset($globalControls['mobile_animation']) && in_array($globalControls['mobile_animation'], ['minimal', 'off'], true)) {
                $settingUpdates['mobile_animation_mode'] = $globalControls['mobile_animation'];
                $settingUpdates['mobile_enabled'] = $globalControls['mobile_animation'] !== 'off';
            }
            if (array_key_exists('reduce_motion_support', $globalControls)) {
                $settingUpdates['reduce_motion_support'] = (bool) $globalControls['reduce_motion_support'];
            }
        }

        $setting->update($settingUpdates);

        self::clearCache();
        $setting->refresh();

        return [
            'catalog' => self::getManagerCatalog($setting),
            'active' => self::resolveActivePayload(true),
            'global_controls' => self::getGlobalAnimationControls($setting),
            'saved_preset' => $presetKey,
        ];
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_ACTIVE_FESTIVAL);
    }
}
