
<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

$q = trim($_GET['q'] ?? '');
$region = trim($_GET['region'] ?? '');
$craft = trim($_GET['craft'] ?? '');

$sql = "SELECT * FROM villages WHERE 1=1";
$params = [];

if ($q !== '') {
    $sql .= " AND (name LIKE :q OR craft_type LIKE :q OR address LIKE :q OR description LIKE :q)";
    $params[':q'] = '%' . $q . '%';
}

if ($region !== '') {
    $sql .= " AND region = :region";
    $params[':region'] = $region;
}

if ($craft !== '') {
    $sql .= " AND craft_type = :craft";
    $params[':craft'] = $craft;
}

$sql .= " ORDER BY name";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$villages = $stmt->fetchAll();

$regions = $pdo->query("
    SELECT DISTINCT region
    FROM villages
    WHERE region <> 'Chưa xác định'
    ORDER BY region
")->fetchAll(PDO::FETCH_COLUMN);

$crafts = $pdo->query("
    SELECT DISTINCT craft_type
    FROM villages
    ORDER BY craft_type
")->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Danh sách và tìm kiếm làng nghề - Làng Nghề Việt</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600&family=Lora:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">

    <style>
        .search-panel {
            background: #fff;
            border: 1px solid #e2e2e2;
            border-radius: 12px;
            padding: 22px;
            margin: 24px 0;
        }

        .search-form {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 12px;
            align-items: end;
        }

        .search-form label {
            display: block;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .search-form input,
        .search-form select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font: inherit;
            background: #fff;
        }

        .search-form button,
        .clear-search {
            padding: 12px 20px;
            border: 0;
            border-radius: 7px;
            background: #07539a;
            color: #fff;
            font: inherit;
            text-decoration: none;
            cursor: pointer;
        }

        .result-count {
            margin: 16px 0;
            font-weight: 600;
        }

        @media (max-width: 760px) {
            .search-form {
                grid-template-columns: 1fr;
            }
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
            <h1>Các Làng Nghề Tiêu Biểu</h1>
            <p>Mỗi làng nghề giữ một nghề thủ công riêng, truyền qua nhiều thế hệ.</p>
        </div>
    </section>

    <main class="container">

        <section class="search-panel">

            <form class="search-form" method="get" action="lang-nghe.php">

                <div>
                    <label for="q">Từ khóa</label>
                    <input
                        id="q"
                        name="q"
                        value="<?= e($q) ?>"
                        placeholder="Ví dụ: gốm, mây tre, Bát Tràng"
                    >
                </div>

                <div>
                    <label for="region">Khu vực</label>
                    <select id="region" name="region">
                        <option value="">Tất cả khu vực</option>

                        <?php foreach ($regions as $r): ?>
                            <option
                                value="<?= e($r) ?>"
                                <?= $region === $r ? 'selected' : '' ?>
                            >
                                <?= e($r) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="craft">Loại nghề</label>
                    <select id="craft" name="craft">
                        <option value="">Tất cả loại nghề</option>

                        <?php foreach ($crafts as $c): ?>
                            <option
                                value="<?= e($c) ?>"
                                <?= $craft === $c ? 'selected' : '' ?>
                            >
                                <?= e($c) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit">Tìm kiếm</button>

            </form>

        </section>

        <p class="result-count">
            Tìm thấy <?= count($villages) ?> làng nghề phù hợp.
        </p>

        <div class="grid-langnghe">

            <?php foreach ($villages as $v): ?>

                <a href="chi-tiet.php?id=<?= (int)$v['id'] ?>" class="card">

                    <img
                        src="<?= e($v['image']) ?>"
                        alt="<?= e($v['name']) ?>"
                        loading="lazy"
                    >

                    <div class="card-body">

                        <h3><?= e($v['name']) ?></h3>

                        <p><?= e($v['description']) ?></p>

                        <p>
                            <strong>
                                <?= e($v['craft_type']) ?> · <?= e($v['region']) ?>
                            </strong>
                        </p>

                    </div>

                </a>

            <?php endforeach; ?>

        </div>

        <?php if (!$villages): ?>
            <p>Không tìm thấy làng nghề phù hợp. Hãy thử từ khóa hoặc khu vực khác.</p>
        <?php endif; ?>

    </main>

    <footer>
        <p>
            &copy; 2026 - Đồ án cơ sở ngành |
            Sinh viên thực hiện: Nguyễn Minh Khang
        </p>

        <p>
            <a href="admin/index.php">Quản trị website</a>
        </p>
    </footer>

</body>
</html>
