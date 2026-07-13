<?php
include_once 'head.php';
?>

<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f9;
        margin: 0;
        padding: 0;
    }

    .container-fluid {
        background-color: #FFA500;
        padding: 20px;
        border-radius: 8px;
    }

    .post-title {
        color: #ff0000;
        font-weight: bold;
        font-size: 1.6rem;
        margin-bottom: 15px;
        text-shadow: 1px 1px 1px black;
    }
	.btn-row {
    display: flex;
    justify-content: center;
    gap: 20px;           /* Khoảng cách giữa các nút */
    flex-wrap: wrap;     /* Tự động xuống dòng trên màn hình nhỏ */
    margin: 20px 0;
    }

    .post-item {
        background-color: #ADD8E6;
        border: 2px solid #ffffff;
        border-radius: 10px;
        padding: 15px;
        color: black;
		font-weight: bold;
        margin-bottom: 20px;
    }

    .post-item .post-title {
        color: #ff4444;
        font-size: 1.3rem;
        text-shadow: 1px 1px 1px black;
    }

    .btn-download {
        display: inline-block;
        background-color: #FFD700;
        color: #000;
        padding: 8px 16px;
        margin: 5px 0;
        border-radius: 5px;
        text-decoration: none;
        font-weight: bold;
    }

    .btn-download:hover {
        background-color: #FFC107;
        color: #000;
    }

    .img-guide {
    display: block;
    margin: 10px auto 15px auto;
    max-width: 100%;
    height: auto;
    border: 2px solid #fff;
    border-radius: 8px;
}

    .text-black-bold {
        color: black !important;
        font-weight: bold !important;
    }
</style>

<div class="container-fluid">
    <div class="post-title">
    <img src="assets/images/11112.png" alt="Nhân vật Testfihg" class="title-icon">
    Hướng Dẫn Cài Đặt Game "Testfihgt" trên iPhone (iOS)
</div>
    <hr>

    <div class="post-item">
    <div class="post-title">🚀 Cài Đặt Qua Ứng Dụng TestFlight</div>

    <p class="text-black-bold">Game "Testfihgt" hiện đang được phát hành thử nghiệm thông qua nền tảng <strong>TestFlight</strong> của Apple.</p>

    <p><strong>Bước 1:</strong> Tải ứng dụng <strong>TestFlight</strong> từ App Store:</p>

    <!-- ✅ Nút bước 1 - căn giữa -->
    <div style="text-align: center;">
        <a class="btn btn-menu btn-success fw-semibold active" href="https://apps.apple.com/app/testflight/id899247664" target="_blank">📲 Tải TestFlight (App Store)</a>
    </div>

    <img class="img-guide" src="assets/images/anhtf.jpg" alt="Tải TestFlight từ App Store">

    <p><strong>Bước 2:</strong> Nhấn vào link bên dưới để tham gia chương trình thử nghiệm game <strong>Testfihgt</strong>:</p>

    <!-- ✅ Nút bước 2 - căn giữa -->
    <div style="text-align: center;">
        <a class="btn btn-menu btn-success fw-semibold active" href="https://testflight.apple.com/join/PtjCsdRq" target="_blank">🕹️ Ấn vô đây</a>
    </div>

    <img class="img-guide" src="assets/images/beta.jpg" alt="Tham gia TestFlight game Testfihg">

    <p><strong>Bước 3:</strong> Sau khi đồng ý, bạn sẽ thấy nút <code style="font-weight: bold; font-size: 1rem;">Cài Đặt</code>
 để cài đặt game trực tiếp trên iPhone.</p>

    <img class="img-guide" src="assets/images/caidat.jpg" alt="Cài đặt game Testfihg">

    <p class="text-black-bold">✅ Sau khi cài xong, bạn có thể mở game và bắt đầu chơi như bình thường.</p>
</div>
</div>
