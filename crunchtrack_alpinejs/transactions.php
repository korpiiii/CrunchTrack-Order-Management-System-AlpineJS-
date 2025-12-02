<?php
// PDF Export - MUST BE BEFORE ANY OUTPUT
if (isset($_GET['export']) && $_GET['export'] === 'pdf') {
    require_once 'includes/db.php';
    require_once 'includes/auth.php';
    require_once 'classes/Order.php';
    
    requireLogin();
    
    $orderModel = new Order($pdo);
    $startDate = $_GET['start_date'] ?? '';
    $endDate = $_GET['end_date'] ?? '';
    
    if ($startDate && $endDate) {
        $orders = isSuperAdmin() 
            ? $orderModel->getByDateRange($startDate, $endDate) 
            : $orderModel->getByDateRangeForUser(getCurrentUserId(), $startDate, $endDate);
    } else {
        $orders = isSuperAdmin() ? $orderModel->all() : $orderModel->getOrdersByUser(getCurrentUserId());
    }
    
    require_once 'vendor/fpdf/fpdf.php';
    
    $pdf = new FPDF();
    $pdf->AddPage();
    
    $pdf->SetFont('Arial', 'B', 18);
    $pdf->SetTextColor(206, 17, 38);
    $pdf->Cell(0, 12, 'CrunchTrack Transaction Report', 0, 1, 'C');
    
    if ($startDate && $endDate) {
        $pdf->SetFont('Arial', '', 11);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Cell(0, 8, "Period: $startDate to $endDate", 0, 1, 'C');
    }
    
    $pdf->Ln(5);
    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFillColor(206, 17, 38);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(15, 8, 'ID', 1, 0, 'C', true);
    $pdf->Cell(45, 8, 'Product', 1, 0, 'C', true);
    $pdf->Cell(15, 8, 'Qty', 1, 0, 'C', true);
    $pdf->Cell(30, 8, 'Total (PHP)', 1, 0, 'C', true);
    $pdf->Cell(30, 8, 'Cashier', 1, 0, 'C', true);
    $pdf->Cell(55, 8, 'Date & Time', 1, 1, 'C', true);
    
    $pdf->SetFont('Arial', '', 9);
    $pdf->SetTextColor(0, 0, 0);
    $grandTotal = 0;
    
    foreach ($orders as $order) {
        $pdf->Cell(15, 7, '#'.$order['id'], 1, 0, 'C');
        $pdf->Cell(45, 7, substr($order['product_name'] ?? 'N/A', 0, 20), 1);
        $pdf->Cell(15, 7, $order['quantity'], 1, 0, 'C');
        $pdf->Cell(30, 7, 'P'.number_format($order['total_price'], 2), 1, 0, 'R');
        $pdf->Cell(30, 7, substr($order['ordered_by_name'] ?? 'Unknown', 0, 13), 1);
        $pdf->Cell(55, 7, date('M d, Y g:i A', strtotime($order['date_ordered'])), 1, 1);
        $grandTotal += $order['total_price'];
    }
    
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->SetFillColor(0, 56, 168);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(105, 10, 'GRAND TOTAL:', 1, 0, 'R', true);
    $pdf->Cell(85, 10, 'PHP '.number_format($grandTotal, 2), 1, 1, 'R', true);
    
    $pdf->Output('D', 'crunchtrack_report_'.date('Y-m-d').'.pdf');
    exit;
}

$pageTitle = 'Transactions & Reports';
require_once 'includes/db.php';
require_once 'includes/header.php';
require_once 'classes/Order.php';

requireLogin();

$orderModel = new Order($pdo);

$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';

if ($startDate && $endDate) {
    $orders = isSuperAdmin() 
        ? $orderModel->getByDateRange($startDate, $endDate) 
        : $orderModel->getByDateRangeForUser(getCurrentUserId(), $startDate, $endDate);
} else {
    $orders = isSuperAdmin() ? $orderModel->all() : $orderModel->getOrdersByUser(getCurrentUserId());
}

$grandTotal = array_sum(array_column($orders, 'total_price'));
$completedOrders = count(array_filter($orders, fn($o) => strtolower($o['status']) === 'completed'));

// Calculate today's sales
$today = date('Y-m-d');
$todayOrders = array_filter($orders, function($o) use ($today) {
    return date('Y-m-d', strtotime($o['date_ordered'])) === $today;
});
$todaysSales = array_sum(array_column($todayOrders, 'total_price'));
?>

<style>
.transactions-hero {
    background: linear-gradient(135deg, #CE1126 0%, #0038A8 100%);
    padding: 40px 48px;
    border-radius: 20px;
    color: white;
    margin-bottom: 32px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 12px 32px rgba(206, 17, 38, 0.3);
}

.transactions-hero::before {
    content: '\f201';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    position: absolute;
    font-size: 200px;
    right: -30px;
    top: -50px;
    opacity: 0.1;
    transform: rotate(-15deg);
}

.transactions-hero-content {
    position: relative;
    z-index: 2;
}

.stats-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    margin-bottom: 32px;
}

.stat-card {
    background: white;
    padding: 28px;
    border-radius: 16px;
    border: 2px solid var(--border-light);
    box-shadow: var(--shadow-sm);
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
}

.stat-icon {
    font-size: 48px;
    margin-bottom: 16px;
    display: block;
}

.stat-value {
    font-size: 36px;
    font-weight: 800;
    margin-bottom: 8px;
    background: linear-gradient(135deg, #CE1126, #0038A8);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.stat-label {
    font-size: 14px;
    color: var(--text-secondary);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.filter-card {
    background: white;
    padding: 32px;
    border-radius: 16px;
    border: 2px solid var(--border-light);
    box-shadow: var(--shadow-sm);
    margin-bottom: 32px;
}

.filter-form {
    display: grid;
    grid-template-columns: 1fr 1fr auto auto;
    gap: 16px;
    align-items: end;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-label {
    font-weight: 600;
    font-size: 14px;
    color: var(--text-primary);
    margin-bottom: 8px;
}

.form-input {
    padding: 12px 16px;
    font-size: 15px;
    border: 2px solid var(--border-light);
    border-radius: 12px;
    background: white;
    transition: all 0.3s ease;
    font-family: inherit;
}

.form-input:focus {
    outline: none;
    border-color: #0085FF;
    box-shadow: 0 0 0 4px rgba(0, 133, 255, 0.1);
}

.orders-table-card {
    background: white;
    border-radius: 16px;
    border: 2px solid var(--border-light);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
}

.table-header {
    padding: 24px 32px;
    background: linear-gradient(135deg, rgba(206, 17, 38, 0.08) 0%, rgba(0, 56, 168, 0.08) 100%);
    border-bottom: 2px solid var(--border-light);
}

.table-title {
    font-size: 20px;
    font-weight: 700;
    color: var(--text-primary);
}

.orders-table {
    width: 100%;
    border-collapse: collapse;
}

.orders-table thead tr {
    background: var(--bg-tertiary);
    border-bottom: 2px solid var(--border-light);
}

.orders-table th {
    padding: 16px 20px;
    text-align: left;
    font-weight: 700;
    font-size: 13px;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.orders-table tbody tr {
    border-bottom: 1px solid var(--border-light);
    transition: background-color 0.2s ease;
}

.orders-table tbody tr:hover {
    background: var(--bg-secondary);
}

.orders-table tbody tr:last-child {
    border-bottom: none;
}

.orders-table td {
    padding: 16px 20px;
    font-size: 14px;
    color: var(--text-primary);
}

.grand-total-row {
    background: linear-gradient(135deg, rgba(206, 17, 38, 0.12) 0%, rgba(0, 56, 168, 0.12) 100%) !important;
    border-top: 3px solid #CE1126 !important;
}

.grand-total-row td {
    font-weight: 800;
    font-size: 18px;
    padding: 20px !important;
}

.grand-total-amount {
    color: #CE1126;
    font-size: 24px;
}

.empty-state {
    text-align: center;
    padding: 80px 40px;
}

.empty-state-icon {
    font-size: 80px;
    margin-bottom: 24px;
    opacity: 0.3;
}

.empty-state-title {
    font-size: 24px;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 12px;
}

.empty-state-description {
    font-size: 16px;
    color: var(--text-secondary);
    margin-bottom: 32px;
}
</style>

<div class="transactions-hero">
    <div class="transactions-hero-content">
        <h1 style="font-size: 32px; font-weight: 800; margin-bottom: 8px;">
            <i class="fas fa-chart-line"></i> Transactions & Reports
        </h1>
        <p style="font-size: 16px; opacity: 0.95; margin: 0;">
            View order history, generate reports, and export to PDF
        </p>
    </div>
</div>

<div class="stats-row">
    <div class="stat-card">
        <span class="stat-icon" style="color: #00CA72;"><i class="fas fa-check-circle"></i></span>
        <div class="stat-value"><?php echo $completedOrders; ?></div>
        <div class="stat-label">Completed Orders</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon" style="color: #0038A8;"><i class="fas fa-calendar-day"></i></span>
        <div class="stat-value"><?php echo formatPrice($todaysSales); ?></div>
        <div class="stat-label">Today's Sales</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon" style="color: #CE1126;"><i class="fas fa-peso-sign"></i></span>
        <div class="stat-value"><?php echo formatPrice($grandTotal); ?></div>
        <div class="stat-label">Total Revenue</div>
    </div>
</div>

<div class="filter-card">
    <form method="GET" action="" class="filter-form">
        <div class="form-group">
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-input" value="<?php echo htmlspecialchars($startDate); ?>">
        </div>
        
        <div class="form-group">
            <label class="form-label">End Date</label>
            <input type="date" name="end_date" class="form-input" value="<?php echo htmlspecialchars($endDate); ?>">
        </div>
        
        <button type="submit" class="monday-btn monday-btn-primary" style="padding: 12px 24px; height: 48px;">
            <i class="fas fa-filter"></i> Filter
        </button>
        
        <a href="?export=pdf<?php echo $startDate && $endDate ? "&start_date=$startDate&end_date=$endDate" : ''; ?>" 
           class="monday-btn" 
           style="padding: 12px 24px; height: 48px; background: linear-gradient(135deg, #EF4444, #DC2626); color: white; font-weight: 600; text-decoration: none;">
            <i class="fas fa-file-pdf"></i> Export PDF
        </a>
    </form>
</div>

<div class="orders-table-card">
    <div class="table-header">
        <h2 class="table-title">
            <i class="fas fa-list"></i> Order History
            <?php if ($startDate && $endDate): ?>
            <span style="font-size: 14px; font-weight: 500; color: var(--text-secondary);">
                (<?php echo date('M d, Y', strtotime($startDate)); ?> - <?php echo date('M d, Y', strtotime($endDate)); ?>)
            </span>
            <?php endif; ?>
        </h2>
    </div>
    
    <?php if (empty($orders)): ?>
    <div class="empty-state">
        <div class="empty-state-icon">📋</div>
        <h3 class="empty-state-title">No Orders Found</h3>
        <p class="empty-state-description">
            <?php echo $startDate && $endDate ? 'No orders found for the selected date range.' : 'Start making sales to see order history here.'; ?>
        </p>
        <?php if ($startDate && $endDate): ?>
        <a href="<?php echo BASE_PATH; ?>/transactions.php" class="monday-btn monday-btn-primary">
            <i class="fas fa-refresh"></i> View All Orders
        </a>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <table class="orders-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Cashier</th>
                <th>Status</th>
                <th>Date</th>
                <?php if (isSuperAdmin()): ?>
                <th>Actions</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><strong>#<?php echo $order['id']; ?></strong></td>
                <td><?php echo htmlspecialchars($order['product_name'] ?? 'N/A'); ?></td>
                <td><?php echo $order['quantity']; ?></td>
                <td style="font-weight: 700; color: #CE1126;"><?php echo formatPrice($order['total_price']); ?></td>
                <td><?php echo htmlspecialchars($order['ordered_by_name'] ?? 'Unknown'); ?></td>
                <td>
                    <?php
                    $statusClass = strtolower($order['status']) === 'completed' ? 'badge-success' : 
                                  (strtolower($order['status']) === 'pending' ? 'badge-warning' : 'badge-danger');
                    ?>
                    <span class="monday-badge <?php echo $statusClass; ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                </td>
                <td><?php echo date('M d, Y g:i A', strtotime($order['date_ordered'])); ?></td>
                <?php if (isSuperAdmin()): ?>
                <td>
                    <button onclick="confirmDeleteOrder(<?php echo $order['id']; ?>)" class="monday-btn monday-btn-sm" style="background: #EF4444; color: white; padding: 6px 12px;">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
            <tr class="grand-total-row">
                <td colspan="3" style="text-align: right;">GRAND TOTAL:</td>
                <td colspan="<?php echo isSuperAdmin() ? '5' : '4'; ?>" class="grand-total-amount"><?php echo formatPrice($grandTotal); ?></td>
            </tr>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<script>
function confirmDeleteOrder(orderId) {
    if (confirm('Are you sure you want to delete this order? This action cannot be undone!')) {
        deleteOrder(orderId);
    }
}

function deleteOrder(orderId) {
    const formData = new FormData();
    formData.append('order_id', orderId);
    
    fetch(BASE_PATH + '/actions/delete_order.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Order deleted successfully!');
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error deleting order: ' + error);
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>
