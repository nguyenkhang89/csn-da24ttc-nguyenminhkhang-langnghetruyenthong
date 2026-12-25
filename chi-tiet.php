
<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$stmt = $pdo->prepare('SELECT * FROM villages WHERE id = ?');
$stmt->execute([$id ?: 0]);
$v = $stmt->fetch();

if (!$v) {
    http_response_code(404);
    exit('Không tìm thấy làng nghề.');
}


if ((int)$v['id'] > 12) {
    $detailUrl = 'noi-dung-chi-tiet.php?id=' . (int)$v['id'];
} else {
    $detailUrl = $v['detail_page'];
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($v['name']) ?> - Làng Nghề Việt</title>
    <link rel="stylesheet" href="style.css">
    <style>
body,
body * {
    letter-spacing: normal !important;
    word-spacing: normal !important;
    font-kerning: normal !important;
}

body h1,
body h2,
body h3,
body h4,
header .logo h2 {
    font-family: 'Be Vietnam Pro', 'Segoe UI', Tahoma, sans-serif !important;
}
</style>
</head>


<body>

    <header>
        <div class="logo">
            <h2>Làng Nghề Việt</h2>
        </div>

        <nav>
            <ul>
                <li><a href="index.php">Trang Chủ</a></li>
                <li><a href="lang-nghe.php" class="active">Danh Sách Làng Nghề</a></li>
                <li><a href="san-pham.php">Sản Phẩm Nổi Bật</a></li>
                <li><a href="lien-he.php">Liên Hệ</a></li>
            </ul>
        </nav>
    </header>

    <section class="banner tieu-de-trang">
        <div class="banner-content">
            <h1><?= e($v['name']) ?></h1>
            <p><?= e($v['address']) ?></p>
        </div>
    </section>

    <main class="container chi-tiet">

        <img
            class="anh-chi-tiet"
            src="<?= e($v['image']) ?>"
            alt="<?= e($v['name']) ?>"
        >

        <h2>Thông tin làng nghề</h2>

        <p><?= e($v['description']) ?></p>

        <p>
            <strong>Loại nghề:</strong>
            <?= e($v['craft_type']) ?>
        </p>

        <p>
            <strong>Khu vực:</strong>
            <?= e($v['region']) ?>
        </p>

        <p>
            <strong>Địa chỉ:</strong>
            <?= e($v['address']) ?>
        </p>

        <p>
            <a class="btn-xem" href="<?= e($detailUrl) ?>">
                Xem nội dung giới thiệu chi tiết
            </a>
        </p>

        <a href="lang-nghe.php" class="btn-xem">
            Quay lại danh sách
        </a>

    </main>

    <footer>
        <p>
            &copy; 2026 - Đồ án cơ sở ngành |
            Sinh viên thực hiện: Nguyễn Minh Khang
        </p>
    </footer>

</body>
</html>
