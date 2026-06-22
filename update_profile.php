<?php
session_start();
include 'erp/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];

    $updates = [];
    $params = [];
    $param_types = '';

    // Check and add fields to update
    if (isset($_POST['fullname']) && !empty(trim($_POST['fullname']))) {
        $updates[] = "fullname = ?";
        $params[] = trim($_POST['fullname']);
        $param_types .= 's';
    }
    if (isset($_POST['email']) && !empty(trim($_POST['email']))) {
        $updates[] = "email = ?";
        $params[] = trim($_POST['email']);
        $param_types .= 's';
    }
    if (isset($_POST['phone']) && !empty(trim($_POST['phone']))) {
        $updates[] = "phone = ?";
        $params[] = trim($_POST['phone']);
        $param_types .= 's';
    }
    if (isset($_POST['address']) && !empty(trim($_POST['address']))) {
        $updates[] = "address = ?";
        $params[] = trim($_POST['address']);
        $param_types .= 's';
    }
    if (isset($_POST['birthdate']) && !empty(trim($_POST['birthdate']))) {
        $updates[] = "birthdate = ?";
        $params[] = trim($_POST['birthdate']);
        $param_types .= 's';
    }

    // Handle file upload
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
        $filename = $_FILES['profile_picture']['name'];
        $filetype = $_FILES['profile_picture']['type'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (array_key_exists($ext, $allowed) && in_array($filetype, $allowed)) {
            $new_filename = "profile_" . uniqid('', true) . "." . $ext;
            $upload_path = __DIR__ . '/assets/images/uploads/' . $new_filename;
            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $upload_path)) {
                $updates[] = "profile_picture = ?";
                $params[] = $new_filename;
                $param_types .= 's';
            } else {
                 $_SESSION['message'] = "Error: Gagal memindahkan file yang diunggah.";
            }
        } else {
            $_SESSION['message'] = "Error: Format file tidak valid.";
        }
    }

    if (!empty($updates)) {
        $sql = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = ?";
        $params[] = $user_id;
        $param_types .= 'i';

        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param($param_types, ...$params);
            if ($stmt->execute()) {
                $_SESSION['message'] = "Profil berhasil diperbarui.";
            } else {
                $_SESSION['message'] = "Error: Gagal memperbarui profil: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $_SESSION['message'] = "Error: Gagal mempersiapkan statement: " . $conn->error;
        }
    } else if (!isset($_SESSION['message'])) {
        $_SESSION['message'] = "Tidak ada data untuk diperbarui.";
    }

    $conn->close();
    header("Location: account.php");
    exit();
} else {
    header("Location: account.php");
    exit();
}
?>