<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Dashboard'; ?> - CrunchTrack</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/modals.css'); ?>">
    <!-- ALPINE.JS CDN - No jQuery -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>const BASE_PATH = '<?php echo BASE_PATH; ?>';</script>
</head>
<body>
    <?php if (isLoggedIn()): ?>
    <div class="monday-layout">
        <!-- Sidebar -->
        <aside class="monday-sidebar">
            <!-- Sidebar Header -->
            <div class="sidebar-header">
                <a href="<?php echo url('dashboard.php'); ?>" class="sidebar-logo">
                    <div>
                        <span class="sidebar-logo-icon"><i class="fas fa-store" style="color: white;"></i></span>
                        <div class="sidebar-logo-text">CrunchTrack</div>
                        <div class="sidebar-logo-subtitle">Filipino Snacks</div>
                    </div>
                </a>
            </div>
            
            <!-- Sidebar Navigation -->
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-title">Main</div>
                    <a href="<?php echo url('dashboard.php'); ?>" class="monday-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' || strpos($_SERVER['PHP_SELF'], 'dashboard_') !== false ? 'active' : ''; ?>">
                        <span class="nav-item-icon"><i class="fas fa-home"></i></span>
                        <span>Dashboard</span>
                    </a>
                </div>
                
                <?php if (isSuperAdmin()): ?>
                <div class="nav-section">
                    <div class="nav-section-title">Team Management</div>
                    <a href="<?php echo url('users.php'); ?>" class="monday-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                        <span class="nav-item-icon"><i class="fas fa-users"></i></span>
                        <span>Team Members</span>
                    </a>
                </div>
                <?php endif; ?>
                
                <div class="nav-section">
                    <div class="nav-section-title">Products</div>
                    <a href="<?php echo url('products.php'); ?>" class="monday-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>">
                        <span class="nav-item-icon"><i class="fas fa-cookie-bite"></i></span>
                        <span>Snacks Menu</span>
                    </a>
                </div>
                
                <?php if (isAdmin() || isSuperAdmin()): ?>
                <div class="nav-section">
                    <div class="nav-section-title">Sales</div>
                    <a href="<?php echo url('pos.php'); ?>" class="monday-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'pos.php' || basename($_SERVER['PHP_SELF']) == 'pos_alpine.php' ? 'active' : ''; ?>">
                        <span class="nav-item-icon"><i class="fas fa-cash-register"></i></span>
                        <span>Point of Sale</span>
                    </a>
                    <a href="<?php echo url('transactions.php'); ?>" class="monday-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'transactions.php' ? 'active' : ''; ?>">
                        <span class="nav-item-icon"><i class="fas fa-chart-line"></i></span>
                        <span>Transactions & Reports</span>
                    </a>
                </div>
                <?php endif; ?>
            </nav>
            
            <!-- Sidebar Footer -->
            <div class="sidebar-footer">
                <div class="sidebar-user">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr(getCurrentUsername(), 0, 2)); ?>
                    </div>
                    <div class="user-info">
                        <div class="user-name"><?php echo getCurrentUsername(); ?></div>
                        <div class="user-role"><?php echo ucfirst(getCurrentUserRole()); ?></div>
                    </div>
                </div>
                <a href="<?php echo url('logout.php'); ?>" class="monday-btn monday-btn-sm" style="width: 100%; margin-top: 12px; background: linear-gradient(135deg, #CE1126, #A00E1E); color: white; font-weight: 600; border: none;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </aside>
        
        <!-- Main Content Area -->
        <div class="monday-main">
            <!-- Header -->
            <header class="monday-header">
                <div class="header-left">
                    <h1 class="header-title"><?php echo $pageTitle ?? 'Dashboard'; ?></h1>
                </div>
                <div class="header-right">
                    <span class="monday-badge badge-<?php echo getCurrentUserRole() === 'superadmin' ? 'info' : 'success'; ?>">
                        <?php echo getCurrentUserRole() === 'admin' ? 'Cashier/Admin' : ucfirst(getCurrentUserRole()); ?>
                    </span>
                </div>
            </header>
            
            <!-- Content -->
            <main class="monday-content">
                <?php
                $flash = getFlashMessage();
                if ($flash):
                ?>
                <div class="monday-alert alert-<?php echo $flash['type']; ?>" style="margin-bottom: 24px;">
                    <?php echo $flash['message']; ?>
                </div>
                <?php endif; ?>
    <?php else: ?>
    <!-- Login Page Layout -->
    <div class="auth-layout">
    <?php endif; ?>
