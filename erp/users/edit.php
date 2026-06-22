<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: /senthic-official/erp/login.php');
    exit;
}

include '../includes/header.php';
include '../db_connect.php';

$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$fullname = '';
$email = '';
$role = '';
$profile_picture = '';
$errors = [];

if ($user_id <= 0) {
    $_SESSION['error_message'] = 'ID pengguna tidak valid.';
    header('Location: index.php');
    exit;
}

// Fetch current user data
$stmt = $conn->prepare("SELECT fullname, email, role, profile_picture FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($fullname, $email, $role, $profile_picture);
if (!$stmt->fetch()) {
    $_SESSION['error_message'] = 'Pengguna tidak ditemukan.';
    header('Location: index.php');
    exit;
}
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $new_profile_picture = $profile_picture;

    if (empty($fullname)) {
        $errors[] = 'Nama lengkap harus diisi.';
    }
    if (empty($email)) {
        $errors[] = 'Email harus diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }
    if (empty($role)) {
        $errors[] = 'Peran harus dipilih.';
    }

    // Handle file upload
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['profile_picture']['tmp_name'];
        $file_name = $_FILES['profile_picture']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($file_ext, $allowed_ext)) {
            $upload_dir = '../../assets/images/uploads/';
            $new_profile_picture = 'profile_' . uniqid('', true) . '.' . $file_ext;
            $dest_path = $upload_dir . $new_profile_picture;

            if (move_uploaded_file($file_tmp_path, $dest_path)) {
                // Delete old profile picture if it exists
                if (!empty($profile_picture) && file_exists($upload_dir . $profile_picture)) {
                    unlink($upload_dir . $profile_picture);
                }
            } else {
                $errors[] = 'Gagal mengunggah foto profil.';
                $new_profile_picture = $profile_picture;
            }
        } else {
            $errors[] = 'Hanya format JPG, JPEG, PNG, & GIF yang diizinkan.';
        }
    }

    // Check if email already exists for another user
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->bind_param("si", $email, $user_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors[] = 'Email sudah terdaftar untuk pengguna lain.';
    }
    $stmt->close();

    if (empty($errors)) {
        $sql = "UPDATE users SET fullname = ?, email = ?, role = ?, profile_picture = ?";
        $params = ["sssi", $fullname, $email, $role, $new_profile_picture];

        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql .= ", password = ?";
            $params[0] .= "s";
            $params[] = $hashed_password;
        }

        $sql .= " WHERE id = ?";
        $params[0] .= "i";
        $params[] = $user_id;

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(...$params);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'Pengguna berhasil diperbarui.';
            header('Location: index.php');
            exit;
        } else {
            $errors[] = "Gagal memperbarui pengguna: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<div class="main-content">
    <div class="card">
        <div class="card-header">
            <h4><i class="fas fa-user-edit"></i> Edit Pengguna</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($errors)):
                echo '<div class="alert alert-danger">';
                foreach ($errors as $error) {
                    echo '<p>' . htmlspecialchars($error) . '</p>';
                }
                echo '</div>';
            endif; ?>
            <form action="edit.php?id=<?php echo $user_id; ?>" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="fullname">Nama Lengkap</label>
                    <input type="text" name="fullname" id="fullname" class="form-control"
                        value="<?php echo htmlspecialchars($fullname); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control"
                        value="<?php echo htmlspecialchars($email); ?>" required>
                </div>
                <div class="form-group">
                    <label for="password">Password (Opsional)</label>
                    <input type="password" name="password" id="password" class="form-control">
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password.</small>
                </div>
                <div class="form-group">
                    <label for="profile_picture">Foto Profil</label>
                    <?php if (!empty($profile_picture)): ?>
                    <div class="mb-2">
                        <img src="../../assets/images/uploads/<?php echo htmlspecialchars($profile_picture); ?>"
                            alt="Foto Profil" width="100">
                    </div>
                    <?php endif; ?>
                    <input type="file" name="profile_picture" id="profile_picture" class="form-control">
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah foto profil.</small>
                </div>
                <div class="form-group">
                    <label for="role">Peran</label>
                    <select name="role" id="role" class="form-control">
                        <option value="user" <?php echo ($role === 'user') ? 'selected' : ''; ?>>User</option>
                        <option value="admin" <?php echo ($role === 'admin') ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                    <a href="index.php" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>