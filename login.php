<?php
include_once 'head.php';
$_alert = '';
if ($_login == null) {
    if (isset($_POST['username'])) {
        // Kết nối lại database nếu cần (tùy cấu hình file head của bạn)
        $conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
        $user = mysqli_real_escape_string($conn, trim($_POST['username']));
        $pass = mysqli_real_escape_string($conn, trim($_POST['password']));

        $select = _fetch(_select("*", 'account', "username='$user'"));

        if ($select == null) {
            $_alert = '<div class="alert alert-danger" style="border-radius:15px; font-size:14px; margin-bottom:15px;">⚠️ Tài khoản không tồn tại!</div>';
        } else {
            if ($select['ban'] < 0) {
                $_alert = '<div class="alert alert-warning" style="border-radius:15px; font-size:14px; margin-bottom:15px;">🚫 Tài khoản bị khóa!</div>';
            } else if ($select['password'] == $pass) {
                $_SESSION['account'] = $user;
                $_SESSION['server'] = 1;
                $_alert = '<div class="alert alert-success" style="border-radius:15px; font-size:14px; margin-bottom:15px;">🎉 Đăng nhập thành công! Đang vào...</div>';
                echo "<script>setTimeout(function(){ window.location.href = '/profile'; }, 1500);</script>";
            } else {
                $_alert = '<div class="alert alert-danger" style="border-radius:15px; font-size:14px; margin-bottom:15px;">⚠️ Sai mật khẩu!</div>';
            }
        }
    }
} else {
    header("location:/profile");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập SV1 - <?php echo $sv_code ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Bangers&family=Roboto:wght@700&display=swap" rel="stylesheet">

    <style>
        /* 1. CĂN GIỮA TOÀN BỘ VÀ NỀN */
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('assets/images/bg_login.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            /* Căn giữa ngang */
            align-items: center;
            /* Căn giữa dọc */
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
            overflow-x: hidden;
            overflow-y: auto !important;
            /* Cho phép vuốt trên điện thoại */
            font-family: 'Roboto', sans-serif;
        }

        /* 2. HIỆU ỨNG HOA MAI RƠI */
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

        /* 3. KHUNG VIỀN CHẠY QUANH (FIX LỆCH) */
        .border-box {
            position: relative;
            width: 100%;
            max-width: 420px;
            /* Độ rộng tối ưu */
            padding: 5px;
            background: linear-gradient(0deg, #fff, #ffc107, #fff);
            background-size: 100% 200%;
            animation: border-run 2s linear infinite;
            border-radius: 40px;
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.6);
            z-index: 10;
            margin: auto;
            /* Tự động đẩy vào giữa */
        }

        @keyframes border-run {
            0% {
                background-position: 0% 0%;
            }

            100% {
                background-position: 0% 200%;
            }
        }

        /* 4. KHUNG TRẮNG BÊN TRONG */
        .form-signin {
            background: rgba(255, 255, 255, 0.98);
            padding: 40px 30px;
            border-radius: 36px;
            text-align: center;
            position: relative;
            overflow: hidden;
            width: 100%;
            box-sizing: border-box;
        }

        /* 5. LOGO VÀ CHỮ NHẤP NHÁY */
        .logo-main {
            max-width: 260px;
            width: 100%;
            margin-bottom: 15px;
            filter: drop-shadow(0 0 10px #ffc107);
            animation: logoGlow 1.5s infinite alternate ease-in-out;
        }

        @keyframes logoGlow {
            from {
                transform: scale(1);
                filter: drop-shadow(0 0 5px #ffc107);
            }

            to {
                transform: scale(1.08);
                filter: drop-shadow(0 0 20px #ff5722);
            }
        }

        .title-nro {
            font-family: 'Bangers', cursive;
            color: #f38000;
            font-size: 38px;
            margin-bottom: 25px;
            letter-spacing: 2px;
            animation: neonFlash 0.8s infinite alternate;
        }

        @keyframes neonFlash {
            from {
                opacity: 1;
                text-shadow: 0 0 12px #ff9d00, 0 0 5px #fff;
            }

            to {
                opacity: 0.7;
                text-shadow: 0 0 3px #fff;
            }
        }

        /* 6. INPUT VÀ NÚT BẤM */
        .form-control {
            background: #fdfdfd !important;
            border: 2px solid #eee !important;
            border-radius: 15px !important;
            padding: 15px !important;
            margin-bottom: 15px;
            width: 100%;
            box-sizing: border-box;
            font-weight: 600;
            font-size: 16px;
        }

        .btn-submit {
            background: linear-gradient(180deg, #ff9d00, #ef6c00) !important;
            border: none !important;
            border-bottom: 4px solid #c25e00 !important;
            color: white !important;
            font-weight: 900 !important;
            padding: 18px;
            border-radius: 18px;
            width: 100%;
            font-size: 22px;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.2s;
            animation: pulseBtn 2s infinite;
        }

        @keyframes pulseBtn {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.04);
                filter: brightness(1.1);
            }
        }

        /* 7. LINK ĐĂNG KÝ */
        .reg-link {
            display: inline-block;
            margin-top: 25px;
            color: #f38000;
            text-decoration: none;
            font-weight: bold;
            font-size: 18px;
            animation: flashLink 0.6s infinite;
        }

        @keyframes flashLink {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.5;
                color: #ff0000;
                transform: scale(1.1);
            }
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
        setInterval(createFlower, 150); // Hoa rơi dày đặc
    </script>

    <div class="border-box">
        <main class="form-signin">
            <img src="assets/images/AAAKVC.png" class="logo-main" alt="Logo">

            <div class="title-nro">LOGIN SERVER 1</div>

            <?php if (!empty($_alert)) echo $_alert; ?>

            <form method="POST">
                <input type="text" class="form-control" placeholder="Tên tài khoản cư dân" required name="username" autofocus>
                <input type="password" class="form-control" placeholder="Mật khẩu bảo mật" required name="password">

                <button class="btn-submit" type="submit">VÀO GAME NGAY</button>
            </form>

            <div class="text-center">
                <a class="reg-link" href="register">
                    🔥 CHƯA CÓ NICK? ĐĂNG KÝ 🔥
                </a>
            </div>
        </main>
    </div>
</body>

</html>