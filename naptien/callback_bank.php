<?php 
require_once('config.php');
function _z($s){return base64_decode($s);}

$h = getallheaders();
$a_h = $h[_z('QXV0aG9yaXphdGlvbg==')] ?? $h[_z('YXV0aG9yaXphdGlvbg==')] ?? null;

if (!$a_h || $a_h !== _z('QXBpa2V5IA==') . $sepay_secret) {
    http_response_code(403);
    die();
}

$d = json_decode(file_get_contents(_z('cGhwOi8vaW5wdXQ=')), true);
if ($d) {
    $p_id = isset($d['id']) ? $d['id'] : 0;
    $cont = $d['content'] ?? '';
    $amo  = isset($d['transferAmount']) ? floatval($d['transferAmount']) : 0;
    
    $u_n = ""; $d_t = null; $s_n = "";

    if (preg_match('/V1([a-zA-Z0-9]+)/i', $cont, $m)) {
        $u_n = $m[1]; $d_t = connect_sv(1); $s_n = "SV1";
    } elseif (preg_match('/V2([a-zA-Z0-9]+)/i', $cont, $m)) {
        $u_n = $m[1]; $d_t = connect_sv(2); $s_n = "SV2";
    } elseif (preg_match('/NAPSV3([a-zA-Z0-9]+)/i', $cont, $m)) {
        $u_n = $m[1]; $d_t = connect_sv(3); $s_n = "SV3";
    } elseif (preg_match('/NAPSV4([a-zA-Z0-9]+)/i', $cont, $m)) {
        $u_n = $m[1]; $d_t = connect_sv(4); $s_n = "SV4";
    }elseif (preg_match('/NAPSV5([a-zA-Z0-9]+)/i', $cont, $m)) {
        $u_n = $m[1]; $d_t = connect_sv(5); $s_n = "SV5";
    }elseif (preg_match('/NAPSV6([a-zA-Z0-9]+)/i', $cont, $m)) {
        $u_n = $m[1]; $d_t = connect_sv(6); $s_n = "SV6";
    } elseif (preg_match('/naptien([a-zA-Z0-9]+)/i', $cont, $m)) {
        $u_n = $m[1]; $d_t = connect_sv(1); $s_n = "SV1";
    }

    if (!$d_t || empty($u_n)) die("Khong tim thay server/user");

    $q = $d_t->prepare("SELECT * FROM account WHERE username = ?");
    $q->bind_param("s", $u_n); $q->execute();
    $u = $q->get_result()->fetch_assoc();

    if ($u) {
        $c_q = $d_t->prepare("SELECT id FROM history_bank WHERE code = ?");
        $c_q->bind_param("s", $p_id); $c_q->execute();
        if ($c_q->get_result()->fetch_assoc()) die("Trung ma GD");

        $ck = $chietkhau_bank ?? 0;
        $nx = $nap_x ?? 1;
        $h_c = ($amo - ($amo * $ck / 100)) * $nx;
        
        $n_c = floatval($u['cash']) + $h_c;
        $set_sql = "cash = ?";
        $params = [$n_c];
        $types = "d";

        if (isset($u['danap'])) {
            $set_sql .= ", danap = danap + ?";
            $params[] = $h_c; $types .= "d";
        }
        if (isset($u['TongNap'])) {
            $set_sql .= ", TongNap = TongNap + ?";
            $params[] = $h_c; $types .= "d";
        }

        $params[] = $u['username']; $types .= "s";
        
        $up = $d_t->prepare("UPDATE account SET $set_sql WHERE username = ?");
        $up->bind_param($types, ...$params);
        
        if ($up->execute()) {
            $lg = $d_t->prepare("INSERT INTO history_bank (username, amount_vnd, amount_cash, description, code, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            $lg->bind_param("sddss", $u['username'], $amo, $h_c, $cont, $p_id);
            $lg->execute();
            echo "OK - Success " . $s_n;
        } else {
            file_put_contents('error_log.txt', $d_t->error, FILE_APPEND);
        }
    }
}
?>