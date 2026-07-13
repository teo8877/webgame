<?php
include_once 'head.php';
?>
<!-- Code by VMN -->

<style>
    .post-item {
        background-color: #007bff; /* nền xanh dương */
        border: 2px solid #ffffff; /* viền trắng hoặc bạn đổi thành vàng nếu muốn */
        border-radius: 10px;
        padding: 10px;
        color: white;
    }

    .post-title {
        color: #FFD700; /* Vàng đậm */
        font-weight: bold;
        font-size: 1.25rem;
    }

    .post-link {
        color: white;
        font-size: 1.1rem;
    }

    .post-link:hover {
        color: #ffeb3b; /* Vàng nhạt khi hover */
        text-decoration: underline;
    }

    .post-admin {
        color: red;
        font-weight: bold;
    }
	.gioi-thieu p {
    color: black;
    font-weight: bold;
	}
</style>

<div class="container-fluid p-3" style="background-color: #FFA500;"> <!-- giữ nguyên màu cam -->
    <div class="post-title">Bài viết mới</div>
    <hr>
	
	<div class="post-item d-flex align-items-center my-2">
        <div class="post-image">
            <img src="./assets/images/avt/714.gif" width="60">
        </div>
        <div class="ms-3">
            <a class="fw-bold post-link" href="/tanthu.php">Chào mừng các Tân Binh</a>
            <div class="text-white-50">Đăng bởi <span class="post-admin">Admin</span></div>
        </div>
    </div>

    <!-- 
    <div class="post-item d-flex align-items-center my-2">
        <div class="post-image">
            <img src="./assets/images/avt/714.gif" width="60">
        </div>
        <div class="ms-3">
            <a class="fw-bold post-link" href="/Top.php">Bảng Xếp Hạng</a>
            <div class="text-white-50">Đăng bởi <span class="post-admin">Admin</span></div>
        </div>
    </div> --->

    <!-- Post Item 2 -->
    <div class="post-item d-flex align-items-center my-2">
        <div class="post-image">
            <img src="./assets/images/avt/713.gif" width="60">
        </div>
        <div class="ms-3">
            <a class="fw-bold post-link" href="/giftcode">Giftcode</a>
            <div class="text-white-50">Đăng bởi <span class="post-admin">Admin</span></div>
        </div>
    </div>

    <!-- Post Item 3 -->
    <div class="post-item d-flex align-items-center my-2">
        <div class="post-image">
            <img src="./assets/images/avt/715.gif" width="60">
        </div>
        <div class="ms-3">
            <a class="fw-bold post-link" href="/huong-dan">Cẩm Nang Tân Thủ Cho Người Mới</a>
            <div class="text-white-50">Đăng bởi <span class="post-admin">Admin</span></div>
        </div>
    </div>
</div>
    <div class="mt-4">
        <div class="card-title h5">Giới thiệu</div>
        <hr>
    </div>

    <p>Ngọc Rồng <?php echo htmlspecialchars($sv_code); ?> - Trò Chơi Trực Tuyến</p>

    <p>Ngọc Rồng <?php echo htmlspecialchars($sv_code); ?> là <strong>Trò Chơi Trực Tuyến</strong> với cốt truyện
        xoay
        quanh bộ truyện tranh 7 viên Ngọc Rồng. Người chơi sẽ hóa thân thành một trong những anh hùng của 4 hành
        tinh:
        Trái Đất, Xayda, Namếc và Fide. Cùng luyện tập, tăng cường sức mạnh và kỹ năng. Đoàn kết cùng chiến đấu
        chống
        lại các thế lực hung ác. Cùng nhau tranh tài.</p>

    <p>Đặc điểm nổi bật:</p>
    <ul>
        <li>Thể loại hành động, nhập vai. Trực tiếp điều khiển nhân vật hành động. Dễ chơi, dễ điều khiển nhân vật.
            Đồ
            họa sắc nét. Có phiên bản đồ họa cao cho điện thoại mạnh và phiên bản pixel cho máy cấu hình thấp.</li>
        <li>Cốt truyện bám sát nguyên tác. Người chơi sẽ gặp tất cả nhân vật từ Bunma, Quy lão kame, Jacky-chun, Tàu
            Pảy
            Pảy... cho đến Fide, Pic, Poc, Xên, Broly, đội Bojack.</li>
        <li>Đặc điểm nổi bật nhất: Tham gia đánh doanh trại độc nhãn. Tham gia đại hội võ thuật, Đại chiến vũ trụ.
            Tham
            gia săn lùng ngọc rồng để mang lại điều ước cho bản thân.</li>
    </ul>

    <p><strong>Hãy tham gia ngay và khám phá thế giới Ngọc Rồng <?php echo htmlspecialchars($sv_code); ?>!</strong>
    </p>


    <p class="text-center text-danger">Cơ Bản</p>
    <p style="text-align:center">
        <img alt="" src="../ngocrongonline.com/gif/gif_maphongba.gif" loading="lazy">
        <img alt="" src="../ngocrongonline.com/gif/gif_gif_Saiyain.gif" loading="lazy">
        <img alt="" src="../ngocrongonline.com/gif/gif_supber_kame.gif" loading="lazy">
    </p>

    <p class="text-center text-danger">VIP</p>
    <p style="text-align:center">
        <img alt="" src="../ngocrongonline.com/gif/gif_maphongba_VIP.gif" loading="lazy">
        <img alt="" src="../ngocrongonline.com/gif/gif_gif_Saiyain_VIP.gif" loading="lazy">
        <img alt="" src="../ngocrongonline.com/gif/gif_supber_kame_VIP.gif" loading="lazy">
    </p>
</div>
</div>
</body>

</html>