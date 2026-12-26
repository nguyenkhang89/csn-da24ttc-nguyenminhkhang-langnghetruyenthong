CREATE DATABASE IF NOT EXISTS lang_nghe_viet
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE lang_nghe_viet;

DROP TABLE IF EXISTS village_detail_content;
DROP TABLE IF EXISTS villages;

CREATE TABLE villages (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(200) NOT NULL, craft_type VARCHAR(120) NOT NULL, region VARCHAR(40) NOT NULL, address VARCHAR(255) NOT NULL, description TEXT NOT NULL, image VARCHAR(255) NOT NULL, detail_page VARCHAR(120) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO villages (id,name,craft_type,region,address,description,image,detail_page) VALUES ('1','Làng Gốm Bát Tràng','Gốm','Miền Bắc','Xã Bát Tràng, huyện Gia Lâm, Hà Nội','Nổi tiếng với các sản phẩm gốm sứ tinh xảo, lịch sử hàng trăm năm tại Hà Nội.','images/langgombattrang.webp','bat-trang.php');
INSERT INTO villages (id,name,craft_type,region,address,description,image,detail_page) VALUES ('2','Làng Lụa Vạn Phúc','Dệt lụa','Miền Bắc','Phường Vạn Phúc, quận Hà Đông, Hà Nội','Làng lụa ở Hà Đông, Hà Nội, nổi tiếng với những tấm lụa tơ tằm mềm mịn dùng để may áo dài và khăn.','images/langluavanphuc.webp','van-phuc.php');
INSERT INTO villages (id,name,craft_type,region,address,description,image,detail_page) VALUES ('3','Làng Tranh Đông Hồ','Tranh dân gian','Miền Bắc','Thuận Thành, Bắc Ninh','Làng tranh dân gian ở Thuận Thành, Bắc Ninh. Tranh được in bằng ván khắc gỗ, thường vẽ cảnh sinh hoạt và ngày Tết.','images/langtranhdongho.jpg','dong-ho.php');
INSERT INTO villages (id,name,craft_type,region,address,description,image,detail_page) VALUES ('4','Làng Đúc Đồng Đại Bái','Đúc đồng','Miền Bắc','Gia Bình, Bắc Ninh','Làng đúc đồng ở Gia Bình, Bắc Ninh, làm các sản phẩm như chuông, tượng, lư hương và đồ thờ.','images/langducdongdaibai.jpg','dai-bai.php');
INSERT INTO villages (id,name,craft_type,region,address,description,image,detail_page) VALUES ('5','Làng Dệt Thổ Cẩm','Dệt thổ cẩm','Chưa xác định','Chưa xác định trong nội dung website hiện tại','Nét đẹp văn hóa dệt thủ công độc đáo của đồng bào các dân tộc thiểu số.','images/langdetthocam.webp','tho-cam.php');
INSERT INTO villages (id,name,craft_type,region,address,description,image,detail_page) VALUES ('6','Làng Mây Tre Đan Phú Vinh','Mây tre đan','Miền Bắc','Phú Vinh, Chương Mỹ, Hà Nội','Sản phẩm thủ công mỹ nghệ từ mây tre mang giá trị thực tiễn và xuất khẩu cao.','images/langmaytredan.jpg','may-tre.php');
INSERT INTO villages (id,name,craft_type,region,address,description,image,detail_page) VALUES ('7','Làng Đá Mỹ Nghệ Non Nước','Điêu khắc đá','Miền Trung','Ngũ Hành Sơn, Đà Nẵng','Làng chế tác đá mỹ nghệ dưới chân Ngũ Hành Sơn.','images/damynghe.jpeg','non-nuoc.php');
INSERT INTO villages (id,name,craft_type,region,address,description,image,detail_page) VALUES ('8','Làng Sơn Mài Hạ Thái','Sơn mài','Miền Bắc','Duyên Thái, Thường Tín, Hà Nội','Làng sơn mài truyền thống ở Thường Tín, Hà Nội.','images/langsonmai.jpg','ha-thai.php');
INSERT INTO villages (id,name,craft_type,region,address,description,image,detail_page) VALUES ('9','Làng Gỗ Mỹ Nghệ Đồng Kỵ','Mộc mỹ nghệ','Miền Bắc','Đồng Kỵ, Từ Sơn, Bắc Ninh','Làng gỗ mỹ nghệ nổi tiếng ở Từ Sơn, Bắc Ninh.','images/gomynghedongky.jpg','dong-ky.php');
INSERT INTO villages (id,name,craft_type,region,address,description,image,detail_page) VALUES ('10','Làng Nón Chuông','Làm nón','Miền Bắc','Thanh Oai, Hà Nội','Làng làm nón lá truyền thống ở Thanh Oai, Hà Nội.','images/langnonchuong.jpg','non-chuong.php');
INSERT INTO villages (id,name,craft_type,region,address,description,image,detail_page) VALUES ('11','Làng Mộc Kim Bồng','Mộc','Miền Trung','Cẩm Kim, Hội An, Quảng Nam','Làng mộc truyền thống ở Hội An.','images/langmockimbong.jpg','kim-bong.php');
INSERT INTO villages (id,name,craft_type,region,address,description,image,detail_page) VALUES ('12','Làng Trống Đọi Tam','Làm trống','Miền Bắc','Đọi Tam, Duy Tiên, Hà Nam','Làng làm trống truyền thống ở Duy Tiên.','images/langtrongdoitam.jpg','doi-tam.php');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS gop_y (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ho_ten VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  noi_dung TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;