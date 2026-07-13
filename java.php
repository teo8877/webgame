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
        background-color: #FFA500; /* Nền cam */
        padding: 20px;
        border-radius: 8px;
    }

    .post-title {
        color: #ff0000; /* 🔴 Đỏ đậm */
        font-weight: bold;
        font-size: 1.6rem;
        margin-bottom: 15px;
        text-shadow: 1px 1px 1px black; /* Làm chữ rõ hơn */
    }

    .post-item {
        background-color: #007bff; /* Nền xanh dương */
        border: 2px solid #ffffff;
        border-radius: 10px;
        padding: 15px;
        color: white;
        margin-bottom: 20px;
    }

    .post-item .post-title {
        color: #ff4444; /* 🔴 Tiêu đề trong khung – đỏ tươi rõ nét */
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

    ul {
        padding-left: 20px;
    }

    /* CHỈNH CHO NHÓM NÚT CỦA PC */
    .btn-group-left {
        display: flex;
        justify-content: flex-start; /* căn sang trái */
        gap: 10px; /* khoảng cách giữa các nút */
        margin-bottom: 15px;
    }

    .btn-group-left .btn-menu {
        /* nếu muốn, giới hạn kích thước nút */
        /* ví dụ: max-width: 200px; */
    }
	.text-black-bold {
    color: black !important;
    font-weight: bold !important;
}

</style>

<div class="container-fluid">
    <div class="post-title">📥 Hướng Dẫn Tải Java Cho Game</div>
    <hr>

    <!-- PC Windows -->
    <div class="post-item">
        <div class="post-title">💻 Đối với máy tính (PC - Windows):</div>
        <p class="text-black-bold">Bạn cần tải và cài đặt 2 phần mềm sau:</p>
        <div class="btn-group-left">
            <a class="btn btn-menu btn-success fw-semibold active" href="/path/to/jarfile.jar">🔗Tải Jar</a>
            <a class="btn btn-menu btn-success fw-semibold active" href="/path/to/agenchip.exe">🔗Tải Agenchip</a>
        </div>
        <p class="text-black-bold">Sau khi tải xong, mở từng file để cài đặt và bạn có thể chơi game Java trên PC.</p>
    </div>

    <!-- Điện thoại Android -->
    <div class="post-item">
        <div class="post-title">📱 Đối với điện thoại (Android - Java J2ME):</div>
        <p class="text-black-bold">Để chơi game Java trên điện thoại Android, bạn cần tải ứng dụng sau:</p>
        <ul>
            <li>
                <a class="btn btn-menu btn-success fw-semibold active" href="/path/to/agenchip.exe">🔗 J2ME Loader (CH Play)</a>
            </li>
            <li>
             <p class="text-black-bold">Hoặc tìm trên Google: <em>“J2ME Loader APK”</em>
			 <div class="btn-group-left">
			 <a class="btn btn-menu btn-success fw-semibold active" href="/path/to/jarfile.jar">🔗Tải Jar</a>
            </li>
        </ul>
        <p class="text-black-bold">Sau khi cài đặt, hãy tải file <strong>.jar</strong> của game về máy và mở bằng J2ME Loader để chơi.</p>
    </div>
</div>
