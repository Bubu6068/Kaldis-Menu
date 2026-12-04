<?php 
    if (empty($settings)) {
        try {
            $settings = (new \App\Repositories\SettingsRepository())->getAll();
        } catch (\Throwable $e) {
            $settings = [];
        }
    }
    $customLogo = $settings['custom_logo']['value'] ?? ''; 
    $hasCustomLogo = !empty($customLogo) && file_exists(BASE_PATH . '/public/' . ltrim($customLogo, '/'));
    $faviconUrl = $hasCustomLogo ? asset_url($customLogo) : asset_url('assets/images/kaldis-brand-crest.svg');
    $gaEnabled = ($settings['google_analytics_enabled']['value'] ?? '0') === '1';
    $gaId = trim($settings['google_analytics_id']['value'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="theme-color" content="#23160e">
    <title><?= e($title ?? 'Kaldis Coffee PLC — Digital Menu') ?></title>
    <link rel="icon" href="<?= e($faviconUrl) ?>">
    <link rel="apple-touch-icon" href="<?= e($faviconUrl) ?>">

    <?php if ($gaEnabled && !empty($gaId)): ?>
    <!-- Google Analytics (GA4) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= htmlspecialchars($gaId, ENT_QUOTES, 'UTF-8') ?>"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '<?= htmlspecialchars($gaId, ENT_QUOTES, 'UTF-8') ?>', {
        'page_title': <?= json_encode($title ?? 'Kaldis Coffee Digital Menu') ?>,
        'branch_name': <?= json_encode(!empty($branch['name']) ? $branch['name'] : 'All Branches') ?>,
        'branch_code': <?= json_encode(!empty($branch['code']) ? $branch['code'] : 'all') ?>
      });
    </script>
    <?php endif; ?>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom CSS (Cache-busted) -->
    <link href="<?= asset_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="kaldis-app">
    <!-- Header / Brand Navigation (Shown on non-menu pages or when requested) -->
    <?php if (empty($hideBaseHeader)): ?>
    <header class="kaldis-header sticky-top">
        <div class="container py-2">
            <div class="d-flex align-items-center justify-content-between">
                <a href="<?= base_url('menu?change_branch=1') ?>" class="text-decoration-none d-flex align-items-center gap-2">
                    <?php if ($hasCustomLogo): ?>
                        <div class="brand-logo-wrap rounded-circle overflow-hidden shadow-sm d-flex align-items-center justify-content-center bg-transparent" style="width: 44px; height: 44px; border: 2px solid #c69214; padding: 0;">
                            <img src="<?= base_url($customLogo) ?>" alt="Kaldis Logo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                        </div>
                    <?php else: ?>
                        <div class="brand-crest" style="width: 44px; height: 44px;">
                            <i class="bi bi-cup-hot-fill text-gold"></i>
                        </div>
                    <?php endif; ?>
                    <div>
                        <span class="brand-title"><?= e($settings['menu_title']['value'] ?? 'KALDIS COFFEE') ?></span>
                        <span class="brand-tagline d-block"><?= e($settings['menu_subtitle']['value'] ?? 'TRADITION & EXCELLENCE') ?></span>
                    </div>
                </a>

                <div class="d-flex align-items-center gap-2">
                    <?php if (!empty($branch)): ?>
                        <a href="<?= base_url('menu?change_branch=1') ?>" class="badge bg-gold-subtle text-gold-dark d-flex align-items-center gap-1 px-3 py-2 rounded-pill text-decoration-none" title="Change Branch">
                            <i class="bi bi-geo-alt-fill"></i>
                            <span class="fw-semibold"><?= e($branch['name']) ?></span>
                            <i class="bi bi-arrow-repeat ms-1 extra-small"></i>
                        </a>
                    <?php endif; ?>
                    <a href="<?= base_url('feedback' . (!empty($branch) ? '?branch=' . urlencode($branch['code']) : '')) ?>" class="btn btn-outline-gold btn-sm rounded-pill px-3" title="Rate Us & Feedback">
                        <i class="bi bi-chat-heart me-1"></i> Feedback
                    </a>
                </div>
            </div>
        </div>
    </header>
    <?php endif; ?>

    <!-- Main Content Area -->
    <main class="kaldis-main">
        <?= $content ?? '' ?>
    </main>

    <!-- Footer -->
    <footer class="kaldis-footer mt-5 py-4 text-center">
        <div class="container">
            <div class="mb-3">
                <a href="<?= base_url('feedback' . (!empty($branch) ? '?branch=' . urlencode($branch['code']) : '')) ?>" class="btn btn-sm btn-gold rounded-pill px-4 shadow-sm">
                    <i class="bi bi-star-fill me-1"></i> How was your experience? Leave Feedback
                </a>
            </div>
            <?php if ($hasCustomLogo): ?>
                <div class="brand-logo-wrap rounded-circle overflow-hidden shadow-sm mx-auto mb-2 d-flex align-items-center justify-content-center bg-transparent" style="width: 48px; height: 48px; border: 2px solid #c69214; padding: 0;">
                    <img src="<?= base_url($customLogo) ?>" alt="Kaldis Logo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                </div>
            <?php else: ?>
                <div class="brand-crest mx-auto mb-2" style="width: 36px; height: 36px;">
                    <i class="bi bi-cup-hot-fill text-gold" style="font-size: 1.1rem;"></i>
                </div>
            <?php endif; ?>
            <p class="mb-1 fw-semibold text-gold" style="color: var(--kaldis-gold) !important;">Kaldis Coffee PLC</p>
            <p class="small mb-2 text-gold" style="color: var(--kaldis-gold) !important;">Let's meet at Kaldi's &middot; ካልዲስ እንገናኝ</p>
            <p class="extra-small mb-0 text-gold" style="color: var(--kaldis-gold) !important;">&copy; <?= date('Y') ?> Kaldis Coffee PLC. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS (Cache-busted) -->
    <script src="<?= asset_url('assets/js/menu.js') ?>"></script>
</body>
</html>

