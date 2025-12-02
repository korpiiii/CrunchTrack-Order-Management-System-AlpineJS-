<?php
// Receipt PDF Export
if (isset($_GET['export']) && $_GET['export'] === 'pdf' && isset($_GET['order_ids'])) {
    require_once 'includes/db.php';
    require_once 'includes/auth.php';
    require_once 'classes/Order.php';
    
    requireLogin();
    
    $orderModel = new Order($pdo);
    $orderIds = explode(',', $_GET['order_ids']);
    
    $orders = [];
    foreach ($orderIds as $orderId) {
        $order = $orderModel->find($orderId);
        if ($order) {
            $orders[] = $order;
        }
    }
    
    if (empty($orders)) {
        die('No orders found');
    }
    
    require_once 'vendor/fpdf/fpdf.php';
    
    $pdf = new FPDF();
    $pdf->AddPage();
    
    // Header with Filipino colors
    $pdf->SetFillColor(206, 17, 38);
    $pdf->Rect(0, 0, 210, 35, 'F');
    
    $pdf->SetFont('Arial', 'B', 24);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(0, 15, 'CrunchTrack', 0, 1, 'C');
    
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 8, 'Filipino Snacks Order Receipt', 0, 1, 'C');
    
    $pdf->Ln(10);
    
    // Receipt Info
    $pdf->SetFont('Arial', '', 11);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Cell(0, 8, 'Date: ' . date('F d, Y g:i A'), 0, 1);
    $pdf->Cell(0, 8, 'Cashier: ' . ($orders[0]['ordered_by_name'] ?? 'Unknown'), 0, 1);
    $pdf->Cell(0, 8, 'Receipt #: ' . implode(', ', array_column($orders, 'id')), 0, 1);
    
    $pdf->Ln(5);
    
    // Table Header
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFillColor(0, 56, 168);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(90, 8, 'Product', 1, 0, 'L', true);
    $pdf->Cell(30, 8, 'Quantity', 1, 0, 'C', true);
    $pdf->Cell(35, 8, 'Price', 1, 0, 'R', true);
    $pdf->Cell(35, 8, 'Total', 1, 1, 'R', true);
    
    // Order Items
    $pdf->SetFont('Arial', '', 10);
    $pdf->SetTextColor(0, 0, 0);
    $grandTotal = 0;
    
    foreach ($orders as $order) {
        $pdf->Cell(90, 7, substr($order['product_name'] ?? 'N/A', 0, 35), 1, 0, 'L');
        $pdf->Cell(30, 7, $order['quantity'], 1, 0, 'C');
        $pdf->Cell(35, 7, 'P' . number_format($order['product_price'], 2), 1, 0, 'R');
        $pdf->Cell(35, 7, 'P' . number_format($order['total_price'], 2), 1, 1, 'R');
        $grandTotal += $order['total_price'];
    }
    
    // Grand Total
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetFillColor(206, 17, 38);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(155, 10, 'GRAND TOTAL:', 1, 0, 'R', true);
    $pdf->Cell(35, 10, 'PHP ' . number_format($grandTotal, 2), 1, 1, 'R', true);
    
    $pdf->Ln(10);
    
    // Footer
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->SetTextColor(100, 100, 100);
    $pdf->Cell(0, 6, 'Thank you for your purchase!', 0, 1, 'C');
    $pdf->Cell(0, 6, 'CrunchTrack - Filipino Snacks Management System', 0, 1, 'C');
    
    $pdf->Output('D', 'receipt_' . date('Y-m-d_His') . '.pdf');
    exit;
}
?>
