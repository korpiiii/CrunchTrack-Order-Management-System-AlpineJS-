<?php
$pageTitle = 'Dashboard';
require_once 'includes/db.php';
require_once 'includes/header.php';
require_once 'classes/User.php';
require_once 'classes/Product.php';
require_once 'classes/Order.php';

requireRole('superadmin');

$userModel = new User($pdo);
$productModel = new Product($pdo);
$orderModel = new Order($pdo);

$totalUsers = count($userModel->all());
$totalProducts = $productModel->getCount();
$totalOrders = $orderModel->getCount();
$totalRevenue = $orderModel->getTotalRevenue();
$todayOrders = $orderModel->getTodayCount();
$recentOrders = $orderModel->getRecent(5);
$topProducts = $productModel->getTopSelling(5);
?>

<style>
.hero-banner {
    background: linear-gradient(135deg, #CE1126 0%, #0038A8 100%);
    padding: 48px;
    border-radius: 20px;
    color: white;
    margin-bottom: 32px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 12px 32px rgba(206, 17, 38, 0.3);
    border: 3px solid rgba(255, 255, 255, 0.2);
}
.hero-banner::before {
    content: '\f54e';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    position: absolute;
    font-size: 200px;
    right: -20px;
    top: -40px;
    opacity: 0.1;
    transform: rotate(-15deg);
}
.hero-content {
    position: relative;
    z-index: 1;
}
.mega-stat {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    padding: 24px;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.2);
    transition: all 0.3s ease;
}
.mega-stat:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.2);
}
.stat-mega-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 32px;
}
.stat-mega-card {
    background: white;
    padding: 32px 24px;
    border-radius: 16px;
    border: 2px solid var(--bg-secondary);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}
.stat-mega-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #CE1126, #0038A8, #FCD116);
}
.stat-mega-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 16px 40px rgba(0,0,0,0.12);
    border-color: var(--filipino-red);
}
.stat-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, rgba(206, 17, 38, 0.1), rgba(0, 56, 168, 0.1));
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 16px;
}
.stat-icon i {
    font-size: 32px;
    background: linear-gradient(135deg, #CE1126, #0038A8);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.stat-value {
    font-size: 42px;
    font-weight: 800;
    color: var(--text-primary);
    margin-bottom: 8px;
}
.stat-label {
    font-size: 14px;
    color: var(--text-secondary);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.activity-item {
    padding: 16px;
    background: var(--bg-primary);
    border-radius: 12px;
    border: 1px solid var(--bg-secondary);
    margin-bottom: 12px;
    transition: all 0.2s ease;
}
.activity-item:hover {
    background: var(--bg-secondary);
    border-color: var(--filipino-red);
    transform: translateX(4px);
}
.product-rank {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 16px;
}
.rank-1 { background: linear-gradient(135deg, #FFD700, #FFA500); color: white; }
.rank-2 { background: linear-gradient(135deg, #C0C0C0, #808080); color: white; }
.rank-3 { background: linear-gradient(135deg, #CD7F32, #8B4513); color: white; }
.rank-other { background: var(--bg-secondary); color: var(--text-secondary); }
</style>

<!-- Hero Banner -->
<div class="hero-banner">
    <div class="hero-content">
        <h1 style="font-size: 36px; font-weight: 800; margin-bottom: 12px;">
            Welcome back, <?php echo getCurrentUsername(); ?>!
        </h1>
        <p style="font-size: 18px; opacity: 0.9; margin-bottom: 32px;">
            Here's what's happening with CrunchTrack today
        </p>
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;">
            <div class="mega-stat">
                <div style="font-size: 13px; opacity: 0.8; margin-bottom: 8px;">TODAY'S ORDERS</div>
                <div style="font-size: 32px; font-weight: 700;"><?php echo $todayOrders; ?></div>
            </div>
            <div class="mega-stat">
                <div style="font-size: 13px; opacity: 0.8; margin-bottom: 8px;">TOTAL REVENUE</div>
                <div style="font-size: 28px; font-weight: 700;"><?php echo formatPrice($totalRevenue); ?></div>
            </div>
            <div class="mega-stat">
                <div style="font-size: 13px; opacity: 0.8; margin-bottom: 8px;">TEAM MEMBERS</div>
                <div style="font-size: 32px; font-weight: 700;"><?php echo $totalUsers; ?></div>
            </div>
            <div class="mega-stat">
                <div style="font-size: 13px; opacity: 0.8; margin-bottom: 8px;">TOTAL ORDERS</div>
                <div style="font-size: 32px; font-weight: 700;"><?php echo $totalOrders; ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Mega Stats Grid -->
<div class="stat-mega-grid">
    <div class="stat-mega-card">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-value"><?php echo $totalUsers; ?></div>
        <div class="stat-label">Team Members</div>
    </div>
    
    <div class="stat-mega-card">
        <div class="stat-icon"><i class="fas fa-cookie-bite"></i></div>
        <div class="stat-value"><?php echo $totalProducts; ?></div>
        <div class="stat-label">Snacks Available</div>
    </div>
    
    <div class="stat-mega-card">
        <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
        <div class="stat-value"><?php echo $totalOrders; ?></div>
        <div class="stat-label">Total Orders</div>
    </div>
    
    <div class="stat-mega-card">
        <div class="stat-icon"><i class="fas fa-peso-sign"></i></div>
        <div class="stat-value" style="font-size: 32px;"><?php echo formatPrice($totalRevenue); ?></div>
        <div class="stat-label">Total Revenue</div>
    </div>
</div>

<!-- Two Column Layout: Top Selling & Recent Orders -->
<div style="display: grid; grid-template-columns: <?php echo $totalOrders > 0 ? '1fr 1fr' : '1fr'; ?>; gap: 28px; margin-bottom: 24px;">
    <!-- Top Selling Snacks -->
    <?php if ($totalOrders > 0): ?>
    <div style="background: linear-gradient(135deg, #FFFFFF 0%, #FFF9E6 100%); border: 2px solid rgba(252, 209, 22, 0.2); border-radius: 24px; padding: 32px; box-shadow: 0 8px 32px rgba(252, 209, 22, 0.15); position: relative; overflow: hidden;">
        <div style="position: absolute; top: -40px; right: -40px; font-size: 180px; opacity: 0.05; color: #FCD116;">
            <i class="fas fa-trophy"></i>
        </div>
        <div style="border-bottom: 3px solid rgba(252, 209, 22, 0.3); padding-bottom: 20px; margin-bottom: 24px; position: relative; z-index: 2;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #FCD116, #F59E0B); border-radius: 14px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(252, 209, 22, 0.3);">
                    <i class="fas fa-trophy" style="font-size: 24px; color: white;"></i>
                </div>
                <div>
                    <h3 style="font-size: 24px; font-weight: 900; margin: 0; background: linear-gradient(135deg, #CE1126, #0038A8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        Top Selling Snacks
                    </h3>
                    <p style="font-size: 14px; color: var(--text-secondary); margin: 0; font-weight: 600;">Best performing products</p>
                </div>
            </div>
        </div>
        <div style="position: relative; z-index: 2;">
            <?php if (empty($topProducts)): ?>
                <div style="text-align: center; padding: 48px 24px; background: rgba(252, 209, 22, 0.05); border-radius: 16px; border: 2px dashed rgba(252, 209, 22, 0.2);">
                    <div style="font-size: 72px; margin-bottom: 16px; opacity: 0.3;">
                        <i class="fas fa-cookie-bite" style="background: linear-gradient(135deg, #FCD116, #F59E0B); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;"></i>
                    </div>
                    <div style="font-size: 16px; color: var(--text-secondary); font-weight: 600;">No products data yet</div>
                </div>
            <?php else: ?>
                <div style="display: grid; gap: 14px; max-height: 520px; overflow-y: auto; padding-right: 8px;">
                    <?php foreach ($topProducts as $index => $product): ?>
                    <div style="display: flex; align-items: center; gap: 18px; padding: 18px; background: <?php echo $index < 3 ? 'linear-gradient(135deg, rgba(252, 209, 22, 0.15), rgba(245, 158, 11, 0.1))' : 'rgba(255, 255, 255, 0.8)'; ?>; border-radius: 16px; border: 2px solid <?php echo $index === 0 ? '#FCD116' : ($index === 1 ? '#F59E0B' : ($index === 2 ? '#CE1126' : 'rgba(252, 209, 22, 0.15)')); ?>; transition: all 0.3s ease; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(252, 209, 22, 0.25)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0, 0, 0, 0.05)'">
                        <div style="width: 52px; height: 52px; background: <?php echo $index === 0 ? 'linear-gradient(135deg, #FCD116, #F59E0B)' : ($index === 1 ? 'linear-gradient(135deg, #F59E0B, #CE1126)' : ($index === 2 ? 'linear-gradient(135deg, #CE1126, #0038A8)' : 'linear-gradient(135deg, #0038A8, #0085FF)')); ?>; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 22px; font-weight: 900; color: white; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); flex-shrink: 0;">
                            #<?php echo $index + 1; ?>
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-weight: 800; font-size: 16px; color: var(--text-primary); margin-bottom: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                <?php echo htmlspecialchars($product['name']); ?>
                            </div>
                            <div style="font-size: 13px; color: var(--text-secondary); font-weight: 600;">
                                <i class="fas fa-peso-sign" style="margin-right: 4px; color: #10B981;"></i>
                                <?php echo formatPrice($product['price']); ?>
                            </div>
                        </div>
                        <div style="text-align: right; flex-shrink: 0;">
                            <div style="font-size: 28px; font-weight: 900; background: linear-gradient(135deg, #10B981, #059669); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; line-height: 1;">
                                <?php echo $product['order_count'] ?? 0; ?>
                            </div>
                            <div style="font-size: 11px; color: var(--text-tertiary); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 4px;">orders</div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Recent Orders -->
    <div style="background: linear-gradient(135deg, #FFFFFF 0%, #F0F9FF 100%); border: 2px solid rgba(0, 133, 255, 0.15); border-radius: 24px; padding: 32px; box-shadow: 0 8px 32px rgba(0, 133, 255, 0.12); position: relative; overflow: hidden;">
        <div style="position: absolute; top: -40px; right: -40px; font-size: 180px; opacity: 0.04; color: #0085FF;">
            <i class="fas fa-receipt"></i>
        </div>
        <div style="border-bottom: 3px solid rgba(0, 133, 255, 0.2); padding-bottom: 20px; margin-bottom: 24px; position: relative; z-index: 2;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #0085FF, #0038A8); border-radius: 14px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(0, 133, 255, 0.3);">
                        <i class="fas fa-receipt" style="font-size: 24px; color: white;"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 24px; font-weight: 900; margin: 0; background: linear-gradient(135deg, #CE1126, #0038A8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                            Recent Orders
                        </h3>
                        <p style="font-size: 14px; color: var(--text-secondary); margin: 0; font-weight: 600;">Latest transactions in the system</p>
                    </div>
                </div>
                <a href="<?php echo BASE_PATH; ?>/transactions.php" style="padding: 10px 20px; background: linear-gradient(135deg, #0085FF, #0038A8); color: white; text-decoration: none; border-radius: 12px; font-size: 13px; font-weight: 700; box-shadow: 0 4px 12px rgba(0, 133, 255, 0.3); transition: all 0.3s ease; display: flex; align-items: center; gap: 6px;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(0, 133, 255, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(0, 133, 255, 0.3)'">
                    View All <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
        <div style="position: relative; z-index: 2;">
            <?php if (empty($recentOrders)): ?>
                <div style="text-align: center; padding: 48px 24px; background: rgba(0, 133, 255, 0.03); border-radius: 16px; border: 2px dashed rgba(0, 133, 255, 0.15);">
                    <div style="font-size: 72px; margin-bottom: 16px; opacity: 0.2;">
                        <i class="far fa-folder-open" style="background: linear-gradient(135deg, #0085FF, #0038A8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;"></i>
                    </div>
                    <div style="font-size: 16px; color: var(--text-secondary); font-weight: 600;">No orders yet</div>
                </div>
            <?php else: ?>
                <div style="display: grid; gap: 14px; max-height: 520px; overflow-y: auto; padding-right: 8px;">
                    <?php foreach ($recentOrders as $order): ?>
                    <div style="padding: 18px; background: rgba(255, 255, 255, 0.8); border-radius: 16px; border: 2px solid rgba(0, 133, 255, 0.1); transition: all 0.3s ease; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);" onmouseover="this.style.transform='translateY(-3px)'; this.style.borderColor='rgba(0, 133, 255, 0.3)'; this.style.boxShadow='0 8px 24px rgba(0, 133, 255, 0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(0, 133, 255, 0.1)'; this.style.boxShadow='0 2px 8px rgba(0, 0, 0, 0.04)'">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                            <div style="flex: 1; min-width: 0;">
                                <div style="font-weight: 800; font-size: 16px; color: var(--text-primary); margin-bottom: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    <?php echo htmlspecialchars($order['product_name'] ?? 'Unknown Product'); ?>
                                </div>
                                <div style="font-size: 13px; color: var(--text-secondary); font-weight: 600;">
                                    <i class="fas fa-user" style="margin-right: 4px; color: #0085FF;"></i>
                                    <?php echo htmlspecialchars($order['ordered_by_name'] ?? 'Unknown'); ?> • 
                                    <i class="fas fa-boxes" style="margin-left: 6px; margin-right: 4px; color: #F59E0B;"></i>
                                    Qty: <?php echo $order['quantity']; ?>
                                </div>
                            </div>
                            <div style="text-align: right; margin-left: 16px; flex-shrink: 0;">
                                <div style="font-size: 22px; font-weight: 900; background: linear-gradient(135deg, #CE1126, #0038A8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 6px;">
                                    <?php echo formatPrice($order['total_price']); ?>
                                </div>
                                <span style="padding: 6px 14px; background: <?php echo $order['status'] === 'Completed' ? 'linear-gradient(135deg, #10B981, #059669)' : ($order['status'] === 'Pending' ? 'linear-gradient(135deg, #F59E0B, #D97706)' : 'linear-gradient(135deg, #EF4444, #DC2626)'); ?>; color: white; border-radius: 8px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);">
                                    <?php echo $order['status']; ?>
                                </span>
                            </div>
                        </div>
                        <div style="padding-top: 12px; border-top: 1px solid rgba(0, 0, 0, 0.05);">
                            <div style="font-size: 12px; color: var(--text-tertiary); font-weight: 600;">
                                <i class="far fa-calendar" style="margin-right: 6px; color: #0085FF;"></i>
                                <?php echo formatDate($order['date_ordered']); ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
