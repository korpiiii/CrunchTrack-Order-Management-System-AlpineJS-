<?php
$pageTitle = 'Manage Team';
require_once 'includes/db.php';
require_once 'includes/header.php';
require_once 'classes/User.php';

requireRole('superadmin');

$userModel = new User($pdo);
$users = $userModel->all();
$activeUsers = count(array_filter($users, fn($u) => $u['status'] === 'active'));
$cashiers = count(array_filter($users, fn($u) => $u['role'] === 'admin'));
?>

<style>
.team-hero {
    background: linear-gradient(135deg, #CE1126 0%, #0038A8 100%);
    padding: 40px 48px;
    border-radius: 20px;
    color: white;
    margin-bottom: 32px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 12px 32px rgba(206, 17, 38, 0.3);
}
.team-hero::before {
    content: '\f0c0';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    position: absolute;
    font-size: 180px;
    right: -20px;
    top: -30px;
    opacity: 0.1;
    transform: rotate(-15deg);
}
.team-hero-content {
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.stat-card-modern {
    background: white;
    padding: 32px 24px;
    border-radius: 16px;
    border: 2px solid var(--bg-secondary);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    text-align: center;
}
.stat-card-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #CE1126, #0038A8, #FCD116);
}
.stat-card-modern:hover {
    transform: translateY(-8px);
    box-shadow: 0 16px 40px rgba(0,0,0,0.12);
    border-color: var(--filipino-red);
}
.stat-icon-modern {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, rgba(206, 17, 38, 0.1), rgba(0, 56, 168, 0.1));
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}
.stat-icon-modern i {
    font-size: 32px;
    background: linear-gradient(135deg, #CE1126, #0038A8);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.user-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 16px;
    border: 2px solid var(--bg-secondary);
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 20px;
}
.user-card:hover {
    transform: translateX(4px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    border-color: var(--filipino-red);
}
.user-avatar-large {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #CE1126, #0038A8);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 20px;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(206, 17, 38, 0.3);
}
.user-info-section {
    flex: 1;
}
.user-name-large {
    font-size: 18px;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 6px;
}
.user-meta {
    display: flex;
    gap: 12px;
    align-items: center;
}
.action-button {
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.action-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.btn-suspend {
    background: #F59E0B;
    color: white;
}
.btn-activate {
    background: #10B981;
    color: white;
}
.btn-delete {
    background: #CE1126;
    color: white;
}
.section-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 24px;
}
.section-header i {
    font-size: 24px;
    background: linear-gradient(135deg, #CE1126, #0038A8);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.section-header h3 {
    font-size: 22px;
    font-weight: 700;
    color: var(--text-primary);
}
.empty-state {
    text-align: center;
    padding: 64px 24px;
    background: white;
    border-radius: 16px;
    border: 2px dashed var(--bg-secondary);
}
.empty-state i {
    font-size: 64px;
    color: var(--text-tertiary);
    margin-bottom: 16px;
    display: block;
}
</style>

<!-- Hero Banner -->
<div class="team-hero">
    <div class="team-hero-content">
        <div>
            <h1 style="font-size: 32px; font-weight: 800; margin-bottom: 8px;">
                <i class="fas fa-users"></i> Team Management
            </h1>
            <p style="font-size: 16px; opacity: 0.9;">
                Manage your cashiers and team members
            </p>
        </div>
        <button onclick="openAddUserModal()" class="monday-btn" style="background: white; color: var(--filipino-red); padding: 14px 28px; font-size: 16px; font-weight: 700; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.2); cursor: pointer;">
            <i class="fas fa-user-plus"></i> Add Cashier
        </button>
    </div>
</div>

<!-- Stats Grid -->
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 40px;">
    <div class="stat-card-modern">
        <div class="stat-icon-modern">
            <i class="fas fa-users"></i>
        </div>
        <div style="font-size: 42px; font-weight: 800; color: var(--text-primary); margin-bottom: 8px;">
            <?php echo count($users); ?>
        </div>
        <div style="font-size: 14px; color: var(--text-secondary); font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">
            Total Team Members
        </div>
    </div>
    
    <div class="stat-card-modern">
        <div class="stat-icon-modern">
            <i class="fas fa-user-check"></i>
        </div>
        <div style="font-size: 42px; font-weight: 800; color: #10B981; margin-bottom: 8px;">
            <?php echo $activeUsers; ?>
        </div>
        <div style="font-size: 14px; color: var(--text-secondary); font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">
            Active Users
        </div>
    </div>
    
    <div class="stat-card-modern">
        <div class="stat-icon-modern">
            <i class="fas fa-cash-register"></i>
        </div>
        <div style="font-size: 42px; font-weight: 800; color: var(--filipino-red); margin-bottom: 8px;">
            <?php echo $cashiers; ?>
        </div>
        <div style="font-size: 14px; color: var(--text-secondary); font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">
            Cashiers
        </div>
    </div>
</div>

<!-- Section Header -->
<div class="section-header">
    <i class="fas fa-list"></i>
    <h3>All Team Members</h3>
</div>

<!-- Users List -->
<?php if (empty($users)): ?>
<div class="empty-state">
    <i class="fas fa-users-slash"></i>
    <h3 style="font-size: 20px; color: var(--text-primary); margin-bottom: 8px;">No team members yet</h3>
    <p style="color: var(--text-secondary); margin-bottom: 24px;">Start by adding your first cashier</p>
    <button onclick="openAddUserModal()" class="monday-btn monday-btn-primary" style="cursor: pointer;">
        <i class="fas fa-user-plus"></i> Add Cashier
    </button>
</div>
<?php else: ?>
<?php foreach ($users as $user): ?>
<div class="user-card">
    <div class="user-avatar-large">
        <?php echo strtoupper(substr($user['username'], 0, 2)); ?>
    </div>
    
    <div class="user-info-section">
        <div class="user-name-large">
            <?php echo htmlspecialchars($user['username']); ?>
        </div>
        <div class="user-meta">
            <span class="monday-badge badge-<?php echo $user['role'] === 'superadmin' ? 'info' : 'success'; ?>">
                <i class="fas fa-<?php echo $user['role'] === 'superadmin' ? 'crown' : 'user'; ?>"></i>
                <?php echo ucfirst($user['role']); ?>
            </span>
            <span class="monday-badge badge-<?php echo $user['status'] === 'active' ? 'success' : 'danger'; ?>">
                <i class="fas fa-circle" style="font-size: 8px;"></i> <?php echo ucfirst($user['status']); ?>
            </span>
            <span style="color: var(--text-secondary); font-size: 13px;">
                <i class="far fa-calendar"></i> <?php echo formatDate($user['date_added']); ?>
            </span>
        </div>
    </div>
    
    <div style="display: flex; gap: 12px; flex-shrink: 0;">
        <?php if ($user['role'] !== 'superadmin'): ?>
            <?php if ($user['status'] === 'active'): ?>
            <a href="<?php echo BASE_PATH; ?>/actions/suspend_user.php?id=<?php echo $user['id']; ?>&action=suspend" class="action-button btn-suspend">
                <i class="fas fa-ban"></i> Suspend
            </a>
            <?php else: ?>
            <a href="<?php echo BASE_PATH; ?>/actions/suspend_user.php?id=<?php echo $user['id']; ?>&action=activate" class="action-button btn-activate">
                <i class="fas fa-check"></i> Activate
            </a>
            <?php endif; ?>
            <button onclick="confirmDeleteUser(<?php echo $user['id']; ?>)" class="action-button btn-delete">
                <i class="fas fa-trash"></i> Delete
            </button>
        <?php else: ?>
            <span class="monday-badge badge-info" style="padding: 10px 20px;">
                <i class="fas fa-shield-alt"></i> Protected Account
            </span>
        <?php endif; ?>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<!-- Add User Modal -->
<div id="addUserModal" class="monday-modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fas fa-user-plus" style="font-size: 28px; color: var(--filipino-red);"></i>
                Add New Cashier
            </h3>
            <button class="modal-close" onclick="closeAddUserModal()">&times;</button>
        </div>
        <form id="addUserForm">
            <div class="modal-body">
                <div class="monday-form-group">
                    <label for="username" class="monday-label">
                        <span style="font-weight: 600; font-size: 14px;">Username *</span>
                    </label>
                    <input type="text" id="username" name="username" class="monday-input" placeholder="Enter username" required autocomplete="off" style="font-size: 15px; padding: 12px;">
                    <small style="color: var(--text-tertiary); font-size: 12px; margin-top: 6px; display: block;">
                        Must be unique, lowercase letters and numbers only
                    </small>
                </div>
                
                <div class="monday-form-group">
                    <label for="password" class="monday-label">
                        <span style="font-weight: 600; font-size: 14px;">Password *</span>
                    </label>
                    <input type="password" id="password" name="password" class="monday-input" placeholder="Enter password" required minlength="6" autocomplete="new-password" style="font-size: 15px; padding: 12px;">
                    <small style="color: var(--text-tertiary); font-size: 12px; margin-top: 6px; display: block;">
                        Minimum 6 characters
                    </small>
                </div>
                
                <div class="monday-form-group">
                    <label for="confirm_password" class="monday-label">
                        <span style="font-weight: 600; font-size: 14px;">Confirm Password *</span>
                    </label>
                    <input type="password" id="confirm_password" name="confirm_password" class="monday-input" placeholder="Re-enter password" required autocomplete="new-password" style="font-size: 15px; padding: 12px;">
                </div>
                
                <div style="padding: 16px; background: var(--status-info-light); border-radius: var(--radius-md); margin-top: 16px;">
                    <div style="font-weight: 600; color: var(--status-info); margin-bottom: 4px;">
                        <i class="fas fa-info-circle"></i> Account Information
                    </div>
                    <p style="font-size: 13px; color: var(--text-secondary); margin: 0;">This user will be created as a <strong>Cashier</strong> with access to POS, products, and orders.</p>
                </div>
                
                <div id="addUserError" class="monday-alert alert-danger" style="display: none; margin-top: 16px; border-radius: 12px; padding: 14px; font-weight: 500;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeAddUserModal()" class="monday-btn monday-btn-secondary" style="padding: 12px 24px; font-size: 15px;">
                    Cancel
                </button>
                <button type="submit" class="monday-btn monday-btn-primary" style="padding: 12px 28px; font-size: 15px;">
                    <i class="fas fa-check"></i> Create Account
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function confirmDeleteUser(userId) {
    confirmDelete('Are you sure you want to delete this user? This action cannot be undone.', function() {
        fetch(BASE_PATH + '/actions/delete_user.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'id=' + userId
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
            alert('An error occurred while deleting the user.');
        });
    });
}

function openAddUserModal() {
    document.getElementById('addUserModal').style.display = 'flex';
    document.getElementById('addUserForm').reset();
    document.getElementById('addUserError').style.display = 'none';
}

function closeAddUserModal() {
    document.getElementById('addUserModal').style.display = 'none';
}

window.onclick = function(event) {
    const modal = document.getElementById('addUserModal');
    if (event.target == modal) {
        closeAddUserModal();
    }
}

document.getElementById('addUserForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const errorDiv = document.getElementById('addUserError');
    const submitBtn = this.querySelector('button[type="submit"]');
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating...';
    errorDiv.style.display = 'none';
    
    fetch(BASE_PATH + '/api/add_user.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeAddUserModal();
            window.location.reload();
        } else {
            errorDiv.textContent = data.message;
            errorDiv.style.display = 'block';
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-check"></i> Create Account';
        }
    })
    .catch(error => {
        errorDiv.textContent = 'An error occurred. Please try again.';
        errorDiv.style.display = 'block';
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-check"></i> Create Account';
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
