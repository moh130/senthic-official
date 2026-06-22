<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'erp/db_connect.php';
$page_title = 'Akun Saya - Senthic-Official';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user data from the database
$stmt = $conn->prepare("SELECT id, fullname, email, phone, address, birthdate, profile_picture FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    // Handle case where user is not found in DB
    echo "Error: User data not found.";
    exit();
}

// Determine profile picture to display
$profile_pic_src = '';
if (!empty($user['profile_picture']) && file_exists('assets/images/uploads/' . $user['profile_picture'])) {
    $profile_pic_src = 'assets/images/uploads/' . $user['profile_picture'];
} else {
    $profile_pic_src = 'assets/images/irfan.jpeg'; // Fallback to a known image
}

// Fetch user's orders from the database
$orders = [];
// Use customer_id (which is user_id from session) to fetch orders
$stmt_orders = $conn->prepare("SELECT id, order_id, order_date, total_amount, status FROM orders WHERE customer_id = ? ORDER BY order_date DESC");
$stmt_orders->bind_param("i", $user_id);
$stmt_orders->execute();
$result_orders = $stmt_orders->get_result();
while ($order = $result_orders->fetch_assoc()) {
    $orders[] = $order;
}
$stmt_orders->close();

// Fetch user's returns
$returns = [];
$stmt_returns = $conn->prepare(
    "SELECT
        r.id, r.request_date, r.status, o.order_id,
        GROUP_CONCAT(p.name SEPARATOR ', ') as product_names
     FROM returns r
     LEFT JOIN return_items ri ON r.id = ri.return_id
     LEFT JOIN products p ON ri.product_id = p.id
     JOIN orders o ON r.order_id = o.id
     WHERE o.customer_id = ?
     GROUP BY r.id, r.request_date, r.status, o.order_id
     ORDER BY r.request_date DESC"
);
$stmt_returns->bind_param("i", $user_id);
$stmt_returns->execute();
$result_returns = $stmt_returns->get_result();
while ($return = $result_returns->fetch_assoc()) {
    $returns[] = $return;
}
$stmt_returns->close();

include 'header.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="assets/css/account.css">

<div class="account-main-container">
    <aside class="profile-sidebar">
        <div class="profile-header-card">
            <div class="profile-picture-container">
                <img src="<?php echo htmlspecialchars($profile_pic_src); ?>" alt="Profile Picture" class="profile-pic">
            </div>
            <h2 class="profile-name"><?php echo htmlspecialchars($user['fullname']); ?></h2>
            <p class="profile-username">
                @<?php echo strtolower(str_replace(' ', '', htmlspecialchars($user['fullname']))); ?></p>
            <button class="edit-profile-btn">Edit Profile</button>
        </div>
        <div class="profile-completeness">
            <p>Profile Completeness: 70%</p>
            <div class="progress-bar-container">
                <div class="progress-bar"></div>
            </div>
        </div>
    </aside>

    <main class="account-content-area">
        <div class="account-tabs">
            <a class="tab-link active" data-target="personal-data"><i class="fas fa-user-edit"></i> Personal Data</a>
            <a class="tab-link" data-target="order-history"><i class="fas fa-history"></i> Order History</a>
            <a class="tab-link" data-target="return-history"><i class="fas fa-undo"></i> Return History</a>
            <a class="tab-link" data-target="settings"><i class="fas fa-cog"></i> Settings</a>
            <a class="tab-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>

        <div id="personal-data" class="tab-content active">
            <div id="view-personal-data">
                <div class="content-card">
                    <h3>Personal Information</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Full Name</span>
                            <span class="info-value"><?php echo htmlspecialchars($user['fullname']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email Address</span>
                            <span class="info-value"><?php echo htmlspecialchars($user['email']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Phone Number</span>
                            <span class="info-value"><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Date of Birth</span>
                            <span
                                class="info-value"><?php echo !empty($user['birthdate']) ? date('d F Y', strtotime($user['birthdate'])) : 'N/A'; ?></span>
                        </div>
                    </div>
                </div>
                <div class="content-card">
                    <h3>Shipping Address</h3>
                    <div class="info-grid">
                        <div class="info-item" style="grid-column: 1 / -1;">
                            <span class="info-label">Address</span>
                            <span class="info-value"><?php echo htmlspecialchars($user['address'] ?? 'N/A'); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div id="edit-personal-data" style="display: none;">
                <div class="content-card">
                    <h3>Edit Personal Information</h3>
                    <form action="update_profile.php" method="POST" class="profile-form" enctype="multipart/form-data">
                        <div class="profile-picture-upload">
                            <img src="assets/images/uploads/<?php echo htmlspecialchars($user['profile_picture']); ?>"
                                alt="Profile Picture" id="profile-pic-preview">
                            <div class="upload-btn-wrapper">
                                <button class="btn-upload">Ubah Foto</button>
                                <input type="file" name="profile_picture" id="profile-pic-input">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="fullname">Full Name</label>
                                <input type="text" id="fullname" name="fullname"
                                    value="<?php echo htmlspecialchars($user['fullname']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email"
                                    value="<?php echo htmlspecialchars($user['email']); ?>">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone"
                                    value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="birthdate">Date of Birth</label>
                                <input type="date" id="birthdate" name="birthdate"
                                    value="<?php echo htmlspecialchars($user['birthdate'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="address">Shipping Address</label>
                            <textarea id="address"
                                name="address"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="btn-cancel">Cancel</button>
                            <button type="submit" class="btn-save">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div id="order-history" class="tab-content">
            <div class="content-card">
                <h3>My Orders</h3>
                <?php if (empty($orders)): ?>
                <p>Anda belum memiliki riwayat pesanan.</p>
                <?php else: ?>
                <?php foreach ($orders as $order) : ?>
                <div class="order-item">
                    <div class="order-details">
                        <p class="order-id">Order ID: <?php echo htmlspecialchars($order['order_id']); ?></p>
                        <p class="order-date">Date:
                            <?php echo htmlspecialchars(date('d F Y', strtotime($order['order_date']))); ?></p>
                    </div>
                    <div class="order-total">
                        <p>Total: Rp <?php echo number_format($order['total_amount'], 2, ',', '.'); ?></p>
                    </div>
                    <div class="order-status status-<?php echo strtolower(htmlspecialchars($order['status'])); ?>">
                        <?php echo htmlspecialchars($order['status']); ?>
                    </div>
                    <a href="order-details.php?order_id=<?php echo htmlspecialchars($order['order_id']); ?>"
                        class="btn-view-details">View Details</a>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div id="return-history" class="tab-content">
            <div class="content-card">
                <h3>Riwayat Pengembalian</h3>
                <?php if (empty($returns)): ?>
                <p>Anda belum memiliki riwayat pengembalian.</p>
                <?php else: ?>
                <?php foreach ($returns as $return) : ?>
                <div class="order-item">
                    <div class="order-details">
                        <p class="order-id">Order ID: <?php echo htmlspecialchars($return['order_id']); ?></p>
                        <p><strong>Produk:</strong> <?php echo htmlspecialchars($return['product_names']); ?></p>
                        <p class="order-date">Tanggal Pengajuan:
                            <?php echo htmlspecialchars(date('d F Y', strtotime($return['request_date']))); ?></p>
                    </div>
                    <div class="order-status status-<?php echo strtolower(htmlspecialchars($return['status'])); ?>">
                        <?php echo htmlspecialchars($return['status']); ?>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div id="settings" class="tab-content">
            <div class="content-card">
                <h3>Account Settings</h3>
                <div class="setting-item">
                    <div class="setting-label">
                        <i class="fas fa-credit-card"></i>
                        <span>Payment Methods</span>
                    </div>
                    <button class="btn-setting">Manage</button>
                </div>
                <div class="setting-item">
                    <div class="setting-label">
                        <i class="fas fa-lock"></i>
                        <span>Change Password</span>
                    </div>
                    <button class="btn-setting">Change</button>
                </div>
                <div class="setting-item">
                    <div class="setting-label">
                        <i class="fas fa-bell"></i>
                        <span>Notification Settings</span>
                    </div>
                    <div class="toggle-switch">
                        <input type="checkbox" id="notification-toggle" checked>
                        <label for="notification-toggle"></label>
                    </div>
                </div>
                <div class="setting-item">
                    <div class="setting-label">
                        <i class="fas fa-trash-alt"></i>
                        <span>Delete Account</span>
                    </div>
                    <button class="btn-setting btn-delete">Delete</button>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('[data-target]');
    const content = document.querySelectorAll('.tab-content');
    const editProfileBtn = document.querySelector('.edit-profile-btn');
    const cancelBtn = document.querySelector('#edit-personal-data .btn-cancel');
    const viewMode = document.getElementById('view-personal-data');
    const editMode = document.getElementById('edit-personal-data');

    // Function to handle tab switching
    const switchTab = (targetId) => {
        content.forEach(c => c.classList.remove('active'));
        tabs.forEach(t => t.classList.remove('active'));

        const targetContent = document.getElementById(targetId);
        const targetTab = document.querySelector(`[data-target="${targetId}"]`);

        if (targetContent) {
            targetContent.classList.add('active');
        }
        if (targetTab) {
            targetTab.classList.add('active');
        }
    };

    tabs.forEach(tab => {
        tab.addEventListener('click', (e) => {
            e.preventDefault();
            const targetId = tab.getAttribute('data-target');

            if (targetId === 'logout') {
                window.location.href = 'logout.php';
                return;
            }
            switchTab(targetId);
        });
    });

    if (editProfileBtn) {
        editProfileBtn.addEventListener('click', (e) => {
            e.preventDefault();
            // Ensure the personal data tab is active
            switchTab('personal-data');
            // Switch to edit mode
            viewMode.style.display = 'none';
            editMode.style.display = 'block';
        });
    }

    if (cancelBtn) {
        cancelBtn.addEventListener('click', (e) => {
            e.preventDefault();
            // Switch back to view mode
            editMode.style.display = 'none';
            viewMode.style.display = 'block';
        });
    }
});
</script>

<?php include 'footer.php'; ?>