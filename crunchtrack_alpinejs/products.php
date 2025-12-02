<?php
$pageTitle = 'Snacks Menu';
require_once 'includes/db.php';
require_once 'includes/header.php';
require_once 'classes/Product.php';

requireLogin();

$productModel = new Product($pdo);
$products = $productModel->all();
?>

<style>
.products-hero {
    background: linear-gradient(135deg, #CE1126 0%, #0038A8 100%);
    padding: 40px 48px;
    border-radius: 20px;
    color: white;
    margin-bottom: 32px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 12px 32px rgba(206, 17, 38, 0.3);
}
.products-hero::before {
    content: '\f563';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    position: absolute;
    font-size: 180px;
    right: -20px;
    top: -30px;
    opacity: 0.1;
    transform: rotate(-15deg);
}
.products-hero-content {
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
</style>

<!-- Hero Banner -->
<div class="products-hero">
    <div class="products-hero-content">
        <div>
            <h1 style="font-size: 32px; font-weight: 800; margin-bottom: 8px;">
                <i class="fas fa-cookie-bite"></i> Snacks Menu
            </h1>
            <p style="font-size: 16px; opacity: 0.9;">
                Manage your Filipino snack products
            </p>
        </div>
        <button onclick="openAddProductModal()" class="monday-btn" style="background: white; color: var(--filipino-red); padding: 14px 28px; font-size: 16px; font-weight: 700; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.2); cursor: pointer;">
            <i class="fas fa-plus"></i> Add New Snack
        </button>
    </div>
</div>

<?php if (empty($products)): ?>
<!-- Empty State -->
<div class="empty-state">
    <div class="empty-state-icon"><i class="fas fa-cookie-bite"></i></div>
    <h3 class="empty-state-title">No Snacks Yet</h3>
    <p class="empty-state-description">Start by adding your first Filipino snack product to the menu</p>
    <button onclick="openAddProductModal()" class="monday-btn monday-btn-primary" style="cursor: pointer;">
        <i class="fas fa-plus"></i> Add Your First Snack
    </button>
</div>
<?php else: ?>
<!-- Products Grid -->
<div class="products-grid">
    <?php foreach ($products as $product): ?>
    <div class="product-card">
        <div style="position: relative;">
            <?php if ($product['image']): ?>
            <img src="<?php echo asset('uploads/' . $product['image']); ?>" alt="<?php echo $product['name']; ?>" class="product-image">
            <?php else: ?>
            <div class="product-image" style="display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--bg-tertiary) 0%, var(--bg-secondary) 100%);">
                <i class="fas fa-cookie-bite" style="font-size: 48px; opacity: 0.3; color: var(--text-tertiary);"></i>
            </div>
            <?php endif; ?>
            <div style="position: absolute; top: 12px; right: 12px;">
                <span class="monday-badge badge-success">In Stock</span>
            </div>
        </div>
        <div class="product-info">
            <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
            <div class="product-price"><?php echo formatPrice($product['price']); ?></div>
            <div class="product-meta">
                <span style="color: var(--text-tertiary);">
                    <small><?php echo $product['added_by_name'] ?? 'Unknown'; ?></small>
                </span>
                <span style="color: var(--text-tertiary);">
                    <small><?php echo formatDate($product['date_added']); ?></small>
                </span>
            </div>
            <div style="display: flex; gap: 8px; margin-top: 12px;">
                <button onclick="openEditProductModal(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', '<?php echo $product['price']; ?>', '<?php echo $product['image'] ?? ''; ?>')" class="monday-btn monday-btn-secondary monday-btn-sm" style="flex: 1;">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button onclick="confirmDeleteProduct(<?php echo $product['id']; ?>)" class="monday-btn monday-btn-sm" style="background: #FF3D57; color: white; border: none;">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Product Summary Card -->
<div class="monday-card" style="margin-top: 24px;">
    <div class="card-header">
        <div>
            <h3 class="card-title">Products Summary</h3>
            <p class="card-subtitle">Overview of your snack inventory</p>
        </div>
    </div>
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;">
        <div style="padding: 16px; background: var(--bg-secondary); border-radius: var(--radius-md); text-align: center;">
            <div style="font-size: 32px; font-weight: 700; color: var(--monday-blue);"><?php echo count($products); ?></div>
            <div style="font-size: 13px; color: var(--text-secondary); margin-top: 4px;">Total Snacks</div>
        </div>
        <div style="padding: 16px; background: var(--bg-secondary); border-radius: var(--radius-md); text-align: center;">
            <div style="font-size: 32px; font-weight: 700; color: var(--status-success);">
                <?php 
                $prices = array_column($products, 'price');
                echo formatPrice(min($prices)); 
                ?>
            </div>
            <div style="font-size: 13px; color: var(--text-secondary); margin-top: 4px;">Lowest Price</div>
        </div>
        <div style="padding: 16px; background: var(--bg-secondary); border-radius: var(--radius-md); text-align: center;">
            <div style="font-size: 32px; font-weight: 700; color: var(--filipino-red);">
                <?php 
                echo formatPrice(max($prices)); 
                ?>
            </div>
            <div style="font-size: 13px; color: var(--text-secondary); margin-top: 4px;">Highest Price</div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Add Product Modal - Beautiful Centered Popup -->
<div id="addProductModal" class="monday-modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fas fa-cookie-bite" style="font-size: 28px; color: var(--filipino-red);"></i>
                Add New Snack
            </h3>
            <button class="modal-close" onclick="closeAddProductModal()">&times;</button>
        </div>
        <form id="addProductForm" enctype="multipart/form-data">
            <div class="modal-body">
                <div class="monday-form-group">
                    <label for="name" class="monday-label">
                        <span style="font-weight: 600; font-size: 14px;">Snack Name *</span>
                    </label>
                    <input type="text" id="name" name="name" class="monday-input" placeholder="e.g., Chicharon Bulaklak, Piattos, Boy Bawang" required style="font-size: 15px; padding: 12px;">
                </div>
                
                <div class="monday-form-group">
                    <label for="price" class="monday-label">
                        <span style="font-weight: 600; font-size: 14px;">Price (₱) *</span>
                    </label>
                    <input type="number" id="price" name="price" class="monday-input" placeholder="0.00" step="0.01" min="0.01" required style="font-size: 15px; padding: 12px;">
                    <small style="color: var(--text-tertiary); font-size: 12px; margin-top: 6px; display: block;">
                        <i class="fas fa-peso-sign"></i> Enter price in Philippine Peso
                    </small>
                </div>
                
                <div class="monday-form-group">
                    <label for="image" class="monday-label">
                        <span style="font-weight: 600; font-size: 14px;">Product Image (Optional)</span>
                    </label>
                    <div style="position: relative;">
                        <input type="file" id="image" name="image" class="monday-input" accept="image/*" style="padding: 12px;">
                        <small style="color: var(--text-tertiary); font-size: 12px; margin-top: 6px; display: block;">
                            <i class="fas fa-camera"></i> Recommended: JPG or PNG, max 5MB
                        </small>
                    </div>
                </div>
                
                <div id="addProductError" class="monday-alert alert-danger" style="display: none; margin-top: 16px; border-radius: 12px; padding: 14px; font-weight: 500;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeAddProductModal()" class="monday-btn monday-btn-secondary" style="padding: 12px 24px; font-size: 15px;">
                    Cancel
                </button>
                <button type="submit" class="monday-btn monday-btn-primary" style="padding: 12px 28px; font-size: 15px;">
                    <i class="fas fa-check"></i> Add Snack
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Product Modal - Beautiful Centered Popup -->
<div id="editProductModal" class="monday-modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fas fa-edit"></i>
                Edit Snack
            </h3>
            <button class="modal-close" onclick="closeEditProductModal()">&times;</button>
        </div>
        <form id="editProductForm" enctype="multipart/form-data">
            <input type="hidden" id="edit_product_id" name="product_id">
            <div class="modal-body">
                <div class="monday-form-group">
                    <label for="edit_name" class="monday-label">
                        <span style="font-weight: 600; font-size: 14px;">Snack Name *</span>
                    </label>
                    <input type="text" id="edit_name" name="name" class="monday-input" placeholder="e.g., Chicharon Bulaklak" required style="font-size: 15px; padding: 12px;">
                </div>
                
                <div class="monday-form-group">
                    <label for="edit_price" class="monday-label">
                        <span style="font-weight: 600; font-size: 14px;">Price (₱) *</span>
                    </label>
                    <input type="number" id="edit_price" name="price" class="monday-input" placeholder="0.00" step="0.01" min="0.01" required style="font-size: 15px; padding: 12px;">
                    <small style="color: var(--text-tertiary); font-size: 12px; margin-top: 6px; display: block;">
                        <i class="fas fa-peso-sign"></i> Enter price in Philippine Peso
                    </small>
                </div>
                
                <div class="monday-form-group">
                    <label for="edit_image" class="monday-label">
                        <span style="font-weight: 600; font-size: 14px;">Change Product Image (Optional)</span>
                    </label>
                    <div id="current_image_preview" style="margin-bottom: 12px; display: none;">
                        <img id="current_image" src="" style="max-width: 150px; border-radius: 12px; border: 2px solid var(--bg-secondary);">
                        <p style="font-size: 12px; color: var(--text-tertiary); margin-top: 6px;">Current image</p>
                    </div>
                    <div style="position: relative;">
                        <input type="file" id="edit_image" name="image" class="monday-input" accept="image/*" style="padding: 12px;">
                        <small style="color: var(--text-tertiary); font-size: 12px; margin-top: 6px; display: block;">
                            <i class="fas fa-camera"></i> Leave empty to keep current image
                        </small>
                    </div>
                </div>
                
                <div id="editProductError" class="monday-alert alert-danger" style="display: none; margin-top: 16px; border-radius: 12px; padding: 14px; font-weight: 500;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeEditProductModal()" class="monday-btn monday-btn-secondary">
                    Cancel
                </button>
                <button type="submit" class="monday-btn monday-btn-primary">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function confirmDeleteProduct(productId) {
    confirmDelete('Are you sure you want to delete this product? This action cannot be undone.', function() {
        fetch(BASE_PATH + '/actions/delete_product.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'id=' + productId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            alert('An error occurred while deleting the product.');
        });
    });
}

function openAddProductModal() {
    document.getElementById('addProductModal').style.display = 'flex';
    document.getElementById('addProductForm').reset();
    document.getElementById('addProductError').style.display = 'none';
}

function closeAddProductModal() {
    document.getElementById('addProductModal').style.display = 'none';
}

// Edit Product Modal Functions
function openEditProductModal(id, name, price, image) {
    document.getElementById('edit_product_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_price').value = price;
    
    // Show current image if exists
    if (image) {
        document.getElementById('current_image').src = BASE_PATH + '/assets/uploads/' + image;
        document.getElementById('current_image_preview').style.display = 'block';
    } else {
        document.getElementById('current_image_preview').style.display = 'none';
    }
    
    document.getElementById('editProductModal').style.display = 'flex';
    document.getElementById('editProductError').style.display = 'none';
}

function closeEditProductModal() {
    document.getElementById('editProductModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const addModal = document.getElementById('addProductModal');
    const editModal = document.getElementById('editProductModal');
    
    if (event.target == addModal) {
        closeAddProductModal();
    }
    if (event.target == editModal) {
        closeEditProductModal();
    }
}

// Handle form submission
document.getElementById('addProductForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const errorDiv = document.getElementById('addProductError');
    const submitBtn = this.querySelector('button[type="submit"]');
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
    errorDiv.style.display = 'none';
    
    fetch(BASE_PATH + '/api/add_product.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeAddProductModal();
            window.location.reload();
        } else {
            errorDiv.textContent = data.message;
            errorDiv.style.display = 'block';
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-check"></i> Add Snack';
        }
    })
    .catch(error => {
        errorDiv.textContent = 'An error occurred. Please try again.';
        errorDiv.style.display = 'block';
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-check"></i> Add Snack';
    });
});

// Handle Edit Product Form submission
document.getElementById('editProductForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const errorDiv = document.getElementById('editProductError');
    const submitBtn = this.querySelector('button[type="submit"]');
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    errorDiv.style.display = 'none';
    
    fetch(BASE_PATH + '/api/edit_product.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeEditProductModal();
            window.location.reload();
        } else {
            errorDiv.textContent = data.message;
            errorDiv.style.display = 'block';
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-save"></i> Save Changes';
        }
    })
    .catch(error => {
        errorDiv.textContent = 'An error occurred. Please try again.';
        errorDiv.style.display = 'block';
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-save"></i> Save Changes';
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
