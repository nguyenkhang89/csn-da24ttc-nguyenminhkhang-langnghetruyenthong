<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sản Phẩm Nổi Bật - Làng Nghề Việt</title>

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
                <li><a href="index.php">Trang Chủ</a></li>
                <li><a href="lang-nghe.php">Danh Sách Làng Nghề</a></li>
                <li><a href="san-pham.php" class="active">Sản Phẩm Nổi Bật</a></li>
                <li><a href="lien-he.php">Liên Hệ</a></li>
            </ul>
        </nav>
    </header>

    <!-- Dải tiêu đề của trang -->
    <section class="banner tieu-de-trang">
        <div class="banner-content">
            <h1>Sản Phẩm Nổi Bật</h1>
            <p>Những sản phẩm thủ công làm nên tên tuổi của các làng nghề.</p>
        </div>
    </section>

    <main class="container">
        <div class="grid-langnghe">

            <!-- Mỗi loại sản phẩm là một card bấm được, dẫn sang trang riêng (san-pham-xxx.html).
                 Làng nghề mới trùng loại sản phẩm thì thêm vào trang loại đó, không cần tạo card mới.
                 Loại sản phẩm hoàn toàn mới: copy một trang san-pham-xxx.html và một card ở đây. -->

            <a href="san-pham-gom.php" class="card">
                <img src="images/GomBatTrang/gommenlam.jpg" alt="Gốm sứ" loading="lazy">
                <div class="card-body">
                    <h3>Gốm sứ</h3>
                    <p>Gốm sứ men lam, men rạn, men hỏa biến và nhiều sản phẩm khác.</p>
                    <span class="xem-them">Xem sản phẩm &rarr;</span>
                </div>
            </a>

            <a href="san-pham-lua.php" class="card">
                <img src="images/LuaVanPhuc/khanlua.jpg" alt="Lụa và tơ tằm" loading="lazy">
                <div class="card-body">
                    <h3>Lụa và tơ tằm</h3>
                    <p>Lụa, gấm và các sản phẩm may mặc, trang trí từ tơ tằm.</p>
                    <span class="xem-them">Xem sản phẩm &rarr;</span>
                </div>
            </a>

            <a href="san-pham-tranh.php" class="card">
                <img src="images/LangTranhDongHo/vinhhoaphuquy.webp" alt="Tranh dân gian" loading="lazy">
                <div class="card-body">
                    <h3>Tranh dân gian</h3>
                    <p>Tranh dân gian in từ ván khắc gỗ.</p>
                    <span class="xem-them">Xem sản phẩm &rarr;</span>
                </div>
            </a>

            <a href="san-pham-dong.php" class="card">
                <img src="images/DucDongDaiBai/dingdongtamkhao.jpeg" alt="Đồ đồng" loading="lazy">
                <div class="card-body">
                    <h3>Đồ đồng</h3>
                    <p>Đồ đồng đúc, khảm và gò thủ công.</p>
                    <span class="xem-them">Xem sản phẩm &rarr;</span>
                </div>
            </a>

            <a href="san-pham-tho-cam.php" class="card">
                <img src="images/DetThoCam/trang-phuc-truyen-thong-cham.jpeg" alt="Thổ cẩm" loading="lazy">
                <div class="card-body">
                    <h3>Thổ cẩm</h3>
                    <p>Thổ cẩm dệt tay với hoa văn riêng của từng vùng.</p>
                    <span class="xem-them">Xem sản phẩm &rarr;</span>
                </div>
            </a>

            <a href="san-pham-may-tre.php" class="card">
                <img src="images/MayTre/noi-that-may-tre-phu-vinh.jpg" alt="Mây tre đan" loading="lazy">
                <div class="card-body">
                    <h3>Mây tre đan</h3>
                    <p>Đồ nội thất, trang trí và mỹ nghệ làm từ mây tre.</p>
                    <span class="xem-them">Xem sản phẩm &rarr;</span>
                </div>
            </a>

            <a href="san-pham-da.php" class="card">
                <img src="images/DaMyNgheNonNuoc/linh-vat-phong-thuy-da.jpeg" alt="Đá mỹ nghệ" loading="lazy">
                <div class="card-body">
                    <h3>Đá mỹ nghệ</h3>
                    <p>Tượng và đồ trang trí chế tác từ đá.</p>
                    <span class="xem-them">Xem sản phẩm &rarr;</span>
                </div>
            </a>

            <a href="san-pham-son-mai.php" class="card">
                <img src="images/LangSonMaiHaThai/binh-hoa-bat-dia-son-mai.jpg" alt="Sơn mài" loading="lazy">
                <div class="card-body">
                    <h3>Sơn mài</h3>
                    <p>Tranh và đồ dùng sơn mài.</p>
                    <span class="xem-them">Xem sản phẩm &rarr;</span>
                </div>
            </a>

            <a href="san-pham-go.php" class="card">
                <img src="images/GoMyNgheDongKy/ban-ghe-phong-khach-dong-ky.jpg" alt="Gỗ mỹ nghệ" loading="lazy">
                <div class="card-body">
                    <h3>Gỗ mỹ nghệ</h3>
                    <p>Đồ gỗ chạm khắc, nội thất và đồ thờ.</p>
                    <span class="xem-them">Xem sản phẩm &rarr;</span>
                </div>
            </a>

            <a href="san-pham-non.php" class="card">
                <img src="images/LangNonChuong/nonlatruyenthong.jpeg" alt="Nón lá" loading="lazy">
                <div class="card-body">
                    <h3>Nón lá</h3>
                    <p>Nón lá truyền thống.</p>
                    <span class="xem-them">Xem sản phẩm &rarr;</span>
                </div>
            </a>

            <a href="san-pham-trong.php" class="card">
                <img src="images/LangTrongDoiTam/trong-hoi-trong-dinh-chua-doi-tam.jpg" alt="Trống" loading="lazy">
                <div class="card-body">
                    <h3>Trống</h3>
                    <p>Trống truyền thống làm thủ công.</p>
                    <span class="xem-them">Xem sản phẩm &rarr;</span>
                </div>
            </a>

        </div>
    </main>

    <footer>
        <p>&copy; 2026 - Đồ án cơ sở ngành | Sinh viên thực hiện: Nguyễn Minh Khang</p>
    </footer>

</body>
</html>
