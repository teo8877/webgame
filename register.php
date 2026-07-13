<?php
include_once 'head.php';

$_alert = '';

// 1. CẤU HÌNH KEY CAPTCHA
$site_key = "6Le6Tl0sAAAAACFS2HMPI1nj235JANhRDdmnP1ci";
$captcha_secret = "6Le6Tl0sAAAAAF4n-CexOjhFNl2ZdRs6Gb-zZm4z";

// 2. XỬ LÝ ĐĂNG KÝ
if ($_login == null && isset($_POST['username'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));
    $repassword = mysqli_real_escape_string($conn, trim($_POST['repassword']));
    $captcha_response = $_POST['g-recaptcha-response'] ?? '';

    $captcha_verify_url = "https://www.google.com/recaptcha/api/siteverify";
    $response = file_get_contents($captcha_verify_url . "?secret=" . $captcha_secret . "&response=" . $captcha_response);
    $response_keys = json_decode($response, true);

    if (intval($response_keys["success"]) !== 1) {
        $_alert = '<div class="alert alert-danger">⚠️ Vui lòng xác minh Captcha!</div>';
    } else {
        // KIỂM TRA KÝ TỰ ĐẶC BIỆT
        if (!preg_match('/^[a-zA-Z0-9]+$/', $username)) {
            $_alert = '<div class="alert alert-danger">Tài khoản không được chứa kí tự đặc biệt!</div>';
        } elseif (strlen($username) < 5 || strlen($username) > 16) {
            $_alert = '<div class="alert alert-danger">Tài khoản từ 5-16 ký tự!</div>';
        } elseif (strcmp($password, $repassword) !== 0) {
            $_alert = '<div class="alert alert-danger">Mật khẩu không khớp!</div>';
        } elseif (strlen($password) < 5) {
            $_alert = '<div class="alert alert-danger">Mật khẩu tối thiểu 5 ký tự!</div>';
        } else {
            $read = _select("*", 'account', "username='$username'");
            $existing_account = _fetch($read, $conn);

            if (is_array($existing_account)) {
                $_alert = '<div class="alert alert-danger">Tài khoản đã tồn tại!</div>';
            } else {
                $ip_address = $_SERVER['REMOTE_ADDR'];
                $txt = _insert('account', 'username,password,ip_address', "'$username','$password','$ip_address'");
                $kiemtra = _query($txt, $conn);

                if ($kiemtra) {
                    $_alert = '<div class="alert alert-success">✅ Đăng ký thành công!!</div>';
                    echo '<script>setTimeout(function(){ window.location.href = "login"; }, 2000);</script>';
                } else {
                    $_alert = '<div class="alert alert-danger">Lỗi hệ thống!</div>';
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
            background: #ff9800 url('assets/images/bg_naya.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Roboto', sans-serif;
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-x: hidden;
            overflow-y: auto !important;
        }

        .flower-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .dot {
            position: absolute;
            top: -50px;
            animation: fall linear infinite;
            user-select: none;
            z-index: 1;
        }

        @keyframes fall {
            to {
                transform: translateY(105vh) rotate(360deg);
            }
        }

        .container-main {
            width: 100%;
            display: flex;
            justify-content: center;
            padding: 20px;
            position: relative;
            z-index: 10;
        }

        .form-signin {
            width: 100%;
            max-width: 420px;
            padding: 35px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.98);
            border-radius: 30px;
            border: 3px solid #e65100;
            animation: borderPulse 2.5s infinite alternate, fadeIn 0.8s ease-in-out;
            text-align: center;
            position: relative;
        }

        @keyframes borderPulse {
            from {
                box-shadow: 0 0 15px rgba(230, 81, 0, 0.6), inset 0 0 5px rgba(255, 152, 0, 0.2);
            }

            to {
                box-shadow: 0 0 35px rgba(230, 81, 0, 0.9), inset 0 0 15px rgba(255, 152, 0, 0.4);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-naya {
            max-width: 250px;
            margin-bottom: 10px;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3));
            animation: logoPulse 2s infinite ease-in-out;
        }

        @keyframes logoPulse {

            0%,
            100% {
                transform: scale(1);
                filter: drop-shadow(0 0 5px rgba(230, 81, 0, 0.4));
            }

            50% {
                transform: scale(1.05);
                filter: drop-shadow(0 0 20px rgba(230, 81, 0, 0.7));
            }
        }

        .title-form {
            font-size: 26px;
            font-weight: 900;
            margin-bottom: 25px;
            text-transform: uppercase;
            background: linear-gradient(to right, #d84315, #ff9800, #ffeb3b, #d84315);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: textFlow 3s linear infinite;
        }

        @keyframes textFlow {
            0% {
                background-position: 0% center;
            }

            100% {
                background-position: 200% center;
            }
        }

        .form-control {
            height: 52px;
            margin-bottom: 18px;
            border-radius: 12px;
            border: 2px solid #ffcc80;
            padding: 0 15px;
            font-size: 16px;
            width: 100%;
            box-sizing: border-box;
            background: #fffdfa;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: #ef6c00;
            box-shadow: 0 0 10px rgba(239, 108, 0, 0.5);
            outline: none;
            background: #fff;
        }

        /* NỔI BẬT DÒNG LƯU Ý */
        .note-box {
            background: #fff5f5;
            border: 1px dashed #ff4444;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 20px;
            animation: shake 2s infinite;
            /* Hiệu ứng rung nhẹ thu hút chú ý */
        }

        .note-text {
            color: #d32f2f;
            font-size: 14px;
            font-weight: bold;
            display: block;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            10%,
            30%,
            50%,
            70%,
            90% {
                transform: translateX(-2px);
            }

            20%,
            40%,
            60%,
            80% {
                transform: translateX(2px);
            }
        }

        .btn-register {
            background: linear-gradient(180deg, #ff9800 0%, #e65100 100%);
            color: #fff;
            border: 2px solid #bf360c;
            padding: 16px;
            font-size: 19px;
            font-weight: 800;
            border-radius: 15px;
            width: 100%;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(230, 81, 0, 0.4);
            text-transform: uppercase;
            position: relative;
            overflow: hidden;
            transition: 0.3s;
        }

        .btn-register::after {
            content: "";
            position: absolute;
            top: -50%;
            left: -60%;
            width: 20%;
            height: 200%;
            background: rgba(255, 255, 255, 0.5);
            transform: rotate(30deg);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            100% {
                left: 130%;
            }
        }

        .btn-register:hover {
            filter: brightness(1.1);
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 8px 25px rgba(230, 81, 0, 0.6);
        }

        .blinking-text {
            font-weight: bold;
            color: #e65100;
            text-decoration: none;
            margin-top: 25px;
            display: inline-block;
            font-size: 16px;
            animation: linkFade 1.5s infinite ease-in-out;
        }

        @keyframes linkFade {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.7;
                transform: scale(1.05);
            }
        }

        .blinking-text:hover {
            color: #bf360c;
            text-decoration: underline;
        }

        .captcha-box {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
            transform: scale(0.9);
        }

        .alert {
            border-radius: 12px;
            font-weight: bold;
            padding: 12px;
            margin-bottom: 20px;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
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
            setTimeout(() => {
                dot.remove();
            }, 5000);
        }
        setInterval(createFlower, 150);
    </script>

    <div class="container-main">
        <form class="form-signin" method="POST">
            <input type="hidden" name="_token" value="JEGpj36vMoqzUAPDoHWTY8Y4jJiy4t0mhPST6nds">

            <img src="assets/images/AAAKVC.png" class="logo-naya" alt="Logo NAYA">

            <h4 class="title-form">Đăng ký Sever1</h4>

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

            <button class="btn btn-register" type="submit">Xác nhận đăng ký ngay</button>

            <br>
            <a class="blinking-text" href="login">Đã có tài khoản? Đăng nhập ngay</a>
        </form>
    </div>
</body>

</html>