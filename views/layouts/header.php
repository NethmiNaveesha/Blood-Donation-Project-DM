<?php
$app = require __DIR__ . '/../../config/app.php';
$oracleConn = \App\Database\OracleConnection::getInstance()->getStatus();
$mongoConn = \App\Database\MongoConnection::getInstance()->getStatus();
$currentRoute = $_GET['route'] ?? 'home';
$flashToast = \App\Helpers\Session::getToast();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? $app['app_name']) ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons & FontAwesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Toast Notification Container -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1200;">
    <div id="systemToast" class="toast align-items-center text-white border-0 shadow-lg rounded-3" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2 py-3 px-3">
                <i id="toastIcon" class="fa-solid fa-circle-info fs-4"></i>
                <div>
                    <strong id="toastTitle" class="d-block mb-1">Notification</strong>
                    <span id="toastMessage" class="small">Action completed successfully.</span>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<?php if ($flashToast): ?>
<!-- Server-side Toast Trigger -->
<div id="serverToastData" class="d-none"
     data-type="<?= htmlspecialchars($flashToast['type']) ?>"
     data-title="<?= htmlspecialchars($flashToast['title']) ?>"
     data-message="<?= htmlspecialchars($flashToast['message']) ?>">
</div>
<?php endif; ?>

<!-- Top System Status Bar -->
<div class="system-status-bar py-1 px-3 bg-dark text-white border-bottom border-secondary small">
    <div class="container-fluid d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-danger"><i class="fa-solid fa-graduation-cap me-1"></i> NIBM HDSE 26.1</span>
            <span class="text-secondary">|</span>
            <span class="text-light fw-medium"><i class="fa-solid fa-heart-pulse me-1"></i> Regional Blood Transfusion Network</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <!-- Enterprise Database Status -->
            <div class="d-flex align-items-center gap-1" title="<?= htmlspecialchars($oracleConn['user_friendly_msg'] ?? 'Enterprise Storage') ?>">
                <span class="fw-semibold text-secondary">Enterprise DB:</span>
                <?php if ($oracleConn['connected']): ?>
                    <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="fa-solid fa-circle-check me-1"></i> Operational</span>
                <?php else: ?>
                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle"><i class="fa-solid fa-circle-dot me-1"></i> Standby</span>
                <?php endif; ?>
            </div>
            <!-- Community Database Status -->
            <div class="d-flex align-items-center gap-1" title="<?= htmlspecialchars($mongoConn['user_friendly_msg'] ?? 'Community Storage') ?>">
                <span class="fw-semibold text-secondary">Community DB:</span>
                <?php if ($mongoConn['connected']): ?>
                    <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="fa-solid fa-circle-check me-1"></i> Operational</span>
                <?php else: ?>
                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle"><i class="fa-solid fa-circle-dot me-1"></i> Standby</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Main Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-blood-gradient sticky-top shadow-sm py-2">
    <div class="container-fluid px-4">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.php">
            <span class="brand-icon-box">
                <i class="fa-solid fa-hand-holding-droplet text-danger fs-4"></i>
            </span>
            <div>
                <span class="fs-4 tracking-tight text-white">LifeLine<span class="text-danger-light">Connect</span></span>
                <span class="d-block small text-light opacity-75" style="font-size: 0.65rem; letter-spacing: 1px;">REGIONAL BLOOD BANK NETWORK</span>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 fw-medium gap-1">
                <li class="nav-item">
                    <a class="nav-link <?= $currentRoute === 'home' ? 'active' : '' ?>" href="index.php?route=home">
                        <i class="fa-solid fa-gauge-high me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentRoute === 'donors' ? 'active' : '' ?>" href="index.php?route=donors">
                        <i class="fa-solid fa-users me-1"></i> Donors
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentRoute === 'camps' ? 'active' : '' ?>" href="index.php?route=camps">
                        <i class="fa-solid fa-tent me-1"></i> Camps & Venues
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentRoute === 'inventory' ? 'active' : '' ?>" href="index.php?route=inventory">
                        <i class="fa-solid fa-boxes-stacked me-1"></i> Blood Inventory
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentRoute === 'hospital' ? 'active' : '' ?>" href="index.php?route=hospital">
                        <i class="fa-solid fa-hospital me-1"></i> Hospital Requests
                        <i class="fa-solid fa-hospital me-1"></i> Hospitals & Requests
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentRoute === 'reports' ? 'active' : '' ?>" href="index.php?route=reports">
                        <i class="fa-solid fa-chart-pie me-1"></i> Analytical Reports
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentRoute === 'community' ? 'active' : '' ?>" href="index.php?route=community">
                        <i class="fa-solid fa-comments me-1"></i> Community & Appeals
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="py-4 min-vh-100 bg-surface">
