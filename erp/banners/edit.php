<?php
$page_title = "Edit Banner";
include '../includes/header.php';
require_once '../db_connect.php';

$errors = [];
$banner_id = $_GET['id'] ?? null;

if (!$banner_id) {
    header("Location: index.php");
    exit();
}

// Fetch banner data
$stmt = $conn->prepare("SELECT * FROM banners WHERE id = ?");
$stmt->bind_param("i", $banner_id);
$stmt->execute();
$result = $stmt->get_result();
$banner = $result->fetch_assoc();
$stmt->close();

if (!$banner) {
    echo "Banner not found.";
    exit();
}

// Assign to variables for the form
$title = $banner['title'];
$subtitle = $banner['subtitle'];
$button_text = $banner['button_text'];
$button_link = $banner['button_link'];
$is_active = $banner['is_active'];
$current_image = $banner['image_path'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate inputs
    $title = trim($_POST['title']);
    $subtitle = trim($_POST['subtitle']);
    $button_text = trim($_POST['button_text']);
    $button_link = trim($_POST['button_link']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $new_image_name = $current_image;

    if (empty($title)) {
        $errors[] = "Title is required.";
    }

    // New image upload handling
    if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] == 0) {
        $target_dir = "../../assets/images/uploads/";
        $new_image_name = "banner_" . uniqid() . "_" . basename($_FILES["banner_image"]["name"]);
        $target_file = $target_dir . $new_image_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $check = getimagesize($_FILES["banner_image"]["tmp_name"]);
        if ($check === false) {
            $errors[] = "File is not an image.";
        }

        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            $errors[] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        }

        if (empty($errors)) {
            if (move_uploaded_file($_FILES["banner_image"]["tmp_name"], $target_file)) {
                // Delete old image if a new one is uploaded successfully
                if ($current_image && file_exists($target_dir . $current_image)) {
                    unlink($target_dir . $current_image);
                }
            } else {
                $errors[] = "Sorry, there was an error uploading your file.";
                $new_image_name = $current_image; // Revert to old image name on failure
            }
        }
    }

    // If no errors, update database
    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE banners SET title = ?, subtitle = ?, button_text = ?, button_link = ?, image_path = ?, is_active = ? WHERE id = ?");
        $stmt->bind_param("sssssii", $title, $subtitle, $button_text, $button_link, $new_image_name, $is_active, $banner_id);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Banner updated successfully!";
            header("Location: index.php");
            exit();
        } else {
            $errors[] = "Database error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<div class="content-wrapper">
    <div class="container-fluid">
        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/senthic-official/erp/">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="index.php">Banners</a></li>
            <li class="breadcrumb-item active">Edit Banner</li>
        </ol>

        <div class="card mb-3">
            <div class="card-header">
                <i class="fa fa-edit"></i> Edit Banner
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error): ?>
                    <p><?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <form action="edit.php?id=<?php echo $banner_id; ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="title">Title*</label>
                        <input type="text" name="title" id="title" class="form-control"
                            value="<?php echo htmlspecialchars($title); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="subtitle">Subtitle</label>
                        <textarea name="subtitle" id="subtitle"
                            class="form-control"><?php echo htmlspecialchars($subtitle); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="button_text">Button Text</label>
                        <input type="text" name="button_text" id="button_text" class="form-control"
                            value="<?php echo htmlspecialchars($button_text); ?>">
                    </div>
                    <div class="form-group">
                        <label for="button_link">Button Link</label>
                        <input type="text" name="button_link" id="button_link" class="form-control"
                            value="<?php echo htmlspecialchars($button_link); ?>">
                    </div>
                    <div class="form-group">
                        <label for="banner_image">Change Banner Image (optional)</label>
                        <input type="file" name="banner_image" id="banner_image" class="form-control-file">
                        <small class="form-text text-muted">Current image:</small>
                        <img src="/senthic-official/assets/images/uploads/<?php echo htmlspecialchars($current_image); ?>"
                            alt="" width="200" class="mt-2">
                    </div>
                    <div class="form-group form-check">
                        <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1"
                            <?php echo $is_active ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Banner</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>