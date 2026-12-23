<?php
$dreamSec = ($cmsGlobal['dream_space_banner'] ?? null)
    ?? cms_page_section('global', 'dream_space_banner')
    ?? cms_section('dream_space_banner');
?>
<?php if ($dreamSec && !empty($dreamSec['is_active'])): ?>
<div class="dream_space_section">
    <div class="container">
        <div class="dream_space_banner">
            <svg class="dream_space_curves" viewBox="0 0 1200 240" preserveAspectRatio="none" aria-hidden="true">
                <path d="M 695 240 C 905 230, 1068 145, 1138 0 L 1200 0 L 1200 240 Z" fill="rgba(255, 255, 255, 0.11)" />
                <path d="M 922 240 C 1018 164, 1085 88, 1152 0 L 1200 0 L 1200 240 Z" fill="rgba(255, 255, 255, 0.09)" />
            </svg>

            <div class="dream_space_content">
                <h2 class="dream_space_heading"><?= e(($dreamSec['title'] ?? '') ?: 'Your dream space starts here.') ?></h2>
                <?php if (!empty($dreamSec['subtitle'])): ?>
                    <p class="dream_space_subtitle"><?= e($dreamSec['subtitle']) ?></p>
                <?php endif; ?>
                <?php if (!empty($dreamSec['button_text'])): ?>
                    <a href="<?= e(route_url(($dreamSec['button_url'] ?? '') ?: '/products')) ?>" class="dream_space_btn">
                        <span><?= e($dreamSec['button_text']) ?></span>
                        <svg class="dream_space_btn_arrow" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M3.75 9H14.25M14.25 9L9.75 4.5M14.25 9L9.75 13.5" stroke="#26221F" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
