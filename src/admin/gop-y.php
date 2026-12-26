
<?php
session_start();
require_once __DIR__ . '/../config.php';

if (empty($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}

if (isset($_POST['delete'])) {
    $id = (int)($_POST['id'] ?? 0);

    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM gop_y WHERE id = ?");
        $stmt->execute([$id]);
    }

    header('Location: gop-y.php?deleted=1');
    exit;
}

$stmt = $pdo->query("SELECT * FROM gop_y ORDER BY created_at DESC, id DESC");
$rows = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý góp ý</title>
    <link rel="stylesheet" href="../style.css">

    <style>
        .feedback-wrap {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 18px;
        }

        .feedback-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .feedback-table th,
        .feedback-table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .feedback-table th {
            background: #f2f2f2;
        }

        .feedback-table button {
            padding: 8px 12px;
            background: #b52b2b;
            color: white;
            border: 0;
            border-radius: 5px;
            cursor: pointer;
        }

        .feedback-content {
            min-width: 200px;
            white-space: pre-wrap;
        }

        .feedback-time {
            min-width: 140px;
            white-space: nowrap;
        }

        @media(max-width: 700px) {
            .table-scroll {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>
<div class="feedback-wrap">

    <h1>Quản lý góp ý</h1>

    <p>
        <a href="index.php">Quay lại quản trị</a> |
        <a href="index.php?logout=1">Đăng xuất</a>
    </p>

    <?php if (isset($_GET['deleted'])): ?>
        <p>Đã xóa góp ý thành công.</p>
    <?php endif; ?>

    <h2>Danh sách góp ý (<?= count($rows) ?>)</h2>

    <?php if (count($rows) > 0): ?>
        <div class="table-scroll">
            <table class="feedback-table">
                <tr>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Nội dung góp ý</th>
                    <th>Thời gian gửi</th>
                    <th>Thao tác</th>
                </tr>

                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['ho_ten']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td class="feedback-content"><?= htmlspecialchars($row['noi_dung']) ?></td>
                        <td class="feedback-time">
                            <?= !empty($row['created_at'])
                                ? date('d/m/Y H:i', strtotime($row['created_at']))
                                : 'Không xác định' ?>
                        </td>
                        <td>
                            <form method="post"
                                onsubmit="return confirm('Bạn có chắc muốn xóa góp ý này?')">
                                <input type="hidden" name="id"
                                    value="<?= (int)$row['id'] ?>">
                                <button type="submit" name="delete" value="1">
                                    Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php else: ?>
        <p>Chưa có góp ý nào.</p>
    <?php endif; ?>

</div>
</body>
</html>
