<?php
/**
 * 404 Not Found Page
 */

declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Page Not Found – Jisa Decor';
require JISA_ROOT . '/includes/header.php';
?>
<section class="py-5" style="min-height: 45vh; display:flex; align-items:center;">
    <div class="container text-center">
        <div class="mx-auto p-5 rounded-4" style="max-width:560px;background:#FFFCF8;border:1px solid #EBDCCB;box-shadow:0 12px 30px rgba(73,36,15,0.06);">
            <h1 style="font-size:3rem;font-weight:800;color:#F07800;">404</h1>
            <h2 class="h4 fw-bold mb-2" style="color:#211A16;">Page Not Found</h2>
            <p class="text-muted mb-4">The page or product you requested could not be found.</p>
            <a href="<?= e(route_url('/')) ?>" class="btn px-4 py-2 text-white fw-semibold" style="background:#F07800;border-radius:999px;">Back to Home</a>
        </div>
    </div>
</section>
<?php require JISA_ROOT . '/includes/footer.php'; ?>
