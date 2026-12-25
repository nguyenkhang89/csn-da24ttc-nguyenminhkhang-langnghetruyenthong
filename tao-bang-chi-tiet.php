
<?php
require_once __DIR__ . '/config.php';

$sql = "
CREATE TABLE IF NOT EXISTS village_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    village_id INT NOT NULL UNIQUE,
    history LONGTEXT,
    history_image VARCHAR(255),
    process LONGTEXT,
    process_image VARCHAR(255),
    products LONGTEXT,
    products_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

$pdo->exec($sql);

echo 'Tạo bảng village_details thành công!';
