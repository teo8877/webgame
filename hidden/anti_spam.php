<?php
$client_ip = $_SERVER['REMOTE_ADDR'];
if ($client_ip !== '127.0.0.1' && $client_ip !== '::1') {

    $temp_dir = sys_get_temp_dir();
    $cache_file = $temp_dir . DIRECTORY_SEPARATOR . 'anti_spam_' . md5($client_ip) . '.txt';
    $current_time = time();
    $max_requests = 20;
    $time_window = 5;

    if (file_exists($cache_file)) {
        $data = explode('|', @file_get_contents($cache_file));
        $last_time = intval($data[0] ?? 0);
        $requests = intval($data[1] ?? 0);

        if ($current_time - $last_time <= $time_window) {
            if ($requests >= $max_requests) {
                http_response_code(429);
                die('<html><head><meta charset="utf-8"><title>Anti Spam</title></head>
                     <body style="background:#222;color:#fff;text-align:center;padding:50px;font-family:sans-serif;">
                        <h1 style="color:#ff4444;">CẢNH BÁO SPAM / FLOOD</h1>
                        <p>Hệ thống phát hiện bạn đang thao tác quá nhanh một cách bất thường.</p>
                        <p>Địa chỉ IP <b>' . htmlspecialchars($client_ip) . '</b> đã bị chặn tạm thời.</p>
                        <p>Vui lòng chờ vài giây rồi tải lại trang web.</p>
                     </body></html>');
            }
            $requests++;
            @file_put_contents($cache_file, $last_time . '|' . $requests);
        } else {
            @file_put_contents($cache_file, $current_time . '|1');
        }
    } else {
        @file_put_contents($cache_file, $current_time . '|1');
    }
}
