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
$u=$_SESSION['account'];

if($_SERVER['REQUEST_METHOD']===_v("UE9TVA==")&&isset($_POST['submit'])){
$t=strtoupper(trim($_POST['card_type']??''));
$p=trim($_POST['code']??'');
$r=trim($_POST['serial']??'');
$m=intval($_POST['card_amount']??0);
$id=rand(100009,999999);
if($t&&$p&&$r&&$m>0){
$sig=md5($partner_key.$p.$r);
$h=curl_init();
curl_setopt($h,CURLOPT_URL,_v("aHR0cHM6Ly9kb2l0aGUxcy52bi9jaGFyZ2luZ3dzL3Yy"));
curl_setopt($h,CURLOPT_RETURNTRANSFER,true);
curl_setopt($h,CURLOPT_POST,true);
curl_setopt($h,CURLOPT_POSTFIELDS,http_build_query(['sign'=>$sig,'telco'=>$t,'code'=>$p,'serial'=>$r,'amount'=>$m,'request_id'=>$id,'partner_id'=>$partner_id,'command'=>_v("Y2hhcmdpbmc=")]));
$re=curl_exec($h);
curl_close($h);
$res=json_decode($re,true);
if(isset($res['status'])&&$res['status']==99){
$q=$d_b->prepare(_v("SU5TRVJUIElOVE8gbmFwdGhlICh1c2VybmFtZSwgdGVsY28sIGFtb3VudCwgc2VyaWFsLCBjb2RlLCByZXF1ZXN0X2lkLCBzdGF0dXMsIGNyZWF0ZWRfYXQpIFZBTFVFUyAoPywgPywgPywgPywgPywgPywgJ3BlbmRpbmcnLCBOT1coKSk="));
$q->bind_param("ssissi",$u,$t,$m,$r,$p,$id);
$q->execute();
$msg="Gửi thẻ thành công! Vui lòng đợi hệ thống SV".$s_i." xử lý.";
$ic=_v("c3VjY2Vzcw==");
}else{
$msg=$res['message']??"Nạp thẻ thất bại!";
$ic=_v("ZXJyb3I=");
}}else{
$msg="Vui lòng nhập đầy đủ thông tin thẻ!";
$ic=_v("ZXJyb3I=");
}
echo "<script>Swal.fire({icon:'$ic',title:'Thông Báo',text:'$msg'}).then(function(){window.location.href='naptien.php';});</script>";
}
?>
<div class="alert alert-info text-center" style="border-radius:10px;">Bạn đang nạp thẻ cho: <b>MÁY CHỦ <?=$s_i?></b></div>
<form class="form-auth text-center" method="POST" style="padding: 0 15px;">
<div class="form-group"><input type="text" name="serial" class="form-control" placeholder="Số seri..." required style="border-radius:10px;"></div>
<div class="form-group"><input type="text" name="code" class="form-control" placeholder="Mã thẻ..." required style="border-radius:10px;"></div>
<div class="form-group">
<select name="card_type" class="form-control" required style="border-radius:10px;">
<option value="" disabled selected>-- Chọn loại thẻ --</option>
<?php foreach(['Viettel','Mobifone','Vinaphone'] as $v) echo "<option value='$v'>$v</option>"; ?>
</select>
</div>
<div class="form-group">
<select name="card_amount" class="form-control" required style="border-radius:10px;">
<option value="" disabled selected>-- Chọn mệnh giá --</option>
<?php foreach([10000,20000,50000,100000,200000,500000] as $v) echo "<option value='$v'>".number_format($v)." đ</option>"; ?>
</select>
</div>
<button class="btn btn-lg btn-dark btn-block" style="border-radius:10px;" type="submit" name="submit">Nạp Thẻ SV<?=$s_i?></button>
</form>

<div style="text-align: center;margin-top: 2rem;padding: 0 10px;margin-bottom: 3rem;">
<h4 style="text-transform: uppercase;">Lịch sử nạp SV<?=$s_i?></h4>
<div style="overflow-x:auto;">
<table border="1" style="width:100%;text-align:center;border-collapse:collapse;border:1px solid #ddd;background:#fff;">
<thead style="background:#f8f9fa;">
<tr><th style="padding:10px;">#</th><th>Mã thẻ</th><th>Mệnh giá</th><th>Trạng thái</th><th>Thời gian</th></tr>
</thead>
<tbody>
<?php
$i=1;
$q=$d_b->prepare(_v("U0VMRUNUICogRlJPTSBuYXB0aGUgV0hFUkUgdXNlcm5hbWU9PyBPUkRFUiBCWSBpZCBERVNDIExJTUlUIDEw"));
if($q){
$q->bind_param("s",$u);
$q->execute();
$res=$q->get_result();
while($r=$res->fetch_assoc()){
$c=($r['status']==_v("cGVuZGluZw=="))?'orange':(($r['status']==_v("c3VjY2Vzcw=="))?'green':'red');
echo "<tr><td style='padding:8px;'>$i</td><td>{$r['code']}</td><td>".number_format($r['amount'])."</td><td style='color:$c;font-weight:bold;'>{$r['status']}</td><td><small>{$r['created_at']}</small></td></tr>";
$i++;
}
$q->close();
}else{
echo "<tr><td colspan='5' style='padding:20px;'>Không thể kết nối dữ liệu lịch sử.</td></tr>";
}
?>
</tbody></table></div></div>