<?php
include_once 'hidden/set.php';
global $title, $description, $keywords, $author, $DOMAIN, $sv_name;
//error_reporting(0);
?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <link rel="icon" href="AAAKVC.png">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="theme-color" content="#000000">
    <meta name="title" content="<?php echo htmlspecialchars($title); ?>">
    <meta name="description" content="<?php echo htmlspecialchars($description); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($keywords); ?>">
    <meta name="author" content="<?php echo htmlspecialchars($author); ?>">

    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo htmlspecialchars($DOMAIN); ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($description); ?>">
    <meta property="og:image" content="/cover.png">
    <meta property="og:image:alt" content="<?php echo htmlspecialchars($sv_name); ?>">


    <title><?php echo htmlspecialchars($sv_name); ?></title>

    <link rel="shortcut icon" type="img/fav.png" href="assets/images/favicon-32x32.png" />
    <link rel="stylesheet" href="/assets/css/all.min.css" />
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/styles.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
    <script src="/assets/js/jquery.js"></script>
    <script src="/assets/js/sweetalert2.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js" defer></script>
    <script src="bktne/static/js/bootstrap.min.js" defer></script>
    <script src="bktne/static/js/notiflix-aio.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12" defer></script>
    <script src="bktne/static/js/TiMi_v%3D1.1.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/disable-devtool/disable-devtool.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.dropdown-toggle').on('click', function(e) {
                e.preventDefault();
                $(this).next('.dropdown-menu').toggleClass('show');
            });
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.dropdown').length) {
                    $('.dropdown-menu').removeClass('show');
                }
            });
        });
    </script>

    <link href="bktne/static/css/main.a238f600_v%3D1.1.css" rel="stylesheet">
    <style>
        body {
            -webkit-touch-callout: none;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            -o-user-select: none;
            user-select: none;
            /* Đảm bảo hoa không làm đơ trang */
            overflow-x: hidden;
        }

        .dropdown-menu {
            border-radius: 20px;
            border: 3px solid #ff9d00;
            background: linear-gradient(135deg, #fffcf5 0%, #fff3e0 100%);
            box-shadow: 0 15px 45px rgba(230, 81, 0, 0.4);
            padding: 15px;
            min-width: 250px;
            transform-origin: top;
            animation: gameMenuOpen 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
            border-bottom: 6px solid #e65100;
        }

        @keyframes gameMenuOpen {
            0% { opacity: 0; transform: scale(0.7) translateY(-20px) rotateX(-30deg); }
            100% { opacity: 1; transform: scale(1) translateY(0) rotateX(0deg); }
        }

        .dropdown-item {
            position: relative;
            padding: 15px 20px;
            margin-bottom: 8px;
            border-radius: 12px;
            background: #fff;
            border: 2px solid #ffe0b2;
            color: #d84315 !important;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
        }

        .dropdown-item:last-child {
            margin-bottom: 0;
        }

        .dropdown-item i {
            font-size: 1.2em;
            margin-right: 10px;
            color: #ff9800;
        }

        .dropdown-item::after {
            content: "ONLINE";
            font-size: 10px;
            background: #4caf50;
            color: #fff;
            padding: 2px 8px;
            border-radius: 20px;
            margin-left: 10px;
            box-shadow: 0 0 8px rgba(76, 175, 80, 0.5);
        }

        .dropdown-item:hover {
            background: linear-gradient(90deg, #ff9d00, #ff5722);
            color: #fff !important;
            border-color: #bf360c;
            transform: scale(1.05) translateX(10px);
            box-shadow: 0 5px 15px rgba(239, 108, 0, 0.4);
        }

        .dropdown-item:hover i {
            color: #fff;
            animation: spinIcon 0.5s linear;
        }

        @keyframes spinIcon {
            100% { transform: rotate(360deg); }
        }

        .dropdown-item:hover::after {
            background: #fff;
            color: #ff5722;
        }

        .btn-register-highlight {
            background: linear-gradient(180deg, #ff4e50, #f9d423) !important;
            border: none !important;
            color: #fff !important;
            font-weight: 900 !important;
            box-shadow: 0 0 15px rgba(255, 78, 80, 0.6);
            animation: pulseAttention 1.5s infinite !important;
            position: relative;
        }

        @keyframes pulseAttention {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 78, 80, 0.7); }
            50% { transform: scale(1.05); box-shadow: 0 0 0 12px rgba(255, 78, 80, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 78, 80, 0); }
        }

        .btn-register-highlight::before {
            content: "HOT";
            position: absolute;
            top: -12px;
            right: -5px;
            background: #ff0000;
            color: #fff;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 5px;
            font-weight: bold;
            box-shadow: 0 0 8px rgba(255, 0, 0, 0.8);
            z-index: 100;
            border: 1px solid #fff;
        }

        /* HIỆU ỨNG HOA MAI */
        .flower-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 9999;
        }

        .dot {
            position: absolute;
            top: -50px;
            animation: fall linear infinite;
            user-select: none;
        }

        @keyframes fall {
            to {
                transform: translateY(105vh) rotate(360deg);
            }
        }
    </style>
    <script type="text/JavaScript">
        function killCopy(e){ return false } function reEnable(){ return true } document.onselectstart=new Function (“return false”) if (window.sidebar){ document.onmousedown=killCopy document.onclick=reEnable }
    </script>
    <script>
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
        });
        document.onkeydown = function(e) {
            if (e.ctrlKey && e.shiftKey && e.keyCode == 73) {
                return false;
            }
            if (e.ctrlKey && e.shiftKey && e.keyCode == 74) {
                return false;
            }

            if (e.ctrlKey && e.shiftKey && e.keyCode == 67) {
                return false;
            }
            if (e.keyCode == 123) {
                return false;
            }
        };

        document.addEventListener('contextmenu', event => event.preventDefault());
        document.onkeydown = function(e) {
            if (e.keyCode == 123) return false; // F12
            if (e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) return false; // Ctrl+Shift+I
        }
    </script>
</head>

<body>
    <div class="flower-loader" id="flowerContainer"></div>

    <script>
        function createFlower() {
            const container = document.getElementById('flowerContainer');
            if (!container) return;
            const dot = document.createElement('div');
            dot.className = 'dot';

            // Danh sách icon: Cỏ 4 lá và Trái tim màu đỏ
            const icons = ['<span style="color: #ff0000; text-shadow: 0 0 5px #fff;">🌺 </span>', '<span style="color: #ff0000; text-shadow: 0 0 5px #fff;">♥</span>'];

            // Chọn ngẫu nhiên 1 trong 2
            dot.innerHTML = icons[Math.floor(Math.random() * icons.length)];

            dot.style.left = Math.random() * 100 + 'vw';
            dot.style.animationDuration = (Math.random() * 3 + 2) + 's';
            dot.style.opacity = Math.random() * 0.2 + 0.8;
            dot.style.fontSize = (Math.random() * 10 + 18) + 'px';

            container.appendChild(dot);

            setTimeout(() => {
                dot.remove();
            }, 5000);
        }
        setInterval(createFlower, 600);
    </script>

    <div id="root" style="margin-top: 0; display: flex; flex-direction: column; height: 100vh;">
        <div class="background" style="transform: translate(0, 0);"></div>

        <div id="hello-container"></div>

        <div id="container" class="container" style="flex: 1; margin-top: 0; position: relative; z-index: 10;">
            <div class="main" style="flex: 1;">
                <div class="text-center card" style="margin-top: 0;">
                    <div class="card-body" style="padding-top: 0;">
                        <div>
                            <a href="/"><img class="logo" alt="Logo" src="assets/images/AAAKVC.png" style="width: 100%; max-width: 380px; height: auto;"></a>
                        </div>
                        <div class="mt-3">
                            <?php if ($_login == null) { ?>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="dropdown">
                                            <button class="btn btn-success w-100 py-2 dropdown-toggle" type="button" id="loginDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fas fa-sign-in-alt me-1"></i> Đăng Nhập
                                            </button>
                                            <div class="dropdown-menu w-100 text-center" aria-labelledby="loginDropdown">
                                                <a class="dropdown-item" href="/login"><i class="fas fa-gamepad"></i> Tân Binh Sv1</a>
                                                <a class="dropdown-item" href="/login2"><i class="fas fa-gamepad"></i> Tân Binh Sv2</a>
                                                <a class="dropdown-item" href="/login3"><i class="fas fa-gamepad"></i> Liên Server 1 - 2</a>
                                                <!-- <a class="dropdown-item" href="/login4"><i class="fas fa-gamepad"></i> Tân Binh Sv4</a>
                                                <a class="dropdown-item" href="/login5"><i class="fas fa-gamepad"></i> Liên Sever1</a>
                                                <a class="dropdown-item" href="/login6"><i class="fas fa-gamepad"></i> Super 1</a> -->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="dropdown">
                                            <button class="btn btn-register-highlight w-100 py-2 dropdown-toggle text-white" type="button" id="registerDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fas fa-user-plus me-1"></i> Đăng Ký
                                            </button>
                                            <div class="dropdown-menu w-100 text-center" aria-labelledby="registerDropdown">
                                                <a class="dropdown-item" href="/register"><i class="fas fa-user-plus"></i> Tân Binh Sv1</a>
                                                <a class="dropdown-item" href="/register1"><i class="fas fa-user-plus"></i> Tân Binh Sv2</a>
                                                <a class="dropdown-item" href="/register3"><i class="fas fa-user-plus"></i> Liên Server 1 - 2</a>
                                                <!-- <a class="dropdown-item" href="/register4"><i class="fas fa-user-plus"></i> Tân Binh Sv4</a>
                                                <a class="dropdown-item" href="/register5"><i class="fas fa-user-plus"></i> Liên Sever1</a>
                                                <a class="dropdown-item" href="/register6"><i class="fas fa-user-plus"></i> Super 1</a> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } else { ?>
                                <a class="btn btn-success w-100" href="/profile">
                                    <span><?php echo $_username; ?> - <?php echo number_format($_vnd); ?> VND</span>
                                </a>
                            <?php } ?>
                        </div>
                        <div class="mt-3">
                            <a class="" href="./Downloads/NRONaya.jar">
                                <img class="m-2" height="48" src="../assets/images/button/java.png" alt="Java">
                            </a>
                            <a class="" href="../Downloads/nroNaya.apk">
                                <img class="m-2" height="48" src="../assets/images/button/UfEcaeH.png" alt="APK">
                            </a>
                            <a class="" href="../Downloads/Nro Naya apk2.apk">
                                <img class="m-2" height="48" src="../assets/images/button/UfEcaeH2.png" alt="APK">
                            </a>
                            <a class="" href="../Downloads/nroNaya.ipa">
                                <img class="m-2" height="48" src="../assets/images/button/ufy0Wg0.png" alt="IOS">
                            </a>
                            <a class="" href="../Downloads/Nroios2.ipa">
                                <img class="m-2" height="48" src="../assets/images/button/ufy0Wg02.png" alt="IOS">
                            </a>
                            <a class="" href="https://testflight.apple.com/join/9PMcZxTy">
                                <img class="m-2" height="48" src="../assets/images/button/tf.png" alt="IOSTF">
                            </a>
                            <a class="" href="../Downloads/Ngọc Rồng Naya.rar">
                                <img class="m-2" height="48" src="../assets/images/button/20wNXlA.png" alt="Windows">
                            </a>
                            <a class="" href="../Downloads/Pc-Nro Naya pc2.rar">
                                <img class="m-2" height="48" src="../assets/images/button/20wNXlA2.png" alt="Windows">
                            </a>
                            <a class="" href="../Downloads/Nro Naya.dmg">
                                <img class="m-2" height="48" src="../assets/images/button/macbook.png" alt="Windows">
                            </a>
                            <!-- <a class="" href="nap-tien">
                                <img class="m-2" height="48" src="../assets/images/button/napthe.png" alt="NapThe">
                            </a> -->
                            <a class="" href="https://www.facebook.com/profile.php?id=61581512491369&locale=vi_VN">
                                <img class="m-2" height="48" src="../assets/images/button/fanpage.png" alt="Fanpage">
                            </a>
                            <a class="" href="https://zalo.me/g/utjpad783">
                                <img class="m-2" height="48" src="../assets/images/button/zalo1.png" alt="Boxzalo">
                            </a>
                            <a class="" href="https://zalo.me/g/zkssdp296">
                                <img class="m-2" height="48" src="../assets/images/button/zalo2.png" alt="Boxzalo2">
                            </a>
                            <a class="" href="https://zalo.me/g/kxvxvu134">
                                <img class="m-2" height="48" src="../assets/images/button/zalo3.png" alt="Boxzalo2">
                            </a>
                        </div>
                    </div>
                </div>

                <div class="mb-2">
                    <div class="row text-center justify-content-center row-cols-2 row-cols-lg-6 g-2 g-lg-2 mt-1">
                        <div class="col">
                            <div class="px-2">
                                <a class="btn btn-menu btn-success w-100 fw-semibold active" href="/">Trang chủ</a>
                            </div>
                        </div>
                        <div class="col">
                            <div class="px-2">
                                <a class="btn btn-menu btn-success w-100 fw-semibold false" href="TopQuest">Bảng XH SV1</a>
                            </div>
                        </div>
                        <div class="col">
                            <div class="px-2">
                                <a class="btn btn-menu btn-success w-100 fw-semibold false" href="TopQuestsv2">Bảng XH SV2</a>
                            </div>
                        </div>
                        <div class="col">
                            <div class="px-2">
                                <a class="btn btn-menu btn-success w-100 fw-semibold false" href="TopQuestsv3">Bảng XH Liên Server 1 - 2</a>
                            </div>
                        </div>
                        <!-- <div class="col">
                            <div class="px-2">
                                <a class="btn btn-menu btn-success w-100 fw-semibold false" href="TopQuestsv4">Bảng XH SV4</a>
                            </div>
                        </div> -->
                        <?php if ($_login != null) { ?>
                            <div class="col">
                                <div class="px-2">
                                    <a class="btn btn-menu btn-success w-100 fw-semibold false" href="/profile">Trang cá nhân</a>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body"></div>