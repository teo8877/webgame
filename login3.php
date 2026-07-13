<?php
include_once 'head.php';
$_alert = '';

if ($_login == null) {
    if (isset($_POST['username'])) {
        $user = mysqli_real_escape_string(connect_sv(3), trim($_POST['username']));
        $pass = mysqli_real_escape_string(connect_sv(3), trim($_POST['password']));
        $select = _fetch(_select("*", 'account', "username='$user'"), connect_sv(3));

        if ($select == null) {
            $_alert = '<div class="alert alert-danger">⚠️ Thông tin không chính xác!</div>';
        } else {
            if ($select['ban'] < 0) {
                $_alert = '<div class="alert alert-danger">🚫 Tài khoản bị khóa!</div>';
            } else if ($select['password'] == $pass) {
                $_SESSION['account'] = $user;
                $_SESSION['server'] = 3;
                $_alert = '<div class="alert alert-success">✔️ Đăng nhập thành công!</div>';
                echo "<script>setTimeout(function(){ window.location.href = '/profile'; }, 1000);</script>"; 
            } else {
                $_alert = '<div class="alert alert-danger">⚠️ Sai mật khẩu!</div>';
            }
        }
    }
} else {
    header("Location: /profile");
    exit();
}
?>

<head>
    <title>Đăng nhập SV3 - NAYA</title>
    <link href="https://fonts.googleapis.com/css2?family=Bangers&family=Roboto:wght@900&display=swap" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/images/bg_login.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex; align-items: center; justify-content: center;
            min-height: 100vh; margin: 0;
            overflow-y: auto !important;
            font-family: 'Roboto', sans-serif; /* Đổi font hiện đại */
        }

        /* ----- HOA MAI RƠI ----- */
        .flower-loader { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 1; }
        .dot { position: absolute; top: -50px; animation: fall linear infinite; user-select: none; }
        @keyframes fall { to { transform: translateY(105vh) rotate(360deg); } }

        /* ----- KHUNG FORM ----- */
        .form-signin {
            width: 90%; max-width: 420px; padding: 40px 30px;
            background: rgba(255, 255, 255, 0.98);
            border-radius: 40px;
            box-shadow: 0 0 40px rgba(255, 193, 7, 0.5);
            border: 4px solid #ffc107;
            position: relative; z-index: 10;
            text-align: center;
        }

        /* ----- LOGO NHẤP NHÁY ----- */
        .logo-login {
            max-width: 260px; width: 100%; margin-bottom: 20px;
            filter: drop-shadow(0 0 10px #ffc107);
            animation: logoFlash 1.5s infinite alternate ease-in-out;
        }
        @keyframes logoFlash {
            from { filter: drop-shadow(0 0 5px #ffc107); transform: scale(1); }
            to { filter: drop-shadow(0 0 25px #ff5722); transform: scale(1.08); }
        }

        /* ----- CHỮ "ĐĂNG NHẬP" NHẤP NHÁY MẠNH ----- */
        .title-sv2 {
            font-family: 'Bangers', cursive; /* Font kiểu Comic/Game */
            font-size: 35px; letter-spacing: 2px;
            margin-bottom: 25px;
            color: #f44336;
            text-shadow: 2px 2px 0px #ffeb3b;
            animation: neonLight 0.8s infinite alternate; /* Nhấp nháy kiểu đèn Neon */
        }
        @keyframes neonLight {
            from { opacity: 1; text-shadow: 0 0 10px #fff, 0 0 20px #f44336; }
            to { opacity: 0.7; text-shadow: 0 0 5px #fff, 0 0 10px #ffeb3b; }
        }

        /* ----- Ô NHẬP LIỆU ----- */
        .form-control {
            border-radius: 20px; height: 55px; margin-bottom: 15px;
            border: 2px solid #ddd; padding: 0 20px; font-size: 16px;
            transition: 0.3s; width: 100%; box-sizing: border-box;
        }
        .form-control:focus {
            border-color: #f44336; box-shadow: 0 0 15px rgba(244, 67, 54, 0.3);
            outline: none;
        }

        /* ----- NÚT BẤM NHẤP NHÁY VÀ RUNG ----- */
        .btn-primary {
            background: linear-gradient(45deg, #f44336, #ff9800);
            border: none; border-radius: 20px; padding: 18px;
            font-weight: 900; font-size: 20px; color: #fff;
            text-transform: uppercase; width: 100%; cursor: pointer;
            box-shadow: 0 8px 20px rgba(244, 67, 54, 0.5);
            animation: pulseBtn 2s infinite; /* Nhấp nháy nút */
        }
        @keyframes pulseBtn {
            0% { transform: scale(1); box-shadow: 0 8px 20px rgba(244, 67, 54, 0.5); }
            50% { transform: scale(1.03); box-shadow: 0 12px 30px rgba(244, 67, 54, 0.8); }
            100% { transform: scale(1); box-shadow: 0 8px 20px rgba(244, 67, 54, 0.5); }
        }

        /* ----- LINK ĐĂNG KÝ NHẤP NHÁY ----- */
        .blinking-link {
            display: inline-block; margin-top: 20px;
            font-weight: bold; font-size: 17px;
            color: #d32f2f !important; text-decoration: none;
            animation: flashText 0.5s infinite; /* Nhấp nháy nhanh */
        }
        @keyframes flashText {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.1); color: #ffeb3b !important; }
        }

        .alert { border-radius: 15px; margin-bottom: 15px; font-weight: bold; }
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
        setInterval(createFlower, 150); // Rơi dày đặc hơn chút nữa
    </script>

    <main style="width: 100%; display: flex; justify-content: center; padding: 30px 0;">
        <form class="form-signin" method="POST">
            <img src="assets/images/AAAKVC.png" class="logo-login" alt="Logo">
            
            <div class="title-sv2">LOGIN LIÊN SERVER 1 - 2</div>
            
            <?php if (!empty($_alert)) echo $_alert; ?>

            <input type="text" class="form-control" placeholder="Tên tài khoản..." required name="username" autofocus>
            <input type="password" class="form-control" placeholder="Mật khẩu..." required name="password">

            <button class="btn btn-primary" type="submit">VÀO GAME NGAY</button>
            
            <div class="text-center">
                <a class="blinking-link" href="register3">🔥 CHƯA CÓ NICK? ĐĂNG KÝ 🔥</a>
            </div>
        </form>
    </main>
</body>