
<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 12) {
    http_response_code(404);
    exit('Không tìm thấy nội dung làng nghề.');
}

// Lấy thông tin làng nghề
$stmt = $pdo->prepare('SELECT * FROM villages WHERE id = ?');
$stmt->execute([$id]);
$v = $stmt->fetch();

if (!$v) {
    http_response_code(404);
    exit('Không tìm thấy làng nghề.');
}

// Lấy nội dung chi tiết
$stmt = $pdo->prepare(
    'SELECT * FROM village_detail_content WHERE village_id = ?'
);
$stmt->execute([$id]);
$detail = $stmt->fetch();

// Chuyển dữ liệu JSON thành mảng
function getDetailItems($json)
{
    if (!$json) {
        return [];
    }

    $items = json_decode($json, true);

    return is_array($items) ? $items : [];
}

$process = getDetailItems($detail['process'] ?? '');
$products = getDetailItems($detail['products'] ?? '');
$techniques = getDetailItems($detail['techniques'] ?? '');
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($v['name']) ?> - Làng Nghề Việt</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .new-detail {
            max-width: 1100px;
            width: calc(100% - 40px);
            margin: 45px auto 60px;
            color: #333;
        }


        .new-image-frame {
            position: relative;
            overflow: hidden;
            background: #eee9df;
            border: 1px solid #ded5c8;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .new-image-frame img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
        }

        .new-image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #8b8174;
            font-size: 14px;
            font-style: italic;
            text-align: center;
            padding: 15px;
            box-sizing: border-box;
        }


        .new-intro {
            background: #fff;
            padding: 25px;
            margin-bottom: 45px;
            border-radius: 4px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }

        .new-intro-image {
            width: 100%;
            height: 350px;
            margin-bottom: 22px;
        }

        .new-intro h2 {
            color: #183b56;
            font-family: Georgia, serif;
            font-size: 26px;
            margin: 0 0 18px;
            padding-left: 13px;
            border-left: 4px solid #b94b3c;
        }

        .new-intro p {
            font-size: 16px;
            line-height: 1.85;
            text-align: justify;
            margin: 0 0 13px;
        }

        .new-intro-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 22px;
            padding-top: 20px;
            border-top: 1px solid #e8e0d5;
        }

        .new-info-item {
            background: #f7f4ed;
            padding: 14px;
            border-radius: 4px;
            line-height: 1.7;
        }

        .new-info-item strong {
            display: block;
            color: #183b56;
            margin-bottom: 4px;
        }


        .new-section {
            margin-bottom: 45px;
        }

        .new-section-title {
            color: #183b56;
            font-family: Georgia, serif;
            font-size: 25px;
            margin: 0 0 22px;
            padding: 0 0 12px 13px;
            border-left: 4px solid #b94b3c;
            border-bottom: 1px solid #d9cbb8;
        }


        .new-history {
            background: #fff;
            padding: 24px;
            border-radius: 4px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .new-history p {
            font-size: 16px;
            line-height: 1.9;
            text-align: justify;
            margin: 0;
        }


        .new-process-item {
            display: flex;
            align-items: center;
            gap: 28px;
            background: #fff;
            padding: 20px;
            margin-bottom: 22px;
            border-radius: 4px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .new-process-item:nth-child(even) {
            flex-direction: row-reverse;
        }

        .new-process-image {
            width: 42%;
            height: 250px;
            flex-shrink: 0;
        }

        .new-process-text {
            flex: 1;
            min-width: 0;
        }

        .new-process-text h3 {
            color: #9a4937;
            font-family: Georgia, serif;
            font-size: 20px;
            margin: 0 0 13px;
        }

        .new-process-text p {
            font-size: 16px;
            line-height: 1.85;
            text-align: justify;
            margin: 0;
        }


        .new-card-list {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .new-card {
            background: #fff;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.07);
        }

        .new-card-image {
            width: 100%;
            height: 210px;
        }

        .new-card-content {
            padding: 18px;
        }

        .new-card-content h3 {
            color: #183b56;
            font-family: Georgia, serif;
            font-size: 19px;
            margin: 0 0 10px;
        }

        .new-card-content p {
            font-size: 15px;
            line-height: 1.8;
            text-align: justify;
            margin: 0;
        }


        .new-empty {
            background: #fff;
            color: #777;
            font-style: italic;
            line-height: 1.8;
            padding: 20px 24px;
            border-radius: 4px;
        }


        .new-detail-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 45px;
            padding-top: 24px;
            border-top: 1px solid #d9cbb8;
        }


        @media (max-width: 800px) {
            .new-intro-info {
                grid-template-columns: 1fr;
            }

            .new-card-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .new-process-image {
                height: 220px;
            }
        }

        @media (max-width: 600px) {
            .new-detail {
                width: calc(100% - 24px);
                margin: 25px auto 40px;
            }

            .new-intro {
                padding: 15px;
            }

            .new-intro-image {
                height: 240px;
            }

            .new-intro h2,
            .new-section-title {
                font-size: 22px;
            }

            .new-intro p,
            .new-history p,
            .new-process-text p {
                font-size: 15px;
            }

            .new-history {
                padding: 18px;
            }

            .new-process-item,
            .new-process-item:nth-child(even) {
                flex-direction: column;
                align-items: stretch;
                padding: 15px;
                gap: 15px;
            }

            .new-process-image {
                width: 100%;
                height: 220px;
            }

            .new-card-list {
                grid-template-columns: 1fr;
            }

            .new-card-image {
                height: 230px;
            }

            .new-detail-buttons {
                flex-direction: column;
            }

            .new-detail-buttons a {
                text-align: center;
            }
        }

body .new-detail,
body .new-detail * {
    letter-spacing: normal !important;
    word-spacing: normal !important;
    font-kerning: normal;
}

body .new-intro h2,
body .new-section-title,
body .new-process-text h3,
body .new-card-content h3 {
    font-family: Arial, Tahoma, sans-serif !important;
    letter-spacing: normal !important;
    word-spacing: normal !important;
    font-weight: bold;
}

body .new-detail p,
body .new-detail strong,
body .new-info-item {
    font-family: Arial, Tahoma, sans-serif !important;
    letter-spacing: normal !important;
}
body * {
    letter-spacing: normal !important;
    word-spacing: normal !important;
    font-kerning: normal;
}

input,
textarea,
select,
button,
label,
h1, h2, h3, h4,
p, span, a, strong {
    font-family: Arial, Tahoma, sans-serif;
    letter-spacing: normal !important;
    word-spacing: normal !important;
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

<main class="new-detail">

    <!-- GIỚI THIỆU LÀNG NGHỀ -->
    <section class="new-intro">

        <div class="new-image-frame new-intro-image">
            <?php if (!empty($v['image'])): ?>
                <img
                    src="<?= e($v['image']) ?>"
                    alt="<?= e($v['name']) ?>"
                >
            <?php else: ?>
                <div class="new-image-placeholder">
                    Chưa có hình ảnh
                </div>
            <?php endif; ?>
        </div>

        <h2>Giới thiệu làng nghề</h2>

        <p><?= nl2br(e($v['description'])) ?></p>

        <div class="new-intro-info">

            <div class="new-info-item">
                <strong>Loại nghề</strong>
                <?= e($v['craft_type']) ?>
            </div>

            <div class="new-info-item">
                <strong>Khu vực</strong>
                <?= e($v['region']) ?>
            </div>

            <div class="new-info-item">
                <strong>Địa chỉ</strong>
                <?= e($v['address']) ?>
            </div>

        </div>
    </section>


    <!-- 1. LỊCH SỬ -->
    <section class="new-section">

        <h2 class="new-section-title">1. Lịch sử hình thành</h2>

        <?php if (!empty($detail['history'])): ?>

            <div class="new-history">
                <p><?= nl2br(e($detail['history'])) ?></p>
            </div>

        <?php else: ?>

            <p class="new-empty">Nội dung đang được cập nhật.</p>

        <?php endif; ?>

    </section>


    <!-- 2. QUY TRÌNH -->
    <section class="new-section">

        <h2 class="new-section-title">2. Quy trình sản xuất</h2>

        <?php if ($process): ?>

            <?php foreach ($process as $i => $item): ?>

                <article class="new-process-item">

                    <div class="new-image-frame new-process-image">
                        <?php if (!empty($item['image'])): ?>
                            <img
                                src="<?= e($item['image']) ?>"
                                alt="<?= e($item['title'] ?? '') ?>"
                            >
                        <?php else: ?>
                            <div class="new-image-placeholder">
                                Chưa có hình ảnh
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="new-process-text">

                        <h3>
                            Bước <?= $i + 1 ?>:
                            <?= e($item['title'] ?? '') ?>
                        </h3>

                        <p>
                            <?= nl2br(e($item['content'] ?? '')) ?>
                        </p>

                    </div>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="new-empty">Nội dung đang được cập nhật.</p>

        <?php endif; ?>

    </section>


    <!-- 3. SẢN PHẨM -->
    <section class="new-section">

        <h2 class="new-section-title">3. Sản phẩm tiêu biểu</h2>

        <?php if ($products): ?>

            <div class="new-card-list">

                <?php foreach ($products as $item): ?>

                    <article class="new-card">

                        <div class="new-image-frame new-card-image">
                            <?php if (!empty($item['image'])): ?>
                                <img
                                    src="<?= e($item['image']) ?>"
                                    alt="<?= e($item['title'] ?? '') ?>"
                                >
                            <?php else: ?>
                                <div class="new-image-placeholder">
                                    Chưa có hình ảnh
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="new-card-content">

                            <h3><?= e($item['title'] ?? '') ?></h3>

                            <p>
                                <?= nl2br(e($item['content'] ?? '')) ?>
                            </p>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p class="new-empty">Nội dung đang được cập nhật.</p>

        <?php endif; ?>

    </section>


    <!-- 4. KỸ THUẬT -->
    <section class="new-section">

        <h2 class="new-section-title">4. Kỹ thuật đặc biệt</h2>

        <?php if ($techniques): ?>

            <div class="new-card-list">

                <?php foreach ($techniques as $item): ?>

                    <article class="new-card">

                        <div class="new-image-frame new-card-image">
                            <?php if (!empty($item['image'])): ?>
                                <img
                                    src="<?= e($item['image']) ?>"
                                    alt="<?= e($item['title'] ?? '') ?>"
                                >
                            <?php else: ?>
                                <div class="new-image-placeholder">
                                    Chưa có hình ảnh
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="new-card-content">

                            <h3><?= e($item['title'] ?? '') ?></h3>

                            <p>
                                <?= nl2br(e($item['content'] ?? '')) ?>
                            </p>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p class="new-empty">Nội dung đang được cập nhật.</p>

        <?php endif; ?>

    </section>


    <!-- NÚT ĐIỀU HƯỚNG -->
    <div class="new-detail-buttons">

        

        <a href="lang-nghe.php" class="btn-xem">
            Quay lại danh sách
        </a>

    </div>

</main>

<footer>
    <p>
        &copy; 2026 - Đồ án cơ sở ngành |
        Sinh viên thực hiện: Nguyễn Minh Khang
    </p>
</footer>

</body>
</html>
