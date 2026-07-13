<?php
require_once('config.php');

function _x($s) { return base64_decode($s); }
if(isset($_GET['status']) && isset($_GET['request_id'])) {
    $a = $_GET['request_id']; $b = $_GET['amount']; $c = $_GET['code']; $d = $_GET['serial'];
    if($_GET['callback_sign'] !== md5($partner_key . $c . $d)) die(_x('U2FpIGNodSBreQ=='));
    $z = [];
    for ($i = 1; $i <= 4; $i++) {
        $db = connect_sv($i);
        if ($db) $z[] = $db;
    }
    $f = null; $l = "";
    foreach($z as $k => $db) {
        $q = $db->prepare(_x('U0VMRUNUICogRlJPTSBuYXB0aGUgV0hFUkUgcmVxdWVzdF9pZD0/IEFORCBzdGF0dXM9J3BlbmRpbmcn'));
        $q->bind_param("s", $a); $q->execute();
        if($r = $q->get_result()->fetch_assoc()) {
            $f = $db; $l = "SV" . ($k + 1); $card = $r;
            break; 
        }
    }
    if ($f && isset($card)) {
        if ($_GET['status'] == 1) { 
            $u_q = $f->prepare(_x('U0VMRUNUICogRlJPTSBhY2NvdW50IFdIRVJFIHVzZXJuYW1lID0gPw=='));
            $u_q->bind_param("s", $card['username']); $u_q->execute();
            if ($u = $u_q->get_result()->fetch_assoc()) {
                $ck = $chietkhau_card ?? 0;
                $nx = $nap_x ?? 1;
                $rb = ($b - ($b * $ck / 100)) * $nx;

                $n_r = $u['ruby'] + $rb;
                $n_t = $u['count_card'] + $rb;
                $up = $f->prepare(_x('VVBEQVRFIGFjY291bnQgU0VUIHJ1YnkgPSA/LCBjb3VudF9jYXJkID0gPyBXSEVSRSB1c2VybmFtZSA9ID8='));
                $up->bind_param("dis", $n_r, $n_t, $u['username']);
                
                if ($up->execute()) {
                    $fn = $f->prepare(_x('VVBEQVRIEW5hcHRoZSBTRVQgc3RhdHVzID0gJ3N1Y2Nlc3MnIFdIRVJFIHJlcXVlc3RfaWQgPSA/'));
                    $fn->bind_param("s", $a); $fn->execute();
                    echo _x('VGhhbmggY29uZyA=') . $l . ": " . $u['username'];
                }
            }
        } else {
            $er = $f->prepare(_x('VVBEQVRIEW5hcHRoZSBTRVQgc3RhdHVzID0gJ2Vycm9yJyBXSEVSRiByZXF1ZXN0X2lkID0gPw=='));
            $er->bind_param("s", $a); $er->execute();
            echo _x('VGhlIGxvaSBob2FjIHNhaSBtZW5oIGdpYQ==');
        }
    } else {
        echo _x('S2hvbmcg dGltIHRoYXkgZ2lhbyBkaWNo');
    }
}