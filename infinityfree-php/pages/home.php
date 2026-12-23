<?php
/**
 * Public Homepage (/)
 */

declare(strict_types=1);

$banners = db_all('SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order ASC, id DESC');
$homeSections = cms_home_sections();
$testimonials = cms_testimonials();
$cms = cms_settings();
$cmsPages = cms_pages();
$cmsGlobal = cms_page_sections('global');

$homePage = $cmsPages['home'] ?? null;
$pageTitle = (!empty($homePage['meta_title']) ? $homePage['meta_title'] : null)
    ?? ($cms['seo_default_title'] ?? 'Jisa Decor – Premium Furniture Manufacturer | Sainath Wood Furniture');
$metaDescription = (!empty($homePage['meta_description']) ? $homePage['meta_description'] : null)
    ?? ($cms['seo_default_description'] ?? '');
$metaKeywords = (!empty($homePage['meta_keywords']) ? $homePage['meta_keywords'] : null)
    ?? ($cms['seo_default_keywords'] ?? '');

$orderedSections = array_values(array_filter(
    $homeSections,
    static fn ($sec) => !empty($sec['is_active']) && ($sec['section_key'] ?? '') !== 'dream_space_banner'
));
usort($orderedSections, static fn ($a, $b) => ((int) ($a['sort_order'] ?? 0)) <=> ((int) ($b['sort_order'] ?? 0)));

require JISA_ROOT . '/includes/header.php';
?>
<section>
    <?php foreach ($orderedSections as $section): ?>
        <?php switch ($section['section_key']):
            case 'hero_banner': ?>
                <div class="hero_clone_section">
                    <div class="xmas-hero-sparkles" id="jisaFestHeroSparkles" aria-hidden="true"></div>

                    <div class="container">
                        <div class="hero_clone_text">
                            <div id="jisaFestHeroBadge" aria-hidden="true"></div>
                            <?php if (!empty($section['eyebrow'])): ?>
                                <p class="hero_clone_eyebrow"><?= e($section['eyebrow']) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($section['title'])): ?>
                                <h1 class="hero_clone_title"><?= e($section['title']) ?></h1>
                            <?php endif; ?>
                            <?php if (!empty($section['subtitle'])): ?>
                                <p class="hero_clone_subtitle"><?= e($section['subtitle']) ?></p>
                            <?php endif; ?>
                        </div>

                        <?php
                        $heroSlides = array_slice($banners, 0, 12);
                        if (!empty($section['video_path']) || !empty($section['image_path'])) {
                            $cmsLeadSlide = [
                                'image_path'        => $section['image_path'],
                                'mobile_image_path' => $section['mobile_image_path'] ?? null,
                                'video_path'        => $section['video_path'] ?? null,
                                'title'             => ($section['image_alt'] ?? '') ?: (($section['title'] ?? '') ?: 'Jisa Decor Hero'),
                            ];
                            if (empty($heroSlides)) {
                                $heroSlides = [$cmsLeadSlide];
                            } elseif (!empty($section['video_path']) || (!empty($section['image_path']) && $section['image_path'] !== 'assets/images/banners/hero-living-room.jpg')) {
                                $heroSlides = array_slice(array_merge([$cmsLeadSlide], $heroSlides), 0, 6);
                            }
                        }
                        if (empty($heroSlides)) {
                            $heroSlides = [
                                ['image_path' => 'assets/images/banners/hero-living-room.jpg', 'mobile_image_path' => null, 'video_path' => null, 'title' => 'Luxury Living Room Sofa'],
                                ['image_path' => 'assets/images/banners/banner-big-img2.jpg', 'mobile_image_path' => null, 'video_path' => null, 'title' => 'Premium Sofa Collections'],
                                ['image_path' => 'assets/images/banners/banner-big-img1.jpg', 'mobile_image_path' => null, 'video_path' => null, 'title' => 'Crafted Bedroom Collections'],
                            ];
                        }
                        ?>

                        <div class="hero_clone_slider_wrap" id="heroCloneSlider">
                            <div class="hero_clone_track">
                                <?php foreach ($heroSlides as $idx => $slide): ?>
                                    <div class="hero_clone_slide <?= $idx === 0 ? 'is-active' : '' ?>">
                                        <?php if (!empty($slide['video_path']) && is_file(JISA_ROOT . '/' . ltrim($slide['video_path'], '/'))): ?>
                                            <video autoplay muted loop playsinline style="width:100%;height:100%;object-fit:cover;">
                                                <source src="<?= e(asset_url($slide['video_path'])) ?>">
                                            </video>
                                        <?php elseif (!empty($slide['mobile_image_path']) && is_file(JISA_ROOT . '/' . ltrim($slide['mobile_image_path'], '/'))): ?>
                                            <picture>
                                                <source media="(max-width: 767.98px)" srcset="<?= e(cms_asset_url($slide['mobile_image_path'])) ?>">
                                                <img src="<?= e(cms_asset_url($slide['image_path'] ?? '', 'assets/images/banners/hero-living-room.jpg')) ?>" alt="<?= e($slide['title'] ?? 'Jisa Decor') ?>">
                                            </picture>
                                        <?php else: ?>
                                            <img src="<?= e(cms_asset_url($slide['image_path'] ?? '', 'assets/images/banners/hero-living-room.jpg')) ?>" alt="<?= e($slide['title'] ?? 'Jisa Decor') ?>">
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="hero_clone_dots" role="tablist" aria-label="Hero slider navigation">
                                <?php foreach ($heroSlides as $idx => $slide): ?>
                                    <button
                                        type="button"
                                        class="hero_clone_dot <?= $idx === 0 ? 'is-active' : '' ?>"
                                        data-slide="<?= (int) $idx ?>"
                                        aria-label="Go to slide <?= (int) ($idx + 1) ?>"
                                        aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>"
                                    ></button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <div id="jisaFestHeroCornerLeft" class="fest-corner-deco fest-corner-deco--hero-left" aria-hidden="true"></div>
                    <div id="jisaFestHeroCornerRight" class="fest-corner-deco fest-corner-deco--hero-right" aria-hidden="true"></div>
                </div>
                <?php break;

            case 'discover_collection':
                require JISA_ROOT . '/includes/partials/home-discover-collection.php';
                break;

            case 'explore_categories':
                require JISA_ROOT . '/includes/partials/home-explore-categories.php';
                break;

            case 'signature_collection': ?>
                <div id="jisaFestDividerLights" aria-hidden="true"></div>
                <?php require JISA_ROOT . '/includes/partials/home-signature-collection.php';
                break;

            case 'about_jisa':
                require JISA_ROOT . '/includes/partials/home-about-detail.php';
                break;

            case 'why_choose_us':
                require JISA_ROOT . '/includes/partials/home-why-choose-us.php';
                break;

            case 'download_catalogue':
                require JISA_ROOT . '/includes/partials/home-catalogue-showcase.php';
                break;

            case 'testimonials':
                require JISA_ROOT . '/includes/partials/home-testimonials.php';
                break;

            default:
                if (str_starts_with((string) ($section['section_key'] ?? ''), 'signature_collection_')) {
                    require JISA_ROOT . '/includes/partials/home-signature-collection.php';
                }
                break;
        endswitch; ?>
    <?php endforeach; ?>
</section>
<?php require JISA_ROOT . '/includes/footer.php'; ?>
