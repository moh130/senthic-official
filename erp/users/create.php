<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: /senthic-official/erp/login.php');
    exit;
}

include '../includes/header.php';
include '../db_connect.php';

$fullname = '';
$email = '';
$role = 'user';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $profile_picture = '';

    if (empty($fullname)) {
        $errors[] = 'Nama lengkap harus diisi.';
    }
    if (empty($email)) {
        $errors[] = 'Email harus diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }
    if (empty($password)) {
        $errors[] = 'Password harus diisi.';
    }
    if (empty($role)) {
        $errors[] = 'Peran harus dipilih.';
    }

    // Handle file upload
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['profile_picture']['tmp_name'];
        $file_name = $_FILES['profile_picture']['name'];
        $file_size = $_FILES['profile_picture']['size'];
        $file_type = $_FILES['profile_picture']['type'];
        $file_name_parts = explode('.', $file_name);
        $file_ext = strtolower(end($file_name_parts));

        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($file_ext, $allowed_ext)) {
            $upload_dir = '../../assets/images/uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $profile_picture = 'profile_' . uniqid('', true) . '.' . $file_ext;
            $dest_path = $upload_dir . $profile_picture;

            if (!move_uploaded_file($file_tmp_path, $dest_path)) {
                $errors[] = 'Gagal mengunggah foto profil.';
                $profile_picture = ''; 
            }
        } else {
            $errors[] = 'Hanya format JPG, JPEG, PNG, & GIF yang diizinkan.';
        }
    }

    // Check if email already exists
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Email sudah terdaftar.';
        }
        $stmt->close();
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, role, profile_picture) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $fullname, $email, $hashed_password, $role, $profile_picture);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'Pengguna berhasil ditambahkan.';
            header('Location: index.php');
            exit;
        } else {
            $errors[] = "Gagal menambahkan pengguna: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<div class="main-content">
    <div class="card">
        <div class="card-header">
            <h4><i class="fas fa-user-plus"></i> Tambah Pengguna Baru</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <form action="create.php" method="post" enctype="multipart/form-data">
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
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="profile_picture">Foto Profil</label>
                    <input type="file" name="profile_picture" id="profile_picture" class="form-control">
                </div>
                <div class="form-group">
                    <label for="role">Peran</label>
                    <select name="role" id="role" class="form-control">
                        <option value="user" <?php echo ($role === 'user') ? 'selected' : ''; ?>>User</option>
                        <option value="admin" <?php echo ($role === 'admin') ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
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