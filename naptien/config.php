<?php
 //error_reporting(0);
// Sử dụng chung file config gốc để hỗ trợ kết nối tự động cho cả 4 Server
require_once(__DIR__ . '/../hidden/connect.php');
require_once(__DIR__ . '/../hidden/config.php');

// Tỷ lệ nạp x lần, ví dụ: 2 nghĩa là nạp x2
$nap_x = 3;

// API đổi thẻ của Doithe1s
$partner_id   = '68406865900';   
$partner_key  = 'a1e532ed31de7fef07c5bb1b28482e66';  
$chietkhau_card = 0;

// Thông tin ngân hàng (VietQR)
$bank_account = '7270803070911';       // Số tài khoản nhận tiền
$bank_name    = 'MBBANK';      // Tên ngân hàng (in hoa nếu dùng VietQR)
$bank_code    = 'MB';              // Mã ngân hàng (Ví dụ VCB, MBBank, ...)
$bank_owner   = 'LE HOANG MINH';     // Chủ tài khoản

// cấu hình bank
$noidung_bank = "naptien";
$chietkhau_bank = 0;

// SePay webhook secret (nếu sử dụng xác thực qua secret/HMAC)
$sepay_secret = 'minhnhanha';

?>