<?php
$pageTitle = 'Point of Sale (Alpine.js)';
require_once 'includes/db.php';
require_once 'includes/header_alpine.php';
require_once 'classes/Product.php';
require_once 'classes/Order.php';

requireLogin();

$productModel = new Product($pdo);
$orderModel = new Order($pdo);
$products = $productModel->all();

$orderIds = [];
$receiptData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart'])) {
    $cart = json_decode($_POST['cart'], true);
    
    if (!empty($cart)) {
        $pdo->beginTransaction();
        try {
            $tempOrderIds = [];
            $tempReceiptData = [];
            
            foreach ($cart as $item) {
                $product = $productModel->find($item['product_id']);
                
                if (!$product) {
                    throw new Exception('Product not found');
                }
                
                $quantity = (int)$item['quantity'];
                
                if ($quantity <= 0) {
                    throw new Exception('Invalid quantity');
                }
                
                $totalPrice = $product['price'] * $quantity;
                
                $orderModel->create(
                    $item['product_id'],
                    $quantity,
                    $totalPrice,
                    getCurrentUserId(),
                    'Completed'
                );
                
                $lastId = $pdo->lastInsertId();
                $tempOrderIds[] = $lastId;
                
                $tempReceiptData[] = [
                    'product_name' => $product['name'],
                    'quantity' => $quantity,
                    'price' => $product['price'],
                    'total' => $totalPrice
                ];
            }
            $pdo->commit();
            
            $_SESSION['pos_order_ids'] = $tempOrderIds;
            $_SESSION['pos_receipt_data'] = $tempReceiptData;
            
            header('Location: ' . $_SERVER['PHP_SELF'] . '?order_success=1');
            exit;
            
        } catch (Exception $e) {
            $pdo->rollBack();
            error_log('POS Order Error: ' . $e->getMessage());
            setFlashMessage('error', 'Failed to process order.');
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }
    }
}

if (isset($_GET['order_success']) && isset($_SESSION['pos_order_ids'])) {
    $orderIds = $_SESSION['pos_order_ids'];
    $receiptData = $_SESSION['pos_receipt_data'];
    unset($_SESSION['pos_order_ids']);
    unset($_SESSION['pos_receipt_data']);
}
?>

<!-- Alpine.js CDN -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<style>
.pos-hero-banner {
    background: linear-gradient(135deg, #CE1126 0%, #0038A8 100%);
    border-radius: var(--radius-xl);
    padding: 32px;
    margin-bottom: 24px;
    box-shadow: var(--shadow-lg);
}
.pos-hero-title {
    font-size: 32px;
    font-weight: 800;
    color: #FFFFFF;
    margin-bottom: 8px;
}
.pos-hero-subtitle {
    font-size: 16px;
    color: rgba(255, 255, 255, 0.95);
}
.pos-grid {
    display: grid;
    grid-template-columns: 1fr 420px;
    gap: 24px;
}
.pos-products-section, .pos-cart-section {
    background: var(--bg-primary);
    border-radius: var(--radius-xl);
    border: 1px solid var(--border-light);
    padding: 28px;
}
.pos-products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
}
.pos-product-card {
    border: 2px solid var(--border-light);
    border-radius: var(--radius-lg);
    overflow: hidden;
    cursor: pointer;
    transition: all 0.3s ease;
    background: var(--bg-primary);
}
.pos-product-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-lg);
    border-color: var(--filipino-red);
}
.pos-product-img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    background: var(--bg-tertiary);
    display: flex;
    align-items: center;
    justify-content: center;
}
.pos-product-details {
    padding: 16px;
}
.pos-product-name {
    font-weight: 600;
    font-size: 15px;
    margin-bottom: 8px;
    color: var(--text-primary);
}
.pos-product-price {
    font-weight: 700;
    color: var(--filipino-red);
    font-size: 18px;
}
.cart-item {
    padding: 16px;
    background: var(--bg-secondary);
    border-radius: var(--radius-lg);
    margin-bottom: 12px;
    border: 1px solid var(--border-light);
}
.cart-item-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 12px;
}
.cart-item-name {
    font-weight: 600;
    font-size: 14px;
}
.qty-controls {
    display: flex;
    align-items: center;
    gap: 8px;
    background: white;
    border-radius: var(--radius-md);
    padding: 4px 8px;
    border: 1px solid var(--border-color);
}
.qty-btn {
    width: 28px;
    height: 28px;
    border-radius: var(--radius-sm);
    border: none;
    background: var(--filipino-blue);
    color: white;
    cursor: pointer;
    font-size: 16px;
    font-weight: 700;
}
.btn-remove {
    width: 24px;
    height: 24px;
    border-radius: var(--radius-md);
    border: none;
    background: var(--status-danger);
    color: white;
    cursor: pointer;
    font-size: 18px;
}
.cart-total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 24px;
    background: linear-gradient(135deg, rgba(206, 17, 38, 0.12), rgba(0, 56, 168, 0.12));
    border-radius: 16px;
    margin-bottom: 20px;
}
.cart-total-amount {
    font-size: 32px;
    font-weight: 900;
    color: #CE1126;
}
.empty-cart-state {
    text-align: center;
    padding: 64px 24px;
    color: var(--text-tertiary);
}
.toast-container {
    position: fixed;
    bottom: 32px;
    right: 32px;
    z-index: 9999;
}
.toast {
    padding: 16px 24px;
    border-radius: 12px;
    margin-top: 12px;
    color: white;
    font-weight: 600;
    animation: slideIn 0.3s ease;
}
.toast-success { background: linear-gradient(135deg, #10B981, #059669); }
.toast-error { background: linear-gradient(135deg, #EF4444, #DC2626); }
.toast-info { background: linear-gradient(135deg, #3B82F6, #2563EB); }
@keyframes slideIn {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}
.modal-dialog {
    background: white;
    border-radius: 16px;
    padding: 32px;
    max-width: 400px;
    width: 90%;
}
@media (max-width: 1200px) {
    .pos-grid { grid-template-columns: 1fr; }
}
</style>

<!-- ALPINE.JS POS APPLICATION -->
<div x-data="posApp()" x-init="init()">
    
    <div class="pos-hero-banner">
        <h1 class="pos-hero-title">
            <i class="fas fa-cash-register"></i> Point of Sale (Alpine.js)
        </h1>
        <p class="pos-hero-subtitle">
            Select snacks to add to cart, then complete the order
        </p>
    </div>

    <div class="pos-grid">
        <!-- Products Section -->
        <div class="pos-products-section">
            <h3 style="margin-bottom: 20px;"><i class="fas fa-cookie-bite" style="color: var(--filipino-red);"></i> Available Snacks</h3>
            
            <div class="pos-products-grid">
                <?php foreach ($products as $product): ?>
                <!-- ALPINE.JS: x-on:click to add to cart -->
                <div class="pos-product-card" 
                     @click="addToCart(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name'], ENT_QUOTES); ?>', <?php echo $product['price']; ?>)">
                    <div class="pos-product-img">
                        <?php if ($product['image']): ?>
                        <img src="<?php echo asset('uploads/' . $product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width:100%;height:100%;object-fit:cover;">
                        <?php else: ?>
                        <span style="font-size: 56px; opacity: 0.3;">🥨</span>
                        <?php endif; ?>
                    </div>
                    <div class="pos-product-details">
                        <div class="pos-product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                        <div class="pos-product-price"><?php echo formatPrice($product['price']); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Cart Section with Alpine.js Reactivity -->
        <div class="pos-cart-section">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3><i class="fas fa-receipt"></i> Add to Order</h3>
                <!-- ALPINE.JS: x-text for reactive cart count -->
                <span class="monday-badge badge-info" x-text="cart.length + ' items'"></span>
            </div>

            <!-- ALPINE.JS: x-show for conditional rendering -->
            <div class="cart-items-list" style="min-height: 240px; max-height: 400px; overflow-y: auto;">
                
                <!-- Empty State - shown when cart is empty -->
                <div x-show="cart.length === 0" class="empty-cart-state">
                    <div style="font-size: 64px; margin-bottom: 16px; opacity: 0.5;">🛒</div>
                    <p>Cart is empty<br>Click on snacks to add them</p>
                </div>

                <!-- Cart Items - ALPINE.JS: x-for loop -->
                <template x-for="(item, index) in cart" :key="item.product_id">
                    <div class="cart-item">
                        <div class="cart-item-header">
                            <!-- ALPINE.JS: x-text for data binding -->
                            <span class="cart-item-name" x-text="item.name"></span>
                            <!-- ALPINE.JS: @click event handler -->
                            <button class="btn-remove" @click="removeFromCart(index)">&times;</button>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div class="qty-controls">
                                <!-- ALPINE.JS: @click for quantity buttons -->
                                <button class="qty-btn" @click="decreaseQty(index)">−</button>
                                <span style="min-width: 32px; text-align: center; font-weight: 700;" x-text="item.quantity"></span>
                                <button class="qty-btn" @click="increaseQty(index)">+</button>
                            </div>
                            <!-- ALPINE.JS: x-text with computed value -->
                            <span style="font-weight: 700; color: var(--filipino-red);" x-text="'₱' + (item.price * item.quantity).toFixed(2)"></span>
                        </div>
                    </div>
                </template>
            </div>

            <div style="border-top: 2px solid var(--border-light); padding-top: 20px; margin-top: auto;">
                <div class="cart-total-row">
                    <span style="font-weight: 700; text-transform: uppercase;">Total Amount</span>
                    <!-- ALPINE.JS: x-text for reactive total -->
                    <span class="cart-total-amount" x-text="'₱' + getTotal().toFixed(2)"></span>
                </div>

                <form method="POST" id="checkout-form">
                    <input type="hidden" name="cart" id="cart-data">
                    <!-- ALPINE.JS: :disabled binding -->
                    <button type="button" @click="completeOrder()" 
                            :disabled="cart.length === 0"
                            class="monday-btn" 
                            style="width: 100%; margin-bottom: 12px; font-size: 16px; padding: 16px; background: linear-gradient(135deg, #00CA72, #00A85A); color: white;">
                        <i class="fas fa-check-circle"></i> Complete Order
                    </button>
                    <button type="button" @click="clearCart()" 
                            class="monday-btn" 
                            style="width: 100%; font-size: 16px; padding: 16px; background: linear-gradient(135deg, #EF4444, #DC2626); color: white;">
                        <i class="fas fa-trash-alt"></i> Clear Cart
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ALPINE.JS: Toast Notifications with x-show and x-transition -->
    <div class="toast-container">
        <template x-for="toast in toasts" :key="toast.id">
            <div class="toast" :class="'toast-' + toast.type" x-text="toast.message" x-transition></div>
        </template>
    </div>

    <!-- ALPINE.JS: Confirmation Modal with x-show -->
    <div x-show="showModal" x-transition class="modal-overlay" @click.self="showModal = false">
        <div class="modal-dialog">
            <h3 style="margin-bottom: 16px;"><i class="fas fa-check-circle"></i> Confirm Order</h3>
            <p x-html="modalMessage" style="margin-bottom: 24px;"></p>
            <div style="display: flex; gap: 12px;">
                <button @click="showModal = false" class="monday-btn" style="flex: 1; background: #6B7280; color: white; padding: 14px;">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button @click="confirmAction()" class="monday-btn" style="flex: 1; background: linear-gradient(135deg, #00CA72, #00A85A); color: white; padding: 14px;">
                    <i class="fas fa-check"></i> Confirm
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ALPINE.JS APPLICATION SCRIPT -->
<script>
function posApp() {
    return {
        // ALPINE.JS: Reactive data properties
        cart: [],
        toasts: [],
        showModal: false,
        modalMessage: '',
        modalCallback: null,

        init() {
            console.log('Alpine.js POS initialized');
        },

        // ALPINE.JS: Method to add item to cart
        addToCart(productId, productName, productPrice) {
            const existing = this.cart.find(item => item.product_id === productId);
            
            if (existing) {
                existing.quantity++;
            } else {
                this.cart.push({
                    product_id: productId,
                    name: productName,
                    price: parseFloat(productPrice),
                    quantity: 1
                });
            }
            
            this.showToast('success', `✓ ${productName} added to order!`);
        },

        // ALPINE.JS: Method to remove item
        removeFromCart(index) {
            const itemName = this.cart[index].name;
            this.cart.splice(index, 1);
            this.showToast('info', `${itemName} removed from cart`);
        },

        // ALPINE.JS: Quantity control methods
        increaseQty(index) {
            this.cart[index].quantity++;
        },

        decreaseQty(index) {
            if (this.cart[index].quantity > 1) {
                this.cart[index].quantity--;
            } else {
                this.removeFromCart(index);
            }
        },

        // ALPINE.JS: Computed total
        getTotal() {
            return this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        },

        // ALPINE.JS: Clear cart with confirmation
        clearCart() {
            if (this.cart.length === 0) {
                this.showToast('info', 'Cart is already empty');
                return;
            }
            
            this.modalMessage = 'Are you sure you want to clear the entire cart?';
            this.modalCallback = () => {
                this.cart = [];
                this.showToast('info', 'Cart cleared successfully');
            };
            this.showModal = true;
        },

        // ALPINE.JS: Complete order with confirmation
        completeOrder() {
            if (this.cart.length === 0) {
                this.showToast('error', 'Cart is empty');
                return;
            }

            const totalItems = this.cart.reduce((sum, item) => sum + item.quantity, 0);
            const totalAmount = this.getTotal();

            this.modalMessage = `Complete this order?<br><br><strong>${totalItems} item(s)</strong> for <strong>₱${totalAmount.toFixed(2)}</strong>`;
            this.modalCallback = () => {
                const cartData = this.cart.map(item => ({
                    product_id: item.product_id,
                    quantity: item.quantity,
                    total: item.price * item.quantity
                }));
                
                document.getElementById('cart-data').value = JSON.stringify(cartData);
                document.getElementById('checkout-form').submit();
            };
            this.showModal = true;
        },

        // ALPINE.JS: Modal confirmation
        confirmAction() {
            if (this.modalCallback) {
                this.modalCallback();
            }
            this.showModal = false;
        },

        // ALPINE.JS: Toast notification system
        showToast(type, message) {
            const id = Date.now();
            this.toasts.push({ id, type, message });
            
            setTimeout(() => {
                this.toasts = this.toasts.filter(t => t.id !== id);
            }, 3000);
        }
    };
}
</script>

<!-- Receipt Modal -->
<?php if (!empty($orderIds)): ?>
<div id="receiptModal" class="monday-modal" style="display: flex !important; z-index: 99999;">
    <div class="modal-content" style="max-width: 600px; max-height: 90vh; overflow-y: auto; background: white;">
        <div class="modal-header" style="background: linear-gradient(135deg, #CE1126 0%, #0038A8 100%); color: white; padding: 24px; border-radius: 16px 16px 0 0;">
            <h3 style="color: white; margin: 0; font-size: 24px; font-weight: 800;">
                <i class="fas fa-receipt"></i> Order Receipt
            </h3>
            <button class="modal-close" onclick="closeReceipt()" style="color: white; background: rgba(255,255,255,0.2);">&times;</button>
        </div>
        
        <div style="padding: 32px;">
            <div style="text-align: center; margin-bottom: 24px; padding-bottom: 20px; border-bottom: 2px dashed #E2E8F0;">
                <h2 style="font-size: 28px; font-weight: 900; color: #CE1126; margin-bottom: 8px;">CrunchTrack</h2>
                <p style="color: var(--text-secondary); font-size: 14px;">Filipino Snacks Order System</p>
                <p style="color: var(--text-tertiary); font-size: 12px; margin-top: 8px;"><?php echo date('F d, Y g:i A'); ?></p>
            </div>
            
            <table style="width: 100%; margin-bottom: 24px;">
                <thead>
                    <tr style="background: var(--bg-tertiary);">
                        <th style="padding: 12px; text-align: left;">Product</th>
                        <th style="padding: 12px; text-align: center;">Qty</th>
                        <th style="padding: 12px; text-align: right;">Price</th>
                        <th style="padding: 12px; text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $grandTotal = 0;
                    foreach ($receiptData as $item): 
                        $grandTotal += $item['total'];
                    ?>
                    <tr style="border-bottom: 1px solid var(--border-light);">
                        <td style="padding: 12px;"><?php echo htmlspecialchars($item['product_name']); ?></td>
                        <td style="padding: 12px; text-align: center; font-weight: 600;"><?php echo $item['quantity']; ?></td>
                        <td style="padding: 12px; text-align: right;"><?php echo formatPrice($item['price']); ?></td>
                        <td style="padding: 12px; text-align: right; font-weight: 700; color: var(--filipino-red);"><?php echo formatPrice($item['total']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background: rgba(206, 17, 38, 0.1);">
                        <td colspan="3" style="padding: 16px; font-size: 18px; font-weight: 800; text-align: right;">GRAND TOTAL:</td>
                        <td style="padding: 16px; font-size: 24px; font-weight: 900; text-align: right; color: var(--filipino-red);"><?php echo formatPrice($grandTotal); ?></td>
                    </tr>
                </tfoot>
            </table>
            
            <div style="display: flex; gap: 12px;">
                <button onclick="window.print()" class="monday-btn monday-btn-primary" style="flex: 1; padding: 14px;">
                    <i class="fas fa-print"></i> Print
                </button>
                <a href="receipt.php?export=pdf&order_ids=<?php echo implode(',', $orderIds); ?>" class="monday-btn" style="flex: 1; padding: 14px; background: #EF4444; color: white; text-decoration: none; text-align: center;">
                    <i class="fas fa-file-pdf"></i> PDF
                </a>
            </div>
            
            <p style="text-align: center; margin-top: 24px; color: var(--text-tertiary);">Thank you for your purchase!</p>
        </div>
    </div>
</div>
<script>
function closeReceipt() {
    window.location.replace('pos_alpine.php');
}
</script>
<?php endif; ?>

<?php require_once 'includes/footer_alpine.php'; ?>
