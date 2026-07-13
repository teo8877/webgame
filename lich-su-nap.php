<?php
session_start();
if (!isset($_SESSION['account'])) {
    header("Location: /register");
    exit();
}

include_once 'head.php';
include 'naptien/config.php';

$username = $_SESSION['account'];
?>

<div style="max-width: 900px; margin: 2rem auto;">

    <h2 style="text-align: center; margin-bottom: 2rem;">Lịch sử nạp tiền</h2>

    <!-- Lịch sử nạp tiền bank -->
    <h3>Lịch sử nạp tiền Bank</h3>
    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; margin-bottom: 3rem; text-align: center;">
        <thead>
            <tr>
                <th>STT</th>
                <th>Mã giao dịch</th>
                <th>Số tiền nhận</th>
                <th>Thời gian</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stt = 1;
            $stmt = $conn->prepare("SELECT * FROM history_bank WHERE username=? ORDER BY id DESC LIMIT 10");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$stt}</td>
                        <td>{$row['code']}</td>
                        <td>" . number_format($row['amount_cash']) . " đ</td>
                        <td>{$row['created_at']}</td>
                    </tr>";
                    $stt++;
                }
            } else {
                echo "<tr><td colspan='4'>Chưa có lịch sử nạp tiền</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <!-- Lịch sử nạp thẻ -->
    <h3>Lịch sử nạp thẻ</h3>
    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; text-align: center;">
        <thead>
            <tr>
                <th>STT</th>
                <th>Mã thẻ</th>
                <th>Serial</th>
                <th>Mệnh giá</th>
                <th>Loại thẻ</th>
                <th>Trạng thái</th>
                <th>Thời gian</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stt = 1;
            $stmt = $conn->prepare("SELECT * FROM napthe WHERE username=? ORDER BY id DESC LIMIT 10");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$stt}</td>
                        <td>{$row['code']}</td>
                        <td>{$row['serial']}</td>
                        <td>" . number_format($row['amount']) . " đ</td>
                        <td>{$row['telco']}</td>
                        <td>{$row['status']}</td>
                        <td>{$row['created_at']}</td>
                    </tr>";
                    $stt++;
                }
            } else {
                echo "<tr><td colspan='7'>Chưa có lịch sử nạp thẻ</td></tr>";
            }
            ?>
        </tbody>
    </table>

</div>
