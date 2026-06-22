<?php
$page_title = "Add New Banner";
include '../includes/header.php';
require_once '../db_connect.php';

$errors = [];
$title = $subtitle = $button_text = $button_link = '';
$is_active = 1;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate inputs
    $title = trim($_POST['title']);
    $subtitle = trim($_POST['subtitle']);
    $button_text = trim($_POST['button_text']);
    $button_link = trim($_POST['button_link']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if (empty($title)) {
        $errors[] = "Title is required.";
    }

    // Image upload handling
    if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] == 0) {
        $target_dir = "../../assets/images/uploads/";
        // Create a unique filename
        $image_name = "banner_" . uniqid() . "_" . basename($_FILES["banner_image"]["name"]);
        $target_file = $target_dir . $image_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if image file is an actual image or fake image
        $check = getimagesize($_FILES["banner_image"]["tmp_name"]);
        if ($check === false) {
            $errors[] = "File is not an image.";
        }

        // Allow certain file formats
        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            $errors[] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        }

        // Move file if no errors
        if (empty($errors)) {
            if (!move_uploaded_file($_FILES["banner_image"]["tmp_name"], $target_file)) {
                $errors[] = "Sorry, there was an error uploading your file.";
            }
        }
    } else {
        $errors[] = "Banner image is required.";
    }

    // If no errors, insert into database
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO banners (title, subtitle, button_text, button_link, image_path, is_active) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $title, $subtitle, $button_text, $button_link, $image_name, $is_active);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Banner created successfully!";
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
            <li class="breadcrumb-item active">Add New</li>
        </ol>

        <div class="card mb-3">
            <div class="card-header">
                <i class="fa fa-plus"></i> Add New Banner
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error): ?>
                    <p><?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <form action="create.php" method="post" enctype="multipart/form-data">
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
                            value="<?php echo htmlspecialchars($button_text); ?>" placeholder="e.g., Shop Now">
                    </div>
                    <div class="form-group">
                        <label for="button_link">Button Link</label>
                        <input type="text" name="button_link" id="button_link" class="form-control"
                            value="<?php echo htmlspecialchars($button_link); ?>" placeholder="e.g., products.php">
                    </div>
                    <div class="form-group">
                        <label for="banner_image">Banner Image*</label>
                        <input type="file" name="banner_image" id="banner_image" class="form-control-file" required>
                    </div>
                    <div class="form-group form-check">
                        <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1"
                            <?php echo $is_active ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                    <button type="submit" class="btn btn-primary">Create Banner</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>