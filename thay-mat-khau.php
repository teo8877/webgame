<?php
session_start();

// 1. KIỂM TRA ĐĂNG NHẬP
if (!isset($_SESSION['account'])) {
    header("Location: /login");
    exit();
}

include_once 'head.php';

// Giả định biến $_login được khởi tạo từ head.php
if (!isset($_login) || $_login == null) {
    header("location:/login");
    exit();
}
$current_server = isset($_SESSION['server']) ? intval($_SESSION['server']) : 1;
$db_active = connect_sv($current_server);
if (!$db_active) $db_active = $conn;

$error_message = '';
$success_message = '';

// 3. XỬ LÝ FORM KHI USER SUBMIT
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password     = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $username         = $_SESSION['account'];

    // A. Lấy mật khẩu hiện tại từ DB
    $stmt = $db_active->prepare("SELECT password FROM account WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->bind_result($stored_password);
    $stmt->fetch();
    $stmt->close();

    // B. Kiểm tra logic
    if ($current_password !== $stored_password) {
        $error_message = "Mật khẩu hiện tại không đúng.";
    } elseif (strlen($new_password) < 5) {
        $error_message = "Mật khẩu mới phải có ít nhất 5 ký tự.";
    } elseif ($new_password !== $confirm_password) {
        $error_message = "Mật khẩu mới và xác nhận không khớp.";
    } else {
        // C. Cập nhật mật khẩu mới
        $update_stmt = $db_active->prepare("UPDATE account SET password = ? WHERE username = ?");
        $update_stmt->bind_param('ss', $new_password, $username);

        if ($update_stmt->execute()) {
            $success_message = "Mật khẩu Server $current_server đã được đổi thành công.";
        } else {
            $error_message = "Có lỗi xảy ra, vui lòng thử lại sau.";
        }
        $update_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đổi mật khẩu - Server <?php echo $current_server; ?></title>
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .change-pass-container {
            max-width: 500px;
            margin: 30px auto;
            padding: 25px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-top: 5px solid #007bff;
        }

        .server-indicator {
            font-size: 11px;
            background: #e7f1ff;
            color: #007bff;
            padding: 3px 10px;
            border-radius: 15px;
            float: right;
            font-weight: bold;
            border: 1px solid #b6d4fe;
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 5px;
            color: #333;
        }

        .btn-update {
            background-color: #007bff;
            border: none;
            padding: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-update:hover {
            background-color: #0056b3;
            transform: translateY(-1px);
        }

        .alert {
            border-radius: 8px;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="container-fluid mt-4">
        <main>
            <div class="row">
                <!-- Cột Menu (Trái) -->
                <div class="col-md-3 pb-3">
                    <div class="list-group shadow-sm">
                        <?php include_once 'menu.php'; ?>
                    </div>
                </div>

                <!-- Cột Nội dung (Phải) -->
                <div class="col-md-9 pb-3">
                    <div class="change-pass-container">
                        <span class="server-indicator">ĐANG THAO TÁC: SV<?php echo $current_server; ?></span>
                        <h4><i class="fa fa-key"></i> Đổi mật khẩu</h4>
                        <hr>

                        <!-- Hiển thị thông báo -->
                        <?php if ($error_message): ?>
                            <div class="alert alert-danger text-center"><?php echo $error_message; ?></div>
                        <?php endif; ?>

                        <?php if ($success_message): ?>
                            <div class="alert alert-success text-center"><?php echo $success_message; ?></div>
                        <?php endif; ?>

                        <!-- Form nhập liệu -->
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Mật khẩu hiện tại</label>
                                <input type="password" class="form-control" name="current_password" placeholder="Nhập mật khẩu cũ" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Mật khẩu mới</label>
                                <input type="password" class="form-control" name="new_password" placeholder="Tối thiểu 5 ký tự" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Xác nhận mật khẩu mới</label>
                                <input type="password" class="form-control" name="confirm_password" placeholder="Nhập lại mật khẩu mới" required>
                            </div>

                            <button type="submit" name="change_password" class="btn btn-primary btn-update w-100">
                                <i class="fa fa-check-circle"></i> Xác nhận thay đổi
                            </button>
                        </form>

                        <div class="mt-3 text-center">
                            <small class="text-muted italic">Lưu ý: Mật khẩu sẽ thay đổi ngay lập tức cho tài khoản tại Server <?php echo $current_server; ?>.</small>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>

<?php
// Đóng kết nối nếu tồn tại
if (isset($db_active)) {
    $db_active->close();
}
?>