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
        font-weight: bold;
        font-size: 1.6rem;
        margin-bottom: 15px;
        text-shadow: 1px 1px 1px black;
    }

    .btn-row {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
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

    .text-black-bold {
        color: black !important;
        font-weight: bold !important;
    }

    .rainbow-text {
        font-weight: bold;
        background: linear-gradient(270deg, red, orange, yellow, green, blue, indigo, violet, red);
        background-size: 800% 800%;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: rainbowMove 5s linear infinite;
        text-shadow: 2px 2px 2px black;
    }

    @keyframes rainbowMove {
        0% { background-position: 0% 50%; }
        100% { background-position: 100% 50%; }
    }

    @keyframes sparkle {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.3; }
    }

    .sparkle-text {
        position: relative;
        display: inline-block;
        color: #fff;
        font-weight: bold;
        text-shadow:
            0 0 5px #fff,
            0 0 10px #ff00de,
            0 0 20px #ff00de,
            0 0 30px #ff00de,
            0 0 40px #ff00de;
    }

    .sparkle-text::after {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        width: 8px;
        height: 8px;
        background: white;
        border-radius: 50%;
        filter: drop-shadow(0 0 6px #ff00de);
        animation: sparkle 1.5s infinite ease-in-out;
        transform: translateX(-50%);
        pointer-events: none;
    }

    @keyframes moveX {
        0%, 100% { transform: translateX(0); }
        50% { transform: translateX(15px); }
    }

    .move-horizontal {
        display: inline-block;
        animation: moveX 3s ease-in-out infinite;
    }

    @keyframes moveY {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(10px); }
    }

    .move-vertical {
        display: inline-block;
        animation: moveY 3s ease-in-out infinite;
    }
</style>

<div class="container-fluid">
    <div class="post-title rainbow-text move-horizontal">
        <img src="assets/images/11112.png" alt="Ngọc Rồng NAYA" class="title-icon">
        CHÀO MỪNG TÂN THỦ NGỌC RỒNG NAYA!
    </div>
    <hr>

    <div class="post-item">
        <div class="post-title sparkle-text move-vertical">
            🔥 NGỌC RỒNG NAYA CHÍNH THỨC RA MẮT! 🔥
        </div>

        <div class="btn-row">
            <a class="btn-download" href="https://nronaya.online/" target="_blank">🌐 Web tải game</a>
            <a class="btn-download" href="https://zalo.me/g/utjpad783" target="_blank">🐉 Tham gia Box Zalo</a>
        </div>

        <hr>

        <div style="white-space: pre-line; font-weight: bold; color: black;">
✨ NGỌC RỒNG NAYA – TRỞ VỀ TUỔI THƠ  ✨
🗓️ Khai mở Test: 2/2/2026
🔊🔊Ngọc Rồng Naya( Chuẩn bị mở Test)
💯- CÀY là Vip
🌹 Chức năng trang bị Ấn Cốt 
🌹 Tinh Linh Chúc Phúc cày là có chỉ số không cần nạp 
🌹 Sever có live thường xuyên và phát code 
✅ Nâng set kích hoạt
✅ FREE SKH 3 map đầu
✅ Đập đồ tối đa 8⭐
✅ Phó bản đầy đủ – Hoạt động xuyên suốt cả ngày
✅- Tỉ lệ đập đồ , rơi đồ cực cao
 - Có nhiều loại đệ khác nhau , từ đệ thường đến đệ vip
✅- Boss đa dạng nhiều tính năng siêu ngon, hấp dẫn
✅- Cải trang , pet , đeo lưng chỉ số ngon
✅- Cải trang độc lạ bắt mắt chỉ số ngon chỉ có trong Ngọc Rồng Naya
✅- Sever dame gốc siêu cuốn cân bằng giữa 3 hành tinh
✅- Gameplay đa dạng, cân bằng
✅- Nhiều tính năng mới và đa dạng hơn cho ae trải nghiệm
- Cùng quét boss rơi trang bị thần và các vật phẩm mua đồ siêu vip xịn
- Sân chơi lành mạnh, hỗ trợ nhiệt tình 
Đầy đủ phiên bản: adr-ios-pc
<span style="color: blue; font-weight: bold;">💖 💗 - Nhiều cải trang lạ mắt sáng tạo danh hiệu cá nhân chỉ độc quyền của sever Naya
💖 💗 - Sever Naya chính là Nachi hiện tại 1 sever đã lâu an tâm không sập không lùa gà thương hiệu sever là mang đến nhiều đồ mới, cải trang mới xịn xò </span>
❤️- Đội ngũ admin nhiệt huyết tận tâm update fix lỗi liên tục mong anh em đóng góp ý kiến
❤️- Event hàng tuần cho ae tham gia
Sự kiện live phát đồ hằng tuần
Chừng chờ gì nữa hãy vào sever trở thành 1 người chơi siêu khủng siêu vip nào mọi người!!!!
<span style="color: red; font-weight: bold;">
=> 🚫 ❌ Naya chính là ngọc rồng nachi của lúc trước đảm bảo an tâm tuyệt đối tránh sever fake của bản thể Nachi
( ví dụ rác nrolove)  ⚠ Anh Em cẩn thận tránh bị lùa!!!
</span>
Tham gia ngay:
🔗 Link box Zalo Box Tân Binh Naya (Test) :https://zalo.me/g/utjpad783
🔗 Link web :https://nronaya.online/
        </div>
    </div>
</div>
