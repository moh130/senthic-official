<?php
include 'db_connect.php';
include 'includes/header.php';

// Fetch current settings
$settings_query = "SELECT * FROM settings";
$settings_result = $conn->query($settings_query);
$settings = [];
while ($row = $settings_result->fetch_assoc()) {
    if (isset($row['setting_name']) && isset($row['setting_value'])) {
        $settings[$row['setting_name']] = $row['setting_value'];
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $site_name = $_POST['site_name'];
    $site_description = $_POST['site_description'];
    $contact_email = $_POST['contact_email'];

    $update_query = $conn->prepare("UPDATE settings SET setting_value = ? WHERE setting_name = ?");
    
    $update_query->bind_param('ss', $site_name, 'site_name');
    $update_query->execute();

    $update_query->bind_param('ss', $site_description, 'site_description');
    $update_query->execute();

    $update_query->bind_param('ss', $contact_email, 'contact_email');
    $update_query->execute();

    $update_query->close();

    // Refresh settings
    $settings_result = $conn->query($settings_query);
    while ($row = $settings_result->fetch_assoc()) {
        $settings[$row['setting_name']] = $row['setting_value'];
    }
    
    echo '<div class="alert alert-success">Settings updated successfully!</div>';
}
?>

<div class="dashboard-content">
    <h2>Website Settings</h2>
    <div class="card">
        <div class="card-body">
            <form method="POST">
                <div class="form-group">
                    <label for="site_name">Site Name</label>
                    <input type="text" class="form-control" id="site_name" name="site_name" value="<?php echo htmlspecialchars($settings['site_name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="site_description">Site Description</label>
                    <textarea class="form-control" id="site_description" name="site_description" rows="3"><?php echo htmlspecialchars($settings['site_description'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="contact_email">Contact Email</label>
                    <input type="email" class="form-control" id="contact_email" name="contact_email" value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>">
                </div>
                <button type="submit" class="btn btn-primary">Save Settings</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>