<?php
include_once 'head.php';

$_alert = '';

// 1. CẤU HÌNH KEY CAPTCHA
$site_key = "6Le6Tl0sAAAAACFS2HMPI1nj235JANhRDdmnP1ci"; 
$captcha_secret = "6Le6Tl0sAAAAAF4n-CexOjhFNl2ZdRs6Gb-zZm4z";

// 2. XỬ LÝ ĐĂNG KÝ
if ($_login == null && isset($_POST['username'])) {
    $username = mysqli_real_escape_string(connect_sv(3), trim($_POST['username']));
    $password = mysqli_real_escape_string(connect_sv(3), trim($_POST['password']));
    $repassword = mysqli_real_escape_string(connect_sv(3), trim($_POST['repassword']));
    $captcha_response = $_POST['g-recaptcha-response'] ?? '';

    $captcha_verify_url = "https://www.google.com/recaptcha/api/siteverify";
    $response = @file_get_contents($captcha_verify_url . "?secret=" . $captcha_secret . "&response=" . $captcha_response);
    $response_keys = json_decode($response, true);

    if (intval($response_keys["success"]) !== 1) {
        $_alert = '<div class="alert alert-danger">⚠️ Xác minh Robot thất bại!</div>';
    } else {
        // KIỂM TRA KÝ TỰ ĐẶC BIỆT
        if (!preg_match('/^[a-zA-Z0-9]+$/', $username)) {
            $_alert = '<div class="alert alert-danger">Tài khoản không được chứa kí tự đặc biệt!</div>';
        } elseif (strcmp($password, $repassword) !== 0) {
            $_alert = '<div class="alert alert-danger">Mật khẩu không khớp!</div>';
        } else {
            $read = _select("*", 'account', "username='$username'");
            if (is_array(_fetch($read, connect_sv(3)))) {
                $_alert = '<div class="alert alert-danger">Tài khoản này đã tồn tại!</div>';
            } else {
                $ip = $_SERVER['REMOTE_ADDR'];
                $txt = _insert('account', 'username,password,ip_address', "'$username','$password','$ip'");
                if (_query($txt, connect_sv(3))) {
                    $_alert = '<div class="alert alert-success">✅ Đăng ký thành công!!</div>';
                    echo '<script>setTimeout(function(){ window.location.href = "login3"; }, 2000);</script>';
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký NAYA - Hiệu Ứng Cực Mạnh</title>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <style>
        body { 
            background: #ff9800 !important; 
            margin: 0; display: flex; align-items: center; justify-content: center; min-height: 100vh;
            font-family: 'Roboto', sans-serif;
            overflow-x: hidden;
            overflow-y: auto !important;
        }

        /* HIỆU ỨNG HOA MAI */
        .flower-loader { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 1; }
        .dot { position: absolute; top: -50px; animation: fall linear infinite; user-select: none; z-index: 1; }
        @keyframes fall { to { transform: translateY(105vh) rotate(360deg); } }

        /* KHUNG FORM */
        .form-signin { 
            width: 100%; max-width: 420px; padding: 40px 30px; 
            background: rgba(255, 255, 255, 0.98); border-radius: 35px; 
            text-align: center; position: relative; z-index: 10;
            border: 4px solid #e65100;
            animation: borderGlow 2s infinite alternate, fadeInDown 0.8s ease-out;
        }

        /* LƯU Ý NỔI BẬT */
        .note-box {
            background: #fff5f5;
            border: 2px dashed #ff4444;
            padding: 10px;
            border-radius: 12px;
            margin-bottom: 15px;
            animation: pulseNote 1.5s infinite;
        }
        .note-text {
            color: #d32f2f;
            font-size: 14px;
            font-weight: bold;
            display: block;
        }
        @keyframes pulseNote {
            0% { transform: scale(1); box-shadow: 0 0 0px rgba(255, 68, 68, 0); }
            50% { transform: scale(1.02); box-shadow: 0 0 10px rgba(255, 68, 68, 0.3); }
            100% { transform: scale(1); box-shadow: 0 0 0px rgba(255, 68, 68, 0); }
        }

        @keyframes borderGlow {
            from { box-shadow: 0 0 15px #e65100, inset 0 0 5px #ff9800; }
            to { box-shadow: 0 0 35px #ff5722, inset 0 0 15px #e65100; }
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo-naya {
            max-width: 240px; margin-bottom: 15px;
            filter: drop-shadow(0 0 10px rgba(230, 81, 0, 0.5));
            animation: logoPulse 2s infinite ease-in-out;
        }

        @keyframes logoPulse {
            0%, 100% { transform: scale(1); filter: drop-shadow(0 0 10px rgba(230, 81, 0, 0.5)); }
            50% { transform: scale(1.05); filter: drop-shadow(0 0 25px rgba(230, 81, 0, 0.8)); }
        }

        .title-form {
            font-size: 26px; font-weight: 900; margin-bottom: 25px; text-transform: uppercase;
            background: linear-gradient(to right, #d84315, #ffeb3b, #d84315);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: textFlow 3s linear infinite;
        }

        @keyframes textFlow {
            0% { background-position: 0% center; }
            100% { background-position: 200% center; }
        }

        .form-control { 
            height: 52px; border-radius: 15px; border: 2px solid #ffcc80; 
            padding: 0 20px; font-size: 16px; width: 100%; box-sizing: border-box;
            background: #fffdfa; margin-bottom: 15px; transition: 0.3s;
        }

        .form-control:focus {
            border-color: #ef6c00; box-shadow: 0 0 12px rgba(239, 108, 0, 0.4); outline: none;
        }

        .btn-register { 
            background: linear-gradient(135deg, #ff9800, #e65100, #bf360c);
            background-size: 200% auto;
            color: #fff; border: none; padding: 16px; font-size: 19px; font-weight: 800; 
            border-radius: 18px; width: 100%; cursor: pointer;
            box-shadow: 0 8px 20px rgba(230, 81, 0, 0.5);
            text-transform: uppercase; position: relative; overflow: hidden; transition: 0.5s;
        }

        .btn-register::before {
            content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: 0.5s; animation: sweep 3s infinite;
        }

        @keyframes sweep {
            0% { left: -100%; }
            50% { left: 100%; }
            100% { left: 100%; }
        }

        .btn-register:hover { 
            background-position: right center; transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(230, 81, 0, 0.7);
        }

        .login-link { 
            font-weight: 800; color: #e65100; text-decoration: none; 
            margin-top: 25px; display: inline-block; font-size: 16px;
            animation: linkBlink 1.5s infinite;
        }

        @keyframes linkBlink {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.7; transform: scale(1.05); }
        }

        .captcha-box { display: flex; justify-content: center; margin: 15px 0; transform: scale(0.9); }

        .alert { border-radius: 15px; font-weight: bold; padding: 12px; margin-bottom: 20px; }
        .alert-danger { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        .alert-success { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    </style>
</head>
<body>
    <div class="flower-loader" id="flowerContainer"></div>

    <script>
        function createFlower() {
            const container = document.getElementById('flowerContainer');
            const dot = document.createElement('div');
            dot.className = 'dot';
            dot.innerHTML = '🌼'; 
            dot.style.left = Math.random() * 100 + 'vw';
            dot.style.animationDuration = (Math.random() * 3 + 2) + 's';
            dot.style.opacity = Math.random();
            dot.style.fontSize = (Math.random() * 10 + 15) + 'px';
            container.appendChild(dot);
            setTimeout(() => { dot.remove(); }, 5000);
        }
        setInterval(createFlower, 150);
    </script>

    <form class="form-signin" method="POST">
        <input type="hidden" name="_token" value="JEGpj36vMoqzUAPDoHWTY8Y4jJiy4t0mhPST6nds">

        <img src="assets/images/AAAKVC.png" class="logo-naya" alt="Logo NAYA">
        
        <h4 class="title-form">Đăng ký Liên Server 1 - 2</h4>

        <?php if (!empty($_alert)) echo $_alert; ?>

        <input type="text" class="form-control" placeholder="Tên tài khoản" name="username" required autofocus>
        <input type="password" class="form-control" placeholder="Mật khẩu" name="password" required>
        <input type="password" class="form-control" placeholder="Xác nhận mật khẩu" name="repassword" required>

        <div class="note-box">
            <span class="note-text">
            ⚠️ Lưu ý: Đăng ký tài khoản không dùng các kí tự đặc biệt *@#/^%?\|$&,...
            </span>
        </div>

        <div class="captcha-box">
            <div class="g-recaptcha" data-sitekey="<?php echo $site_key; ?>"></div>
        </div>

        <button class="btn btn-register" type="submit">Xác nhận đăng ký</button>
        
        <br>
        <a class="login-link" href="login3">Đã có tài khoản? Đăng nhập ngay</a>
    </form>
</body>
</html>