
<?php
require_once 'config.php';

$ho_ten = '';
$email = '';
$noi_dung = '';
$loi = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ho_ten = trim($_POST['ho_ten'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $noi_dung = trim($_POST['noi_dung'] ?? '');

    if ($ho_ten === '' || $email === '' || $noi_dung === '') {
        $loi = 'Vui lòng nhập đầy đủ thông tin.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $loi = 'Địa chỉ email không hợp lệ.';
    } else {
        try {
            $sql = "INSERT INTO gop_y (ho_ten, email, noi_dung)
                    VALUES (:ho_ten, :email, :noi_dung)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':ho_ten' => $ho_ten,
                ':email' => $email,
                ':noi_dung' => $noi_dung
            ]);

            header('Location: lien-he.php#gui-thanh-cong');
            exit;

        } catch (PDOException $e) {
            $loi = 'Chưa gửi được góp ý. Vui lòng thử lại sau.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Liên Hệ - Làng Nghề Việt</title>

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
                <li><a href="san-pham.php">Sản Phẩm Nổi Bật</a></li>
                <li><a href="lien-he.php" class="active">Liên Hệ</a></li>
            </ul>
        </nav>
    </header>

    <section class="banner tieu-de-trang">
        <div class="banner-content">
            <h1>Liên Hệ</h1>
            <p>Gửi góp ý cho website hoặc liên hệ qua email.</p>
        </div>
    </section>

    <main class="container lien-he-trang">

        <section class="hop-lien-he">
            <h2>Gửi góp ý cho website</h2>

            <div id="gui-thanh-cong" class="thanh-cong">
                <p class="tc-tieu-de">&#10003; Gửi thành công!</p>
                <p>Cảm ơn bạn đã góp ý cho website.</p>
                <a href="lien-he.php" class="btn-xem">Gửi góp ý khác</a>
            </div>

            <?php if ($loi !== ''): ?>
                <p style="color: #c0392b; margin-bottom: 15px;">
                    <?= htmlspecialchars($loi) ?>
                </p>
            <?php endif; ?>

            <form class="form-gop-y" action="lien-he.php" method="post">

                <label for="ho-ten">Họ và tên</label>
                <input
                    type="text"
                    id="ho-ten"
                    name="ho_ten"
                    placeholder="Nhập họ và tên"
                    value="<?= htmlspecialchars($ho_ten) ?>"
                    required
                >

                <label for="email">Email của bạn</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="ten@example.com"
                    value="<?= htmlspecialchars($email) ?>"
                    required
                >

                <label for="noi-dung">Nội dung góp ý</label>
                <textarea
                    id="noi-dung"
                    name="noi_dung"
                    placeholder="Bạn muốn góp ý điều gì về website?"
                    required
                ><?= htmlspecialchars($noi_dung) ?></textarea>

                <button type="submit" class="btn-xem">Gửi góp ý</button>
            </form>
        </section>

        <p class="email-lien-he">
            Hoặc gửi email trực tiếp tới
            <a href="mailto:nguyenminhkhangphucuong@gmail.com">
                nguyenminhkhangphucuong@gmail.com
            </a>
        </p>

    </main>

    <footer>
        <p>&copy; 2026 - Đồ án cơ sở ngành | Sinh viên thực hiện: Nguyễn Minh Khang</p>
    </footer>

</body>
</html>
