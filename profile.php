<?php
session_start(); 
if (!isset($_SESSION['account'])) { 
    header("Location: /login"); 
    exit(); 
}

include_once 'head.php';
$current_server = isset($_SESSION['server']) ? intval($_SESSION['server']) : 1;
$db_active = connect_sv($current_server);
if (!$db_active) $db_active = $conn;
$ip_address = 'Đang cập nhật...';
$_status_text = 'Chưa xác định';
$_vnd = 0;
$_tvnd = 0;

if (isset($_SESSION['account'])) {
    $u_login = mysqli_real_escape_string($db_active, $_SESSION['account']);
    $sql = "SELECT * FROM account WHERE username = '$u_login' LIMIT 1";
    $query = mysqli_query($db_active, $sql);
    $user_info = mysqli_fetch_assoc($query);

    if ($user_info) {
        $ip_address = isset($user_info['ip_address']) ? $user_info['ip_address'] : (isset($user_info['ip']) ? $user_info['ip'] : 'Không rõ');
        $status_val = 0;
        if (isset($user_info['active'])) $status_val = $user_info['active'];
        elseif (isset($user_info['status'])) $status_val = $user_info['status'];

        switch ($status_val) {
            case "1": $_status_text = '<b style="color:green;">Đã kích hoạt</b>'; break;
            case "-1": $_status_text = '<b style="color:red;">Đang bị khoá</b>'; break;
            default: $_status_text = '<b style="color:orange;">Chưa kích hoạt</b>'; break;
        }
        if (isset($user_info['cash'])) $_vnd = $user_info['cash'];
        elseif (isset($user_info['vnd'])) $_vnd = $user_info['vnd'];
        if (isset($user_info['danap'])) $_tvnd = $user_info['danap'];
        elseif (isset($user_info['tongnap'])) $_tvnd = $user_info['tongnap'];
    }
}
?>

<head>
    <title>Tài khoản - Server <?php echo $current_server; ?></title>
    <style>
        body { background: #f4f4f4; }
        .container-custom {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: white;
            border-radius: 15px;
            padding: 25px;
            width: 100%;
            max-width: 550px;
            margin: 30px auto;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-top: 5px solid #28a745;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        .info-row:last-child { border-bottom: none; }
        .label { font-weight: 600; color: #666; text-transform: uppercase; font-size: 13px; }
        .value { font-weight: 700; color: #333; }
        .text-danger-custom { color: #d9534f; }
        .server-badge {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="list-group shadow-sm">
                    <?php include_once 'menu.php'; ?>
                </div>
            </div>

            <div class="col-md-9">
                <div class="container-custom">
                    <div class="text-center">
                        <h4 class="mb-4">THÔNG TIN TÀI KHOẢN</h4>
                    </div>
                    
                    <div class="info-row">
                        <span class="label">Tên đăng nhập:</span>
                        <span class="value text-primary"><?php echo htmlspecialchars($_SESSION['account']); ?></span>
                    </div>

                    <div class="info-row">
                        <span class="label">Trạng thái:</span>
                        <span class="value"><?php echo $_status_text; ?></span>
                    </div>

                    <div class="info-row">
                        <span class="label">Số dư hiện tại:</span>
                        <span class="value text-danger-custom"><?php echo number_format($_vnd); ?> VND</span>
                    </div>

                    <div class="info-row">
                        <span class="label">Tổng đã nạp:</span>
                        <span class="value text-success"><?php echo number_format($_tvnd); ?> VND</span>
                    </div>

                    <div class="info-row">
                        <span class="label">Địa chỉ IP:</span>
                        <span class="value" style="color: #999; font-size: 14px;"><?php echo htmlspecialchars($ip_address); ?></span>
                    </div>

                    <div class="mt-4">
                        <a href="/logout" class="btn btn-outline-danger w-100">Đăng xuất tài khoản</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>