<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Làng Nghề Truyền Thống Việt Nam</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600&family=Lora:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="logo">
            <h2>Làng Nghề Việt</h2>
        </div>
        <nav>
            <ul>
                <li><a href="index.php" class="active">Trang Chủ</a></li>
                <li><a href="lang-nghe.php">Danh Sách Làng Nghề</a></li>
                <li><a href="san-pham.php">Sản Phẩm Nổi Bật</a></li>
                <li><a href="lien-he.php">Liên Hệ</a></li>
            </ul>
        </nav>
    </header>

    <section class="banner banner-anh">
        <div class="banner-content">
            <h1>Khám Phá Làng Nghề Truyền Thống Việt Nam</h1>
            <p>Nơi lưu giữ hồn văn hóa và tinh hoa thủ công lâu đời của dân tộc.</p>
            <a href="lang-nghe.php" class="btn-xem">Khám Phá Ngay</a>
        </div>
    </section>

    <main>

        <section class="container gioi-thieu">
            <h2 class="section-title">Giới Thiệu</h2>
            <p>
                Làng nghề truyền thống là nơi nhiều thế hệ cùng gìn giữ một nghề thủ công,
                từ nặn gốm, dệt lụa đến khắc tranh, đan tre. Trang web này giới thiệu một số
                làng nghề tiêu biểu của Việt Nam và những sản phẩm đã làm nên tên tuổi của họ.
            </p>
        </section>

        <section class="container">
            <h2 class="section-title">Làng Nghề Tiêu Biểu</h2>

            <div class="grid-langnghe">

                <a href="bat-trang.php" class="card">
                    <img src="images/langgombattrang.webp" alt="Làng Gốm Bát Tràng" loading="lazy">
                    <div class="card-body">
                        <h3>Làng Gốm Bát Tràng</h3>
                        <p>Nổi tiếng với các sản phẩm gốm sứ tinh xảo, lịch sử hàng trăm năm tại Hà Nội.</p>
                    </div>
                </a>

                <a href="van-phuc.php" class="card">
                    <img src="images/langluavanphuc.webp" alt="Làng Lụa Vạn Phúc" loading="lazy">
                    <div class="card-body">
                        <h3>Làng Lụa Vạn Phúc</h3>
                        <p>Làng lụa ở Hà Đông, Hà Nội, nổi tiếng với những tấm lụa tơ tằm mềm mịn dùng để may áo dài và khăn.</p>
                    </div>
                </a>

                <a href="dong-ho.php" class="card">
                    <img src="images/langtranhdongho.jpg" alt="Làng Tranh Đông Hồ" loading="lazy">
                    <div class="card-body">
                        <h3>Làng Tranh Đông Hồ</h3>
                        <p>Làng tranh dân gian ở Thuận Thành, Bắc Ninh. Tranh được in bằng ván khắc gỗ, thường vẽ cảnh sinh hoạt và ngày Tết.</p>
                    </div>
                </a>

                <a href="dai-bai.php" class="card">
                    <img src="images/langducdongdaibai.jpg" alt="Làng Đúc Đồng Đại Bái" loading="lazy">
                    <div class="card-body">
                        <h3>Làng Đúc Đồng Đại Bái</h3>
                        <p>Làng đúc đồng ở Gia Bình, Bắc Ninh, làm các sản phẩm như chuông, tượng, lư hương và đồ thờ.</p>
                    </div>
                </a>

                <a href="tho-cam.php" class="card">
                    <img src="images/langdetthocam.webp" alt="Làng Dệt Thổ Cẩm" loading="lazy">
                    <div class="card-body">
                        <h3>Làng Dệt Thổ Cẩm</h3>
                        <p>Nét đẹp văn hóa dệt thủ công độc đáo của đồng bào các dân tộc thiểu số.</p>
                    </div>
                </a>

                <a href="may-tre.php" class="card">
                    <img src="images/langmaytredan.jpg" alt="Làng Mây Tre Đan" loading="lazy">
                    <div class="card-body">
                        <h3>Làng Mây Tre Đan</h3>
                        <p>Sản phẩm thủ công mỹ nghệ từ mây tre mang giá trị thực tiễn và xuất khẩu cao.</p>
                    </div>
                </a>

            </div>

            <p class="nut-giua"><a href="lang-nghe.php" class="btn-xem">Xem tất cả làng nghề</a></p>
        </section>

        <!-- LỐI TẮT SANG CÁC TRANG KHÁC: cả khối card là một liên kết -->
        <section class="nen-trang">
            <div class="container">
                <h2 class="section-title">Khám Phá Trang Web</h2>

                <div class="grid-langnghe">

                    <a href="lang-nghe.php" class="card">
                        <div class="card-body">
                            <h3>Danh Sách Làng Nghề</h3>
                            <p>Xem các làng nghề tiêu biểu và nghề thủ công của từng nơi.</p>
                        </div>
                    </a>

                    <a href="san-pham.php" class="card">
                        <div class="card-body">
                            <h3>Sản Phẩm Nổi Bật</h3>
                            <p>Những sản phẩm thủ công làm nên tên tuổi của các làng nghề.</p>
                        </div>
                    </a>

                    <a href="lien-he.php" class="card">
                        <div class="card-body">
                            <h3>Liên Hệ</h3>
                            <p>Thông tin sinh viên thực hiện và cách liên lạc.</p>
                        </div>
                    </a>

                </div>
            </div>
        </section>

    </main>

    <footer>
        <p>&copy; 2026 - Đồ án cơ sở ngành | Sinh viên thực hiện: Nguyễn Minh Khang</p>
    </footer>

</body>
</html>
