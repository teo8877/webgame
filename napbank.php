<?php
session_start();
function _v($s){return base64_decode($s);}
if(!isset($_SESSION['account'])){header(_v("TG9jYXRpb246IC9yZWdpc3Rlcg=="));exit();}

include_once 'head.php';
include 'naptien/config.php';

$s_i = isset($_SESSION['server']) ? intval($_SESSION['server']) : 1;
$d_b = connect_sv($s_i);
if (!$d_b) {
    $d_b = $conn;
}
$p_x = "NAPSV" . $s_i;
$n_d=$p_x.$_SESSION['account'];
?>

<div style="display:flex;flex-direction:column;justify-content:center;align-items:center;margin-top:2rem;gap:10px;font-family:sans-serif;">
    <div class="alert alert-warning" style="font-size:0.9rem;padding:5px 15px;border-radius:10px;">
        Bạn đang nạp cho: <b>MÁY CHỦ <?=$s_i?></b>
    </div>
    <div style="width:15rem;height:auto;background:#fff;padding:10px;border-radius:15px;box-shadow:0 4px 6px rgba(0,0,0,0.1);">
        <img src="https://qr.sepay.vn/img?bank=MBBank&acc=<?=$bank_account?>&template=compact&amount=&des=<?=$n_d?>" style="width:100%; border-radius:10px;">
    </div>
    <div style="margin-top:1rem;display:flex;flex-direction:column;gap:10px;width:100%;max-width:400px;padding:0 15px;">
        <span style="text-align:center;font-weight:bold;">Chủ TK: <?=$bank_owner?></span>
        <div style="display:grid;grid-template-columns:100px 1fr;gap:10px;align-items:center;">
            <span>STK:</span>
            <input type="text" id="bI" value="<?=$bank_account?>" readonly style="width:100%;border-radius:10px;padding:8px;color:green;font-weight:bold;border:1px solid #ccc;cursor:pointer;" onclick="cC('bI')">
        </div>
        <div style="display:grid;grid-template-columns:100px 1fr;gap:10px;align-items:center;">
            <span>Nội dung:</span>
            <input type="text" id="mI" value="<?=$n_d?>" readonly style="width:100%;border-radius:10px;padding:8px;color:red;font-weight:bold;border:1px solid #ccc;cursor:pointer;" onclick="cC('mI')">
        </div>
    </div>
</div>

<div style="text-align:center;margin-top:2rem;padding:0 10px;">
    <h4 style="margin-bottom:15px;">Lịch sử nạp SV<?=$s_i?></h4>
    <div class="table-responsive">
        <table border="1" style="width:100%;text-align:center;border-collapse:collapse;border:1px solid #eee;">
            <thead style="background:#f8f9fa;">
                <tr>
                    <th style="padding:10px;">#</th>
                    <th>Mã GD</th>
                    <th>Số tiền</th>
                    <th>Thời gian</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i=1; $u=$_SESSION['account'];
                $sql = _v("U0VMRUNUICogRlJPTSBoaXN0b3J5X2JhbmsgV0hFUkUgdXNlcm5hbWU9PyBPUkRFUiBCWSBpZCBERVNDIExJTUlUIDEw");
                $q=$d_b->prepare($sql);
                
                if($q) {
                    $q->bind_param("s",$u); $q->execute(); $res=$q->get_result();
                    if($res->num_rows > 0){
                        while($r=$res->fetch_assoc()){
                            echo "<tr>
                                <td style='padding:8px;'>$i</td>
                                <td><small>".htmlspecialchars($r['code'])."</small></td>
                                <td style='color:green;font-weight:bold;'>".number_format($r['amount_cash'])." đ</td>
                                <td><small>{$r['created_at']}</small></td>
                            </tr>";
                            $i++;
                        }
                    } else { 
                        echo "<tr><td colspan='4' style='padding:20px;'>Chưa có dữ liệu nạp tiền trên máy chủ này.</td></tr>"; 
                    }
                    $q->close();
                } else {
                    echo "<tr><td colspan='4' style='padding:20px; color:red;'>Lỗi hệ thống: Không thể kết nối bảng lịch sử.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<script>
function cC(i){
    const t=document.getElementById(i);
    t.select();
    t.setSelectionRange(0, 99999);
    document.execCommand('copy');
    Swal.fire({icon: 'success', title: 'Đã sao chép!', text: t.value, timer: 1000, showConfirmButton: false, toast: true, position: 'top-end'});
}
</script>