<?php
session_start();
if (!isset($_SESSION['account'])) {
    header("Location: /register");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <?php include_once 'head.php'; ?>
    <style>
        body {
            background: linear-gradient(135deg, #f9f9f9, #e0f7ff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .recharge-container {
            max-width: 600px;
            margin: 100px auto;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .recharge-title {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin-bottom: 30px;
        }
        .recharge-btn {
            font-size: 18px;
            font-weight: 600;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }
        .btn-bank {
            background: linear-gradient(90deg, #007bff, #00c6ff);
            color: white;
        }
        .btn-card {
            background: linear-gradient(90deg, #28a745, #7ed957);
            color: white;
        }
        .recharge-btn i {
            margin-right: 10px;
            font-size: 20px;
        }

        @media (max-width: 576px) {
            .recharge-container {
                margin: 50px 15px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="recharge-container">
    <div class="recharge-title">🔰 Chọn phương thức nạp tiền</div>
    <a href="napbank.php" class="recharge-btn btn-bank">
        <i class="fas fa-university"></i> Nạp qua Ngân Hàng
    </a>
    <a href="napcard.php" class="recharge-btn btn-card">
        <i class="fas fa-sim-card"></i> Nạp bằng Thẻ Cào
    </a>
</div>

</body>
</html>
