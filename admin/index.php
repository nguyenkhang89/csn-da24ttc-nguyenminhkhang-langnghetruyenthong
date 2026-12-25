
<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

const ADMIN_USER = 'admin';
const ADMIN_PASS = 'admin123';

// Tạo bảng lưu nội dung chi tiết
$pdo->exec("
    CREATE TABLE IF NOT EXISTS village_detail_content (
        village_id INT PRIMARY KEY,
        history LONGTEXT,
        process LONGTEXT,
        products LONGTEXT,
        techniques LONGTEXT,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ON UPDATE CURRENT_TIMESTAMP,
        CONSTRAINT fk_detail_village
            FOREIGN KEY (village_id)
            REFERENCES villages(id)
            ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Đăng xuất
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Đăng nhập
$error = '';

if (isset($_POST['login'])) {
    if (
        ($_POST['username'] ?? '') === ADMIN_USER &&
        ($_POST['password'] ?? '') === ADMIN_PASS
    ) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: index.php');
        exit;
    }

    $error = 'Tên đăng nhập hoặc mật khẩu chưa đúng.';
}

if (empty($_SESSION['admin_logged_in'])):
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập quản trị</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-box {
            max-width: 440px;
            margin: 60px auto;
            background: #fff;
            padding: 28px;
            border: 1px solid #ddd;
            border-radius: 12px;
        }

        .admin-box input {
            width: 100%;
            padding: 12px;
            margin: 8px 0 16px;
            box-sizing: border-box;
        }
        
    </style>
</head>
<body>

<main class="admin-box">
    <h2>Đăng nhập quản trị</h2>

    <?php if ($error): ?>
        <p><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Tên đăng nhập</label>
        <input name="username" required>

        <label>Mật khẩu</label>
        <input type="password" name="password" required>

        <button class="btn-xem" name="login" value="1">
            Đăng nhập
        </button>
    </form>

    <p><a href="../lang-nghe.php">Về website</a></p>
    <p>Tài khoản demo: admin / admin123</p>
</main>

</body>
</html>
<?php
exit;
endif;


function decodeItems($json)
{
    if (!$json) {
        return [];
    }

    $items = json_decode($json, true);

    return is_array($items) ? $items : [];
}


function collectItems($titles, $contents, $images)
{
    $result = [];

    foreach ($titles as $i => $title) {
        $content = trim($contents[$i] ?? '');
        $image = trim($images[$i] ?? '');
        $title = trim($title);

        if ($title !== '' || $content !== '' || $image !== '') {
            $result[] = [
                'title' => $title,
                'content' => $content,
                'image' => $image
            ];
        }
    }

    return $result;
}


if (isset($_POST['save'])) {
    $id = (int)($_POST['id'] ?? 0);

    $data = [
        trim($_POST['name'] ?? ''),
        trim($_POST['craft_type'] ?? ''),
        trim($_POST['region'] ?? ''),
        trim($_POST['address'] ?? ''),
        trim($_POST['description'] ?? ''),
        trim($_POST['image'] ?? '')
    ];

    try {
        $pdo->beginTransaction();

        if ($id) {
            $st = $pdo->prepare("
                UPDATE villages
                SET name=?, craft_type=?, region=?, address=?,
                    description=?, image=?
                WHERE id=?
            ");

            $st->execute([...$data, $id]);
        } else {
            $st = $pdo->prepare("
                INSERT INTO villages
                    (name, craft_type, region, address,
                     description, image, detail_page)
                VALUES (?, ?, ?, ?, ?, ?, '')
            ");

            $st->execute($data);
            $id = (int)$pdo->lastInsertId();
        }

    
        if ($id > 12) {
            $history = trim($_POST['history'] ?? '');

            $process = collectItems(
                $_POST['process_title'] ?? [],
                $_POST['process_content'] ?? [],
                $_POST['process_image'] ?? []
            );

            $products = collectItems(
                $_POST['product_title'] ?? [],
                $_POST['product_content'] ?? [],
                $_POST['product_image'] ?? []
            );

            $techniques = collectItems(
                $_POST['technique_title'] ?? [],
                $_POST['technique_content'] ?? [],
                $_POST['technique_image'] ?? []
            );

            $st = $pdo->prepare("
                INSERT INTO village_detail_content
                    (village_id, history, process, products, techniques)
                VALUES (?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    history=VALUES(history),
                    process=VALUES(process),
                    products=VALUES(products),
                    techniques=VALUES(techniques)
            ");

            $st->execute([
                $id,
                $history,
                json_encode($process, JSON_UNESCAPED_UNICODE),
                json_encode($products, JSON_UNESCAPED_UNICODE),
                json_encode($techniques, JSON_UNESCAPED_UNICODE)
            ]);
        }

        $pdo->commit();

        header('Location: index.php?saved=1');
        exit;

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $error = 'Không thể lưu dữ liệu: ' . $e->getMessage();
    }
}

// Xóa làng nghề
if (isset($_POST['delete'])) {
    $st = $pdo->prepare('DELETE FROM villages WHERE id=?');
    $st->execute([(int)$_POST['id']]);

    header('Location: index.php?deleted=1');
    exit;
}

// Lấy thông tin chỉnh sửa
$edit = null;

$detail = [
    'history' => '',
    'process' => [],
    'products' => [],
    'techniques' => []
];

if (isset($_GET['edit'])) {
    $st = $pdo->prepare('SELECT * FROM villages WHERE id=?');
    $st->execute([(int)$_GET['edit']]);
    $edit = $st->fetch();

    
    if ($edit && (int)$edit['id'] > 12) {
        $st = $pdo->prepare("
            SELECT * FROM village_detail_content WHERE village_id=?
        ");

        $st->execute([$edit['id']]);
        $savedDetail = $st->fetch();

        if ($savedDetail) {
            $detail['history'] = $savedDetail['history'] ?? '';
            $detail['process'] = decodeItems($savedDetail['process']);
            $detail['products'] = decodeItems($savedDetail['products']);
            $detail['techniques'] = decodeItems($savedDetail['techniques']);
        }
    }
}

// Danh sách làng nghề
$rows = $pdo->query(
    'SELECT * FROM villages ORDER BY region, name'
)->fetchAll();

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản trị làng nghề</title>
    <link rel="stylesheet" href="../style.css">

    <style>
        .admin-wrap {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 18px;
        }

        .admin-form {
            background: #fff;
            padding: 22px;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .admin-form input,
        .admin-form textarea,
        .admin-form select {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            margin: 6px 0 14px;
            border: 1px solid #bbb;
            border-radius: 6px;
            font: inherit;
        }

        .admin-form button,
        .admin-table button {
            padding: 9px 14px;
            border: 0;
            border-radius: 6px;
            background: #07539a;
            color: #fff;
            cursor: pointer;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }

        .admin-table th,
        .admin-table td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .admin-actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .admin-actions a {
            color: #07539a;
        }

        .detail-group {
            border-top: 1px solid #ddd;
            margin-top: 22px;
            padding-top: 15px;
        }

        .item-input {
            background: #f8f7f4;
            border: 1px solid #ddd;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 14px;
        }

        .item-input h4 {
            margin-top: 0;
        }

        .btn-add {
            margin-bottom: 15px;
        }

        .note {
            color: #777;
            font-size: 14px;
        }

        @media(max-width:700px) {
            .admin-table {
                font-size: 12px;
            }
        }
        body,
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

<div class="admin-wrap">

    <h1>Quản trị làng nghề</h1>

    <p>
        <a href="../lang-nghe.php">Xem website</a> ·
        <a href="gop-y.php">Quản lý góp ý</a> ·
        <a href="?logout=1">Đăng xuất</a>
    </p>

    <?php if (isset($_GET['saved'])): ?>
        <p>Đã lưu thông tin.</p>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <p>Đã xóa làng nghề.</p>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <p><?= e($error) ?></p>
    <?php endif; ?>

    <form class="admin-form" method="post">

        <h2><?= $edit ? 'Cập nhật làng nghề' : 'Thêm làng nghề' ?></h2>

        <input
            type="hidden"
            name="id"
            value="<?= (int)($edit['id'] ?? 0) ?>"
        >

        <label>Tên làng nghề</label>
        <input
            name="name"
            required
            value="<?= e($edit['name'] ?? '') ?>"
        >

        <label>Loại nghề</label>
        <input
            name="craft_type"
            required
            placeholder="Ví dụ: Gốm"
            value="<?= e($edit['craft_type'] ?? '') ?>"
        >

        <label>Khu vực</label>
        <select name="region" required>
            <?php foreach (['Miền Bắc', 'Miền Trung', 'Miền Nam', 'Chưa xác định'] as $r): ?>
                <option
                    value="<?= e($r) ?>"
                    <?= (($edit['region'] ?? '') === $r) ? 'selected' : '' ?>
                >
                    <?= e($r) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Địa chỉ</label>
        <input
            name="address"
            required
            value="<?= e($edit['address'] ?? '') ?>"
        >

        <label>Mô tả ngắn</label>
        <textarea name="description" rows="3" required><?= e($edit['description'] ?? '') ?></textarea>

        <label>Đường dẫn ảnh đại diện</label>
        <input
            name="image"
            required
            placeholder="images/ten-anh.jpg"
            value="<?= e($edit['image'] ?? '') ?>"
        >

        <?php if (!$edit || (int)$edit['id'] > 12): ?>

            <div class="detail-group">

                <h2>1. Lịch sử hình thành</h2>

                <textarea
                    name="history"
                    rows="6"
                    placeholder="Nhập nội dung lịch sử làng nghề..."
                ><?= e($detail['history']) ?></textarea>

            </div>

            <div class="detail-group">

                <h2>2. Quy trình sản xuất</h2>

                <p class="note">
                    Mỗi bước có tên, nội dung và đường dẫn ảnh riêng.
                </p>

                <div id="process-list">

                    <?php foreach ($detail['process'] as $item): ?>

                        <div class="item-input">

                            <h4>Bước sản xuất</h4>

                            <label>Tên bước</label>
                            <input
                                name="process_title[]"
                                value="<?= e($item['title'] ?? '') ?>"
                            >

                            <label>Nội dung</label>
                            <textarea name="process_content[]" rows="3"><?= e($item['content'] ?? '') ?></textarea>

                            <label>Đường dẫn ảnh</label>
                            <input
                                name="process_image[]"
                                placeholder="images/ten-anh.jpg"
                                value="<?= e($item['image'] ?? '') ?>"
                            >

                            <button type="button" onclick="removeItem(this)">
                                Xóa bước
                            </button>

                        </div>

                    <?php endforeach; ?>

                </div>

                <button
                    type="button"
                    class="btn-add"
                    onclick="addItem('process-list', 'process')"
                >
                    + Thêm bước sản xuất
                </button>

            </div>

            <div class="detail-group">

                <h2>3. Sản phẩm tiêu biểu</h2>

                <div id="product-list">

                    <?php foreach ($detail['products'] as $item): ?>

                        <div class="item-input">

                            <h4>Sản phẩm</h4>

                            <label>Tên sản phẩm</label>
                            <input
                                name="product_title[]"
                                value="<?= e($item['title'] ?? '') ?>"
                            >

                            <label>Mô tả</label>
                            <textarea name="product_content[]" rows="3"><?= e($item['content'] ?? '') ?></textarea>

                            <label>Đường dẫn ảnh</label>
                            <input
                                name="product_image[]"
                                placeholder="images/ten-anh.jpg"
                                value="<?= e($item['image'] ?? '') ?>"
                            >

                            <button type="button" onclick="removeItem(this)">
                                Xóa sản phẩm
                            </button>

                        </div>

                    <?php endforeach; ?>

                </div>

                <button
                    type="button"
                    class="btn-add"
                    onclick="addItem('product-list', 'product')"
                >
                    + Thêm sản phẩm
                </button>

            </div>

            <div class="detail-group">

                <h2>4. Kỹ thuật đặc biệt</h2>

                <div id="technique-list">

                    <?php foreach ($detail['techniques'] as $item): ?>

                        <div class="item-input">

                            <h4>Kỹ thuật</h4>

                            <label>Tên kỹ thuật</label>
                            <input
                                name="technique_title[]"
                                value="<?= e($item['title'] ?? '') ?>"
                            >

                            <label>Mô tả</label>
                            <textarea name="technique_content[]" rows="3"><?= e($item['content'] ?? '') ?></textarea>

                            <label>Đường dẫn ảnh</label>
                            <input
                                name="technique_image[]"
                                placeholder="images/ten-anh.jpg"
                                value="<?= e($item['image'] ?? '') ?>"
                            >

                            <button type="button" onclick="removeItem(this)">
                                Xóa kỹ thuật
                            </button>

                        </div>

                    <?php endforeach; ?>

                </div>

                <button
                    type="button"
                    class="btn-add"
                    onclick="addItem('technique-list', 'technique')"
                >
                    + Thêm kỹ thuật
                </button>

            </div>

            <p class="note">
                Các phần nội dung chi tiết có thể để trống và bổ sung sau.
                Đường dẫn ảnh sử dụng đường dẫn tương đối trong website.
            </p>

        <?php elseif ($edit): ?>

            <p class="note">
                Đây là làng nghề cũ. Nội dung chi tiết của làng này
                vẫn sử dụng trang giới thiệu hiện tại.
            </p>

        <?php endif; ?>

        <button name="save" value="1">Lưu thông tin</button>

        <?php if ($edit): ?>
            <a href="index.php">Hủy chỉnh sửa</a>
        <?php endif; ?>

    </form>

    <h2>Danh sách làng nghề (<?= count($rows) ?>)</h2>

    <table class="admin-table">

        <tr>
            <th>Tên làng nghề</th>
            <th>Loại nghề</th>
            <th>Khu vực</th>
            <th>Thao tác</th>
        </tr>

        <?php foreach ($rows as $v): ?>

            <tr>

                <td><?= e($v['name']) ?></td>
                <td><?= e($v['craft_type']) ?></td>
                <td><?= e($v['region']) ?></td>

                <td class="admin-actions">

                    <a href="?edit=<?= (int)$v['id'] ?>">
                        Sửa
                    </a>

                    <form
                        method="post"
                        onsubmit="return confirm('Xóa làng nghề này?')"
                    >
                        <input
                            type="hidden"
                            name="id"
                            value="<?= (int)$v['id'] ?>"
                        >

                        <button name="delete" value="1">
                            Xóa
                        </button>
                    </form>

                </td>

            </tr>

        <?php endforeach; ?>

    </table>

</div>

<script>
function addItem(listId, type) {
    const list = document.getElementById(listId);
    const div = document.createElement('div');

    div.className = 'item-input';

    let title = 'Tên';
    let content = 'Nội dung';
    let remove = 'Xóa';

    if (type === 'process') {
        title = 'Tên bước sản xuất';
        content = 'Mô tả bước sản xuất';
        remove = 'Xóa bước';
    } else if (type === 'product') {
        title = 'Tên sản phẩm';
        content = 'Mô tả sản phẩm';
        remove = 'Xóa sản phẩm';
    } else {
        title = 'Tên kỹ thuật';
        content = 'Mô tả kỹ thuật';
        remove = 'Xóa kỹ thuật';
    }

    div.innerHTML = `
        <h4>${title}</h4>

        <label>${title}</label>
        <input name="${type}_title[]">

        <label>${content}</label>
        <textarea name="${type}_content[]" rows="3"></textarea>

        <label>Đường dẫn ảnh</label>
        <input name="${type}_image[]" placeholder="images/ten-anh.jpg">

        <button type="button" onclick="removeItem(this)">
            ${remove}
        </button>
    `;

    list.appendChild(div);
}

function removeItem(button) {
    button.closest('.item-input').remove();
}
</script>

</body>
</html>
